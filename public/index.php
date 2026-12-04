<?php
/**
 * MCIT Client Area — front controller.
 * ---------------------------------------------------------------------
 * Every request enters here (via .htaccess rewrite or the dev router).
 * Apache should point the app.mcitng.com document root at this /public
 * folder so application code, config and storage are never web-accessible.
 */

declare(strict_types=1);

require dirname(__DIR__) . '/app/bootstrap.php';

// ---- Security headers (set before any output) ----
$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (int) ($_SERVER['SERVER_PORT'] ?? 80) === 443;

header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=(self)');
header('Cross-Origin-Opener-Policy: same-origin');
header('X-Permitted-Cross-Domain-Policies: none');

if ($isHttps) {
    header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
}

// Content-Security-Policy. 'unsafe-inline' is allowed for styles only
// (small per-page inline tweaks); scripts must come from this origin and
// no inline event handlers are used anywhere in the views.
header(
    "Content-Security-Policy: default-src 'self'; " .
    "script-src 'self'; " .
    "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; " .
    "font-src 'self' https://fonts.gstatic.com; " .
    "img-src 'self' data:; " .
    "connect-src 'self'; " .
    "form-action 'self'; " .
    "frame-ancestors 'none'; " .
    "base-uri 'self'; " .
    "object-src 'none'"
);

// Sessions before any controller runs (login state, CSRF, flash).
\App\Services\SessionService::start();

$app = new App\Core\Application();
$app->run();
