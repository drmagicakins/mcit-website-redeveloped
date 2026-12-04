<?php
/**
 * Mailer wrapper around PHPMailer.
 *
 * PHPMailer's three core source files are vendored directly under
 * includes/phpmailer/ so this works without requiring Composer at
 * runtime. If you prefer Composer, run `composer install` (see
 * composer.json) and swap the requires below for
 * require __DIR__ . '/../vendor/autoload.php';
 */

require_once __DIR__ . '/phpmailer/Exception.php';
require_once __DIR__ . '/phpmailer/PHPMailer.php';
require_once __DIR__ . '/phpmailer/SMTP.php';
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception as PHPMailerException;

/**
 * Build a pre-configured PHPMailer instance using the SMTP settings
 * from config.php. Throws PHPMailerException on configuration or
 * connection failure — callers should catch this.
 */
function build_mailer(): PHPMailer
{
    $mail = new PHPMailer(true);

    if (SMTP_HOST !== '') {
        $mail->isSMTP();
        $mail->Host       = SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USERNAME;
        $mail->Password   = SMTP_PASSWORD;
        $mail->SMTPSecure = SMTP_ENCRYPTION === 'ssl' ? PHPMailer::ENCRYPTION_SMTPS : PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = (int) SMTP_PORT;
        $mail->Timeout    = 20;
    } else {
        // No SMTP configured yet — falls back to PHP's mail() only
        // for local/dev testing. Configure SMTP_* env vars before
        // going live; mail() is not reliable for production delivery.
        $mail->isMail();
    }

    $mail->CharSet  = 'UTF-8';
    $mail->setFrom(MAIL_FROM_ADDRESS, MAIL_FROM_NAME);

    return $mail;
}

/**
 * Switch an existing mailer to the alternative Gmail transport
 * (465/SSL <-> 587/STARTTLS). Used when the configured port cannot
 * be reached so a blocked port never silently kills form emails.
 */
function switch_mailer_transport(PHPMailer $mail): bool
{
    if (SMTP_HOST === '') {
        return false;
    }
    if ((int) SMTP_PORT === 465) {
        $mail->Port       = 587;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    } elseif ((int) SMTP_PORT === 587) {
        $mail->Port       = 465;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    } else {
        return false;
    }
    $mail->smtp->close();
    return true;
}

/**
 * Send an already-composed PHPMailer message, retrying once over the
 * alternative Gmail port if the first connection attempt fails.
 */
function mailer_send_with_fallback(PHPMailer $mail): bool
{
    try {
        return $mail->send();
    } catch (PHPMailerException $e) {
        error_log('MCIT mailer — primary transport failed: ' . $e->getMessage());
        if (!switch_mailer_transport($mail)) {
            throw $e;
        }
        error_log('MCIT mailer — retrying on port ' . $mail->Port);
        return $mail->send();
    }
}

/**
 * Send the internal notification email containing the enquiry
 * details to the company inboxes.
 *
 * @param array<string,string> $data Sanitised form fields.
 * @return bool True on success.
 */
function send_enquiry_notification(array $data): bool
{
    try {
        $mail = build_mailer();
        // The SMTP account (martcodeit@gmail.com) is the authoritative
        // inbox — send it directly first so delivery is never bounced
        // through an unconfigured mailbox.
        $mail->addAddress(SMTP_USERNAME !== '' ? SMTP_USERNAME : CONTACT_EMAIL_PRIMARY);
        if (CONTACT_EMAIL_PRIMARY !== '' && CONTACT_EMAIL_PRIMARY !== SMTP_USERNAME) {
            $mail->addAddress(CONTACT_EMAIL_PRIMARY);
        }
        if (CONTACT_EMAIL_SECONDARY !== '' && CONTACT_EMAIL_SECONDARY !== CONTACT_EMAIL_PRIMARY && CONTACT_EMAIL_SECONDARY !== SMTP_USERNAME) {
            $mail->addAddress(CONTACT_EMAIL_SECONDARY);
        }
        $mail->addReplyTo($data['email'], $data['name']);

        $mail->isHTML(true);
        $mail->Subject = 'New project enquiry — ' . $data['service'];

        $rows = [
            'Name'         => $data['name'],
            'Email'        => $data['email'],
            'Phone'        => $data['phone'],
            'Company'      => $data['company'] ?: '—',
            'Service'      => $data['service'],
            'Budget Range' => $data['budget'] ?: '—',
            'Timeline'     => $data['timeline'] ?: '—',
            'Submitted'    => date('d M Y, H:i') . ' (Africa/Lagos)',
        ];

        $htmlRows = '';
        foreach ($rows as $label => $value) {
            $htmlRows .= '<tr><td style="padding:6px 12px;font-weight:600;border-bottom:1px solid #eee;">' . h($label) . '</td><td style="padding:6px 12px;border-bottom:1px solid #eee;">' . h($value) . '</td></tr>';
        }

        $mail->Body = '<div style="font-family:sans-serif;max-width:600px;">'
            . '<h2>New Project Enquiry</h2>'
            . '<table style="border-collapse:collapse;width:100%;">' . $htmlRows . '</table>'
            . '<p style="margin-top:16px;"><strong>Message:</strong></p>'
            . '<p style="white-space:pre-wrap;">' . h($data['message']) . '</p>'
            . '</div>';

        $mail->AltBody = "New Project Enquiry\n\n" .
            implode("\n", array_map(fn($k, $v) => "$k: $v", array_keys($rows), $rows)) .
            "\n\nMessage:\n" . $data['message'];

        return mailer_send_with_fallback($mail);
    } catch (PHPMailerException $e) {
        error_log('MCIT contact form — notification email failed: ' . $e->getMessage());
        return false;
    }
}

/**
 * Send a short confirmation email back to the person who submitted
 * the form. Failure here should not block the main notification.
 */
function send_enquiry_confirmation(array $data): bool
{
    try {
        $mail = build_mailer();
        $mail->addAddress($data['email'], $data['name']);
        $mail->isHTML(true);
        $mail->Subject = 'We received your enquiry — ' . SITE_NAME;
        $mail->Body = '<div style="font-family:sans-serif;max-width:600px;">'
            . '<p>Hi ' . h($data['name']) . ',</p>'
            . '<p>Thank you for contacting ' . h(SITE_NAME) . '. We have received your project request and will respond as soon as possible.</p>'
            . '<p>— ' . h(SITE_NAME) . '</p>'
            . '</div>';
        $mail->AltBody = "Hi {$data['name']},\n\nThank you for contacting " . SITE_NAME . ". We have received your project request and will respond as soon as possible.\n\n— " . SITE_NAME;

        return mailer_send_with_fallback($mail);
    } catch (PHPMailerException $e) {
        error_log('MCIT contact form — confirmation email failed: ' . $e->getMessage());
        return false;
    }
}
