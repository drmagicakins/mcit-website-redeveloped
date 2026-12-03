<?php
/**
 * HEADER B — DIRECTORY-AWARE HEADER
 * ----------------------------------------------------------------------
 * Entry point for pages inside a nested directory that need their section
 * context in the navigation breadcrumb:
 *
 *   /services/<page>.php   (individual service pages)
 *   /solutions/<page>.php  (individual solution pages)
 *   /blog/<page>.php       (individual blog articles)
 *
 * It reuses the exact same header shell, stylesheet set and navigation as
 * Header A (includes/header.php) — only the breadcrumb trail is different.
 *
 * The trail is built from the page's own data, never from the request URL:
 *   - $header_breadcrumbs, if the page already set it, always wins.
 *   - Otherwise, when a $solution array is present, the page is treated as a
 *     solution page; when a $service array is present, as a service page;
 *     when a $post array is present, as a blog article.
 * This keeps the correct header bound to the page template rather than to
 * "wherever the browser happened to land".
 */

require_once __DIR__ . '/functions.php';

// Always rebuild the trail from THIS page's own data. A page that is not a
// solution resets $solution, so the precedence order below is authoritative
// and a value from an earlier include can never leak into this page.
if (isset($solution['breadcrumb_label'])) {
    // Individual solution page.
    $header_breadcrumbs = [
        ['label' => 'Solutions', 'href' => '/solutions.php'],
        ['label' => $solution['breadcrumb_label']],
    ];
} elseif (isset($service['breadcrumb_label'])) {
    // Individual service page.
    $header_breadcrumbs = [
        ['label' => 'Services', 'href' => '/services.php'],
        ['label' => $service['breadcrumb_label']],
    ];
} elseif (isset($post['slug'], $post['title'])) {
    // Individual blog article.
    $header_breadcrumbs = [
        ['label' => 'Blog', 'href' => '/blog.php'],
        ['label' => $post['title']],
    ];
} elseif (isset($header_section)) {
    // Unknown nested page: section + page label supplied by the page.
    $header_breadcrumbs = [
        ['label' => $header_section['label'], 'href' => $header_section['href']],
        ['label' => $header_section['page']],
    ];
} else {
    $header_breadcrumbs = [];
}

require __DIR__ . '/header-shell.php';
