<?php
/**
 * POST /api/contact.php
 * Accepts the project enquiry form, validates it server-side
 * (never trusting client-side validation), and sends notification +
 * confirmation emails. Always responds with JSON.
 */

require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/mailer.php';

// Defensive fallback if the mbstring extension isn't enabled on the
// host — nearly always present on cPanel hosting, but a missing
// extension should degrade gracefully rather than fatal-error a
// contact form.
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

// ---- Honeypot (hidden field real users never fill) ----
if (!empty($_POST['website_url'])) {
    // Silently pretend success so bots don't learn the honeypot worked.
    respond(true, 'Your project request has been received. Thank you for contacting ' . SITE_NAME . '.');
}

// ---- Basic rate limiting: one submission per 20 seconds per session ----
$now = time();
if (!empty($_SESSION['last_contact_submit']) && ($now - $_SESSION['last_contact_submit']) < 20) {
    respond(false, 'Please wait a moment before submitting again.');
}

// ---- Gather + validate input ----
$errors = [];

$name    = trim((string) ($_POST['name'] ?? ''));
$email   = trim((string) ($_POST['email'] ?? ''));
$phone   = trim((string) ($_POST['phone'] ?? ''));
$company = trim((string) ($_POST['company'] ?? ''));
$service = trim((string) ($_POST['service'] ?? ''));
$budget  = trim((string) ($_POST['budget'] ?? ''));
$timeline = trim((string) ($_POST['timeline'] ?? ''));
$message = trim((string) ($_POST['message'] ?? ''));

if ($name === '' || mb_strlen($name) < 2) {
    $errors['name'] = 'Please enter your full name.';
}
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Please enter a valid email address.';
}
if ($phone === '' || !preg_match('/^[0-9+()\-\s]{7,20}$/', $phone)) {
    $errors['phone'] = 'Please enter a valid phone number.';
}
$allowedServices = ['Website Development', 'Custom Software', 'Web Application', 'Mobile Application', 'Hosting', 'Domain', 'Digital Marketing', 'Other'];
if ($service === '' || !in_array($service, $allowedServices, true)) {
    $errors['service'] = 'Please select a service.';
}
if ($message === '' || mb_strlen($message) < 10) {
    $errors['message'] = 'Please tell us a little about your project (at least 10 characters).';
}
if (mb_strlen($name) > 150 || mb_strlen($company) > 150 || mb_strlen($message) > 5000) {
    $errors['general'] = 'One of the fields is too long.';
}

if (!empty($errors)) {
    respond(false, 'Please correct the highlighted fields.', ['errors' => $errors]);
}

$data = compact('name', 'email', 'phone', 'company', 'service', 'budget', 'timeline', 'message');

// ---- Send emails ----
$sent = send_enquiry_notification($data);

if (!$sent) {
    respond(false, 'We could not send your message. Please try again or contact us directly through WhatsApp.');
}

// Confirmation email is best-effort; its failure shouldn't fail the request.
send_enquiry_confirmation($data);

$_SESSION['last_contact_submit'] = $now;

// ---- Lightweight local record (no database required) ----
$logLine = sprintf(
    "[%s] %s <%s> | %s | %s | %s\n",
    date('Y-m-d H:i:s'),
    $name,
    $email,
    $service,
    $phone,
    str_replace(["\r", "\n"], ' ', mb_substr($message, 0, 200))
);
$logDir = __DIR__ . '/../storage';
if (!is_dir($logDir)) {
    @mkdir($logDir, 0750, true);
}
@file_put_contents($logDir . '/contact_submissions.log', $logLine, FILE_APPEND | LOCK_EX);

respond(true, 'Your project request has been received. Thank you for contacting ' . SITE_NAME . '.');
