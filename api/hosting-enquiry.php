<?php
/**
 * POST /api/hosting-enquiry.php
 * ----------------------------------------------------------------------
 * Processes the hosting enquiry form. Validates everything server-side,
 * and validates the submitted plan slug against the plans actually
 * configured in includes/hosting-plans.php — the browser's copy of the
 * plan name or price is never trusted.
 *
 * This endpoint only records an enquiry and sends notification emails. It
 * does NOT provision a hosting account and does NOT take a payment.
 * Always responds with JSON.
 */

require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/hosting-plans.php';
require_once __DIR__ . '/../includes/mailer.php';

if (!function_exists('mb_strlen')) {
    function mb_strlen($s, $enc = null) { return strlen($s); }
}
if (!function_exists('mb_substr')) {
    function mb_substr($s, $start, $len = null, $enc = null) { return substr($s, $start, $len); }
}

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

function respond(bool $success, string $message, array $extra = []): void
{
    http_response_code($success ? 200 : 422);
    echo json_encode(array_merge(['success' => $success, 'message' => $message], $extra));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
    exit;
}

// ---- CSRF ----
if (!csrf_verify($_POST['csrf_token'] ?? null)) {
    respond(false, 'Your session expired. Please refresh the page and try again.');
}

// ---- Honeypot ----
if (!empty($_POST['website_url'])) {
    respond(true, 'Your hosting enquiry has been received. Thank you for contacting ' . SITE_NAME . '.');
}

// ---- Basic rate limiting: one submission per 20 seconds per session ----
$now = time();
if (!empty($_SESSION['last_hosting_submit']) && ($now - $_SESSION['last_hosting_submit']) < 20) {
    respond(false, 'Please wait a moment before submitting again.');
}

// ---- Gather ----
$name    = trim((string) ($_POST['name'] ?? ''));
$email   = trim((string) ($_POST['email'] ?? ''));
$phone   = trim((string) ($_POST['phone'] ?? ''));
$company = trim((string) ($_POST['company'] ?? ''));
$domain  = trim((string) ($_POST['domain'] ?? ''));
$message = trim((string) ($_POST['message'] ?? ''));
$planKey = trim((string) ($_POST['plan'] ?? ''));

// ---- Validate ----
$errors = [];

if ($name === '' || mb_strlen($name) < 2) {
    $errors['name'] = 'Please enter your full name.';
}
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Please enter a valid email address.';
}
if ($phone === '' || !preg_match('/^[0-9+()\-\s]{7,20}$/', $phone)) {
    $errors['phone'] = 'Please enter a valid phone number.';
}

// The plan must match a real, active plan. Never trust a posted plan name.
$plan = mcit_hosting_plan($planKey);
if ($plan === null) {
    $errors['plan'] = 'Please select a hosting plan.';
}

if ($domain !== '' && !preg_match('/^[a-z0-9]([a-z0-9-]*[a-z0-9])?(\.[a-z0-9]([a-z0-9-]*[a-z0-9])?)+$/i', $domain)) {
    $errors['domain'] = 'Please enter a valid domain name (e.g. example.com), or leave it blank.';
}

if ($message === '' || mb_strlen($message) < 10) {
    $errors['message'] = 'Please tell us a little about what you need (at least 10 characters).';
}

if (mb_strlen($name) > 150 || mb_strlen($company) > 150 || mb_strlen($message) > 5000 || mb_strlen($domain) > 253) {
    $errors['general'] = 'One of the fields is too long.';
}

if (!empty($errors)) {
    respond(false, 'Please correct the highlighted fields.', ['errors' => $errors]);
}

// ---- Build the enquiry, using the server-side plan data only ----
$serviceLabel = 'Hosting — ' . $plan['name'] . ' plan';

$enquiryMessage = "Hosting plan requested: {$plan['name']} (" . mcit_hosting_price($plan) . ")\n";
if ($domain !== '') {
    $enquiryMessage .= "Domain: {$domain}\n";
}
$enquiryMessage .= "\n{$message}";

$data = [
    'name'     => $name,
    'email'    => $email,
    'phone'    => $phone,
    'company'  => $company,
    'service'  => $serviceLabel,
    'budget'   => '—',
    'timeline' => '—',
    'message'  => $enquiryMessage,
];

// ---- Send emails ----
$sent = send_enquiry_notification($data);
if (!$sent) {
    respond(false, 'We could not send your enquiry. Please try again or contact us directly through WhatsApp.');
}
send_enquiry_confirmation($data);

$_SESSION['last_hosting_submit'] = $now;

// ---- Local record (no database required) ----
$logLine = sprintf(
    "[%s] HOSTING %s | %s <%s> | %s | %s\n",
    date('Y-m-d H:i:s'),
    $plan['name'],
    $name,
    $email,
    $phone,
    str_replace(["\r", "\n"], ' ', mb_substr($message, 0, 200))
);
$logDir = __DIR__ . '/../storage';
if (!is_dir($logDir)) {
    @mkdir($logDir, 0750, true);
}
@file_put_contents($logDir . '/hosting_enquiries.log', $logLine, FILE_APPEND | LOCK_EX);

respond(true, 'Your hosting enquiry has been received. We will confirm the plan details and next steps with you shortly.');
