<?php
/**
 * MCIT Client Area — central configuration.
 * ---------------------------------------------------------------------
 * All values fall back to safe defaults so the app boots before any
 * credentials are configured (showing a setup page rather than crashing).
 * Secrets come from the environment (config/.env or the hosting panel).
 */

declare(strict_types=1);

// ---------------------------------------------------------------
// Paths (already declared by app/bootstrap.php when present)
// ---------------------------------------------------------------
foreach ([
    'APP_ROOT'      => '..',
    'APP_PATH'      => '/app',
    'RESOURCE_PATH' => '/resources',
    'STORAGE_PATH'  => '/storage',
    'PUBLIC_PATH'   => '/public',
] as $__path_name => $__path_suffix) {
    if (!defined($__path_name)) {
        define($__path_name, $__path_suffix === '..' ? APP_ROOT : APP_ROOT . $__path_suffix);
    }
}
unset($__path_name, $__path_suffix);

// ---------------------------------------------------------------
// Environment
// ---------------------------------------------------------------
$app_env = getenv('APP_ENV') ?: 'production';
define('APP_ENV', $app_env);
define('APP_DEBUG', filter_var(getenv('APP_DEBUG') ?: ($app_env !== 'production' ? '1' : '0'), FILTER_VALIDATE_BOOL));

// ---------------------------------------------------------------
// Identity + URLs
// ---------------------------------------------------------------
define('APP_NAME', 'MCIT Client Area');
define('BRAND_NAME', 'MCIT');
define('COMPANY_LEGAL_NAME', 'Mart Code International Technologies Limited');
define('COMPANY_RC', '1333471');
define('COMPANY_PHONE_1', '09043212319');
define('COMPANY_PHONE_2', '08099554484');
define('COMPANY_EMAIL', 'info@mcitng.com');
define('COMPANY_EMAIL_2', 'martcodeit@gmail.com');
define('COMPANY_ADDRESS', '3B Crystal Mall, Jakande Gate, Isheri Road, beside FCMB Bank, Isolo, Lagos, Nigeria.');

define('APP_URL', rtrim(getenv('APP_URL') ?: 'https://app.mcitng.com', '/'));      // Client Area
define('MARKETING_URL', rtrim(getenv('MARKETING_URL') ?: 'https://mcitng.com', '/')); // Public website
define('ADMIN_URL', rtrim(getenv('ADMIN_URL') ?: 'https://admin.mcitng.com', '/'));   // Future admin
define('APP_TIMEZONE', getenv('APP_TIMEZONE') ?: 'Africa/Lagos');
define('APP_CURRENCY', getenv('APP_CURRENCY') ?: 'NGN');
define('APP_CURRENCY_SYMBOL', getenv('APP_CURRENCY_SYMBOL') ?: '₦');

// ---------------------------------------------------------------
// Database
// ---------------------------------------------------------------
define('DB_DRIVER', getenv('DB_DRIVER') ?: 'mysql'); // mysql | sqlite (sqlite for tests only)
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_PORT', (int) (getenv('DB_PORT') ?: 3306));
define('DB_NAME', getenv('DB_NAME') ?: '');
define('DB_USER', getenv('DB_USER') ?: '');
define('DB_PASSWORD', getenv('DB_PASSWORD') ?: '');
define('DB_CHARSET', 'utf8mb4');
define('DB_SQLITE_PATH', getenv('DB_SQLITE_PATH') ?: STORAGE_PATH . '/database.sqlite');

// ---------------------------------------------------------------
// Session / cookies
// ---------------------------------------------------------------
define('SESSION_NAME', 'mcit_ca_session');
define('SESSION_LIFETIME', (int) (getenv('SESSION_LIFETIME') ?: 7200));       // idle timeout (seconds)
define('SESSION_ABSOLUTE_LIFETIME', (int) (getenv('SESSION_ABSOLUTE_LIFETIME') ?: 43200)); // max age
define('SESSION_SECURE_COOKIE', filter_var(getenv('SESSION_SECURE') ?: (APP_ENV === 'production' ? '1' : '0'), FILTER_VALIDATE_BOOL));
define('SESSION_SAMESITE', getenv('SESSION_SAMESITE') ?: 'Lax');

// ---------------------------------------------------------------
// Mail
// ---------------------------------------------------------------
define('MAIL_FROM_ADDRESS', getenv('MAIL_FROM_ADDRESS') ?: 'no-reply@mcitng.com');
define('MAIL_FROM_NAME', getenv('MAIL_FROM_NAME') ?: 'MCIT');
define('MAIL_DRIVER', getenv('MAIL_DRIVER') ?: (getenv('SMTP_HOST') ? 'smtp' : 'log')); // smtp | log
define('SMTP_HOST', getenv('SMTP_HOST') ?: '');
define('SMTP_PORT', (int) (getenv('SMTP_PORT') ?: 587));
define('SMTP_USERNAME', getenv('SMTP_USERNAME') ?: '');
define('SMTP_PASSWORD', str_replace(' ', '', getenv('SMTP_PASSWORD') ?: ''));
define('SMTP_ENCRYPTION', getenv('SMTP_ENCRYPTION') ?: 'tls');

// ---------------------------------------------------------------
// Security / limits
// ---------------------------------------------------------------
define('CSRF_FIELD', '_token');
define('PASSWORD_MIN_LENGTH', 10);

// ---------------------------------------------------------------
// Payments (gateway credentials live here, never in public code)
// ---------------------------------------------------------------
define('PAYSTACK_SECRET_KEY', getenv('PAYSTACK_SECRET_KEY') ?: '');
define('PAYSTACK_PUBLIC_KEY', getenv('PAYSTACK_PUBLIC_KEY') ?: '');
define('FLUTTERWAVE_SECRET_KEY', getenv('FLUTTERWAVE_SECRET_KEY') ?: '');
define('FLUTTERWAVE_PUBLIC_KEY', getenv('FLUTTERWAVE_PUBLIC_KEY') ?: '');
define('PAYMENT_DEFAULT_GATEWAY', getenv('PAYMENT_DEFAULT_GATEWAY') ?: 'paystack');

// ---------------------------------------------------------------
// Uploads
// ---------------------------------------------------------------
define('MAX_UPLOAD_BYTES', (int) (getenv('MAX_UPLOAD_BYTES') ?: 10485760)); // 10 MB
define('UPLOAD_PATH', STORAGE_PATH . '/private/uploads');
define('LOG_PATH', STORAGE_PATH . '/logs');

// ---------------------------------------------------------------
// Runtime error policy — never leak internals to customers
// ---------------------------------------------------------------
if (APP_DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(E_ALL);
    ini_set('display_errors', '0');
    ini_set('log_errors', '1');
    ini_set('error_log', LOG_PATH . '/php-error.log');
}

date_default_timezone_set(APP_TIMEZONE);

// Absolute URL builder (e.g. absolute_url('/dashboard') => https://app.mcitng.com/dashboard)
function absolute_url(string $path = ''): string
{
    if (preg_match('#^https?://#i', $path)) {
        return $path;
    }
    return APP_URL . ($path === '' ? '' : '/' . ltrim($path, '/'));
}
