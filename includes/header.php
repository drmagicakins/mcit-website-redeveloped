<?php
/**
 * HEADER A — MAIN WEBSITE HEADER
 * ----------------------------------------------------------------------
 * Entry point for top-level pages: homepage, About, Services overview,
 * Solutions overview, Portfolio, Pricing, Blog, Contact and the legal pages.
 *
 * This file deliberately contains no markup of its own. It simply loads the
 * shared header shell so the main website and the nested service/solution
 * pages cannot drift apart. See includes/header-shell.php.
 *
 * Optional variables a page may set BEFORE including this file:
 *   $page_title, $meta_description, $canonical_path, $og_image,
 *   $header_breadcrumbs
 *
 * Nested pages (/services/*, /solutions/*) include
 * includes/service-header.php instead, which adds the breadcrumb trail.
 */

require_once __DIR__ . '/functions.php';

// Always a fresh array so a value from an earlier include in the same
// process can never leak into this page.
$header_breadcrumbs = $header_breadcrumbs ?? [];

require __DIR__ . '/header-shell.php';
