<?php
/**
 * Mart Code I.T Limited — Central Configuration
 * -----------------------------------------------------------------
 * Never hardcode contact details, credentials, or site constants
 * anywhere else in the project. Everything reads from here.
 *
 * In production, override the values below with environment
 * variables (e.g. via a .env file loaded through vlucas/phpdotenv,
 * or your host's environment variable panel) instead of editing
 * this file directly.
 */

// ---------------------------------------------------------------
// Company identity
// ---------------------------------------------------------------
define('SITE_NAME', 'Mart Code I.T Limited');
define('SITE_LEGAL_NAME', 'Mart Code International Technologies Limited');
define('SITE_RC_NUMBER', '1333471');
define('SITE_URL', getenv('SITE_URL') ?: 'https://mcitng.com');
define('SITE_TAGLINE', 'Software that moves business forward.');

// ---------------------------------------------------------------
// Contact
// ---------------------------------------------------------------
// Primary inbox for project enquiries submitted through the site.
define('CONTACT_EMAIL_PRIMARY', getenv('CONTACT_EMAIL_PRIMARY') ?: 'info@mcitng.com');
// Secondary inbox — CC'd on enquiry notifications.
define('CONTACT_EMAIL_SECONDARY', getenv('CONTACT_EMAIL_SECONDARY') ?: 'martcodeit@gmail.com');
// "From" address used when sending mail via SMTP (should match a
// verified sending domain once SMTP/SPF/DKIM are configured).
define('MAIL_FROM_ADDRESS', getenv('MAIL_FROM_ADDRESS') ?: CONTACT_EMAIL_PRIMARY);
define('MAIL_FROM_NAME', SITE_NAME);

// WhatsApp number in international format, digits only, no leading
// zero or "+" (required by the wa.me deep-link format).
// Source number as given: 09043212319 -> Nigeria country code 234.
define('WHATSAPP_NUMBER', getenv('WHATSAPP_NUMBER') ?: '2349043212319');
define('WHATSAPP_DISPLAY_NUMBER', '0904 321 2319');

// ---------------------------------------------------------------
// SMTP (fill in via environment variables before going live)
// ---------------------------------------------------------------
define('SMTP_HOST', getenv('SMTP_HOST') ?: '');
define('SMTP_PORT', getenv('SMTP_PORT') ?: 587);
define('SMTP_USERNAME', getenv('SMTP_USERNAME') ?: '');
define('SMTP_PASSWORD', getenv('SMTP_PASSWORD') ?: '');
define('SMTP_ENCRYPTION', getenv('SMTP_ENCRYPTION') ?: 'tls');

// ---------------------------------------------------------------
// Database (only if/when dynamic features — blog, portfolio admin —
// move off flat files; not required for the static marketing site)
// ---------------------------------------------------------------
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_NAME', getenv('DB_NAME') ?: '');
define('DB_USER', getenv('DB_USER') ?: '');
define('DB_PASSWORD', getenv('DB_PASSWORD') ?: '');

// ---------------------------------------------------------------
// Environment
// ---------------------------------------------------------------
define('APP_ENV', getenv('APP_ENV') ?: 'production');
define('APP_DEBUG', APP_ENV !== 'production');

if (APP_DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(0);
    ini_set('display_errors', '0');
}

date_default_timezone_set('Africa/Lagos');
