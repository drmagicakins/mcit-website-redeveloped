<?php
/**
 * Mart Code I.T Limited — Shared Helper Functions
 */

require_once __DIR__ . '/config.php';

/**
 * Escape a string for safe HTML output.
 */
function h(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Build a wa.me deep link with a URL-encoded prefilled message.
 * Centralised here so the WhatsApp number itself is never duplicated
 * across templates — only this function reads WHATSAPP_NUMBER.
 */
function whatsapp_link(string $message = ''): string
{
    $number = WHATSAPP_NUMBER;
    $encoded = rawurlencode($message);
    return "https://wa.me/{$number}" . ($encoded !== '' ? "?text={$encoded}" : '');
}

/**
 * Preset WhatsApp messages per service context, used by the
 * floating button and per-service CTAs.
 */
function whatsapp_message_for(string $context): string
{
    $messages = [
        'general'  => 'Hello Mart Code I.T Limited, I would like to discuss a project.',
        'website'  => 'Hello Mart Code I.T Limited, I am interested in your website development service. I would like to discuss my project.',
        'software' => 'Hello Mart Code I.T Limited, I am interested in custom software development. I would like to discuss my requirements.',
        'webapp'   => 'Hello Mart Code I.T Limited, I am interested in web application development. I would like to discuss my project.',
        'mobile'   => 'Hello Mart Code I.T Limited, I am interested in mobile application development. I would like to discuss my project.',
        'hosting'  => 'Hello Mart Code I.T Limited, I would like to know more about your hosting plans.',
        'domain'   => 'Hello Mart Code I.T Limited, I would like to register a domain name.',
        'pricing'  => 'Hello Mart Code I.T Limited, I would like a custom quote for my project.',
    ];

    return $messages[$context] ?? $messages['general'];
}

/**
 * Determine whether a given nav path matches the current request,
 * for applying an "active" state to navigation links.
 */
function is_active_nav(string $path): bool
{
    $current = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    $current = rtrim($current, '/') ?: '/';
    $path    = rtrim($path, '/') ?: '/';

    if ($path === '/') {
        return $current === '/';
    }

    return strpos($current, $path) === 0;
}

/**
 * Central URL builder. Every internal link and every asset reference in the
 * site goes through url(), site_url() or asset_url() so a page never has to
 * guess its own depth inside the directory tree.
 *
 * Internal URLs are ROOT-ABSOLUTE (they start with the base path, normally
 * just "/"), which a browser resolves against the site root — never against
 * the current directory. That is why /services/website-development.php and
 * the homepage can share one header.
 *
 * Absolute (http, https, //, mailto:, tel:) and fragment-only values are
 * returned untouched.
 */
function url(string $path = ''): string
{
    $path = trim($path);

    if ($path === '' || $path === '#') {
        return $path;
    }

    // Already absolute or an anchor-only link — leave as-is.
    if (preg_match('#^([a-z][a-z0-9+.-]*:|//)#i', $path) || $path[0] === '#') {
        return $path;
    }

    // Split any ?query / #fragment off so the base path is only applied to
    // the path portion.
    $suffix = '';
    $split  = strcspn($path, '?#');
    if ($split < strlen($path)) {
        $suffix = substr($path, $split);
        $path   = substr($path, 0, $split);
    }

    $base = BASE_PATH . '/' . ltrim($path, '/');

    // Collapse duplicate slashes but keep the scheme-free leading slash.
    $base = preg_replace('#/+#', '/', $base);

    return $base . $suffix;
}

/**
 * Absolute canonical/OAuth/schema URL for a site-relative path.
 * Used for canonical tags, og:url and JSON-LD (crawlers need full URLs).
 */
function site_url(string $path = ''): string
{
    return rtrim(SITE_URL, '/') . '/' . ltrim(url($path), '/');
}

/**
 * Browser-facing URL for a file under /assets (CSS, JS, images, fonts).
 *   asset_url('css/header.css')  ->  /assets/css/header.css
 *   asset_url('images/logo.png') ->  /assets/images/logo.png
 */
function asset_url(string $path = ''): string
{
    return url('assets/' . ltrim($path, '/'));
}

/**
 * Cache-busting asset URL.
 *   versioned_asset('css/saas-refresh.css')
 *     -> /assets/css/saas-refresh.css?ver=1733798400
 *
 * Appends the file's modification time, so any edited CSS or JS gets a new
 * URL automatically and browsers (and intermediate caches) fetch the new
 * copy instead of a stale one. No manual version numbers to remember, and
 * no redeploy step beyond uploading the file itself. If the file cannot be
 * found the plain URL is returned, so a missing path fails loudly instead of
 * silently producing a different URL.
 *
 * Only use this for static files whose contents change on deploy — not for
 * images that are replaced under the same name for content reasons.
 */
function versioned_asset(string $path = ''): string
{
    $relative = ltrim('assets/' . ltrim($path, '/'), '/');
    $file     = dirname(__DIR__) . '/' . $relative;
    $base     = asset_url($path);

    if (!is_file($file)) {
        return $base;
    }

    return $base . (strpos($base, '?') === false ? '?' : '&') . 'ver=' . filemtime($file);
}
