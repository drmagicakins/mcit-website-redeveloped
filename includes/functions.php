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
 * Simple absolute-URL builder from a site-relative path.
 */
function site_url(string $path = ''): string
{
    return rtrim(SITE_URL, '/') . '/' . ltrim($path, '/');
}
