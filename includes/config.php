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
// Base path (root-absolute URL helpers)
// ---------------------------------------------------------------
// Every link, stylesheet, script and image is emitted as a ROOT-ABSOLUTE
// path (e.g. /assets/css/header.css) rather than a path relative to the
// current file. This is what makes the same shared header work from the
// document root, from /services/, from /solutions/ and from /blog/ without
// any page needing to know its own depth.
//
// BASE_PATH is derived automatically so the site also works when deployed
// inside a sub-directory (e.g. /mcit-test). In a normal document-root
// deployment it is simply ''. Override with the BASE_PATH environment
// variable only if auto-detection cannot be used (e.g. an unusual rewrite).
define('BASE_PATH', getenv('BASE_PATH') !== false
    ? rtrim(getenv('BASE_PATH'), '/')
    : mcit_detect_base_path());

/**
 * Work out the web path the project root is served from, using the PHP
 * filesystem path of this file (the project root is config.php's parent
 * directory). Filesystem paths and browser URLs are different things —
 * this function maps one to the other, it does not assume the two are equal.
 */
function mcit_detect_base_path(): string
{
    $root = dirname(__DIR__);
    if (!empty($_SERVER['DOCUMENT_ROOT'])) {
        $docRoot = realpath($_SERVER['DOCUMENT_ROOT']);
        $projectRoot = realpath($root);
        if ($docRoot !== false && $projectRoot !== false) {
            $docRoot = str_replace('\\', '/', rtrim($docRoot, '/'));
            $projectRoot = str_replace('\\', '/', rtrim($projectRoot, '/'));
            if (stripos($projectRoot, $docRoot) === 0) {
                return rtrim(substr($projectRoot, strlen($docRoot)), '/');
            }
        }
    }

    // CLI / no document root: derive the base from the executing script
    // relative to the project root (e.g. /services/website-development.php
    // with a root of 1 directory above, or simply '' when unknown).
    return '';
}

// ---------------------------------------------------------------
// Contact
// ---------------------------------------------------------------
// Primary inbox for project enquiries submitted through the site.
define('CONTACT_EMAIL_PRIMARY', getenv('CONTACT_EMAIL_PRIMARY') ?: 'info@mcitng.com');
// Secondary inbox — also receives enquiry notifications (see mailer.php).
define('CONTACT_EMAIL_SECONDARY', getenv('CONTACT_EMAIL_SECONDARY') ?: 'martcodeit@gmail.com');

// ---------------------------------------------------------------
// SMTP (Gmail)
// ---------------------------------------------------------------
// smtp.gmail.com on 465 (implicit SSL) or 587 (STARTTLS). 465 is the
// default here because some hosts/networks silently drop the STARTTLS
// upgrade on 587; mailer.php automatically retries on the other port
// if the first attempt cannot connect.
// SMTP_PASSWORD must be a Google "App password" (16 characters, no
// spaces) — normal account passwords are rejected when 2-Step
// Verification is enabled, which it must be for App passwords to exist.
// It is read from the environment ONLY: never hard-code it in this file,
// because the repository is committed to git and the site is public.
// Set it on the server, e.g. in .htaccess:
//   SetEnv SMTP_PASSWORD "xxxx xxxx xxxx xxxx"
// (Google's display spacing is stripped below.)
define('SMTP_HOST', getenv('SMTP_HOST') ?: 'smtp.gmail.com');
define('SMTP_PORT', getenv('SMTP_PORT') ?: 465);
define('SMTP_USERNAME', getenv('SMTP_USERNAME') ?: 'martcodeit@gmail.com');
define('SMTP_PASSWORD', str_replace(' ', '', getenv('SMTP_PASSWORD') ?: ''));
define('SMTP_ENCRYPTION', getenv('SMTP_ENCRYPTION') ?: 'ssl');

// "From" address used when sending mail via SMTP. It must be the same
// address the SMTP account authenticates as, otherwise Gmail rewrites
// (or rejects) the header and DMARC/SPF checks fail.
define('MAIL_FROM_ADDRESS', getenv('MAIL_FROM_ADDRESS') ?: (SMTP_USERNAME !== '' ? SMTP_USERNAME : CONTACT_EMAIL_PRIMARY));
define('MAIL_FROM_NAME', SITE_NAME);

// WhatsApp number in international format, digits only, no leading
// zero or "+" (required by the wa.me deep-link format).
// Source number as given: 09043212319 -> Nigeria country code 234.
define('WHATSAPP_NUMBER', getenv('WHATSAPP_NUMBER') ?: '2349043212319');
define('WHATSAPP_DISPLAY_NUMBER', '0904 321 2319');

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
