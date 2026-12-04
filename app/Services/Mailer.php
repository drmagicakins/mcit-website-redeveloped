<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\ErrorLog;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception as PHPMailerException;

/**
 * Outgoing email. In development (MAIL_DRIVER=log) messages are written
 * to /storage/logs/mail.log so flows can be followed without an SMTP
 * account. In production (MAIL_DRIVER=smtp) they are sent through
 * PHPMailer using the credentials in config.
 *
 * Never includes passwords, card data or secrets in an email body —
 * only expiring links.
 */
final class Mailer
{
    /** @param array<int,array{0:string,1:?string}> $attachments [path, name] */
    public static function send(string $to, string $subject, string $html, string $text = '', array $attachments = []): bool
    {
        if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        if (MAIL_DRIVER !== 'smtp' || SMTP_HOST === '') {
            self::logDelivery($to, $subject, $html);
            return true;
        }

        try {
            self::loadPhpMailer();
            $mail = new PHPMailer(true);
            $mail->isSMTP();
            $mail->Host       = SMTP_HOST;
            $mail->SMTPAuth   = true;
            $mail->Username   = SMTP_USERNAME;
            $mail->Password   = SMTP_PASSWORD;
            $mail->SMTPSecure = SMTP_ENCRYPTION === 'ssl' ? PHPMailer::ENCRYPTION_SMTPS : PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = SMTP_PORT;
            $mail->Timeout    = 20;
            $mail->CharSet    = 'UTF-8';

            $mail->setFrom(MAIL_FROM_ADDRESS, MAIL_FROM_NAME);
            $mail->addAddress($to);
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body    = $html;
            $mail->AltBody = $text !== '' ? $text : strip_tags(str_replace(['</p>', '<br>'], ["\n", "\n"], $html));

            foreach ($attachments as [$path, $name]) {
                if (is_file($path)) {
                    $mail->addAttachment($path, (string) $name);
                }
            }

            return $mail->send();
        } catch (PHPMailerException|\Throwable $e) {
            ErrorLog::write('mail.log', date('c') . ' send failed to ' . $to . ': ' . $e->getMessage() . "\n");
            return false;
        }
    }

    /**
     * Render a branded MCIT email template.
     *
     * @param array<string,mixed> $data
     */
    public static function renderTemplate(string $template, array $data = []): string
    {
        $file = RESOURCE_PATH . '/emails/' . $template . '.php';
        if (!is_file($file)) {
            return '';
        }
        $data['companyName'] = COMPANY_LEGAL_NAME;
        $data['appName']     = APP_NAME;
        $data['appUrl']      = APP_URL;
        $data['marketingUrl'] = MARKETING_URL;
        $data['year']        = date('Y');

        ob_start();
        extract($data, EXTR_SKIP);
        include $file;
        return (string) ob_get_clean();
    }

    /** @param array<string,mixed> $data */
    public static function sendTemplate(string $to, string $subject, string $template, array $data = []): bool
    {
        return self::send($to, $subject, self::renderTemplate($template, $data));
    }

    private static function logDelivery(string $to, string $subject, string $html): void
    {
        $entry = sprintf(
            "\n===== %s =====\nTo: %s\nSubject: %s\n\n%s\n",
            date('c'),
            $to,
            $subject,
            $html
        );
        ErrorLog::write('mail.log', $entry);
    }

    private static function loadPhpMailer(): void
    {
        $base = APP_ROOT . '/includes/phpmailer/';
        if (class_exists(PHPMailer::class)) {
            return;
        }
        if (is_file(APP_ROOT . '/vendor/autoload.php')) {
            require_once APP_ROOT . '/vendor/autoload.php';
            return;
        }
        require_once $base . 'Exception.php';
        require_once $base . 'PHPMailer.php';
        require_once $base . 'SMTP.php';
    }
}
