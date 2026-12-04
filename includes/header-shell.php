<?php
/**
 * Shared site <head>, header bar and mobile navigation.
 * ----------------------------------------------------------------------
 * One implementation, used by BOTH header entry points so there is no
 * duplicated navigation/CSS/JS logic to maintain:
 *
 *   includes/header.php           -> main website pages (root level)
 *   includes/service-header.php   -> nested pages (/services/*, /solutions/*)
 *
 * The only difference between the two is the breadcrumb trail data they
 * pass in ($header_breadcrumbs) and the active-navigation detection.
 *
 * Every href/src below goes through url() / asset_url(), which emit
 * ROOT-ABSOLUTE paths. A page in /services/ therefore links to the same
 * stylesheets, logo and navigation destinations as the homepage.
 *
 * Do not include this file directly — include header.php or
 * service-header.php. $header_shell_loaded stops a nested page from
 * getting the header twice if its template is included more than once;
 * includes/footer.php clears the flag again when the document ends.
 */

if (!empty($header_shell_loaded)) {
    return;
}
$header_shell_loaded = true;

require_once __DIR__ . '/functions.php';

// Running several pages in one PHP process (e.g. a local test harness)
// means these vars would otherwise leak from the previous page. Defaults
// are applied only when the page/template has not already set them — the
// page always runs first and passes its values in.
$page_title          = $page_title ?? SITE_NAME . ' — SaaS Platforms & Digital Innovation';
$meta_description    = $meta_description ?? 'Mart Code I.T Limited (RC 1333471) delivers SaaS platforms, custom software and digital experiences for businesses, churches, creators and organisations.';
$canonical_path      = $canonical_path ?? '/';
$og_image            = $og_image ?? site_url('assets/images/og-default.png');
$header_breadcrumbs  = $header_breadcrumbs ?? [];
$header_current_path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

// Active-state helper for the primary navigation.
// Directory-aware: /services.php AND any page under /services/ highlight
// "Services" (same for /solutions/ and /blog/), and the homepage highlights
// "Home" — rather than matching only an exact top-level filename.
$is_home = in_array(rtrim($header_current_path, '/'), ['', '/index.php', '/index'], true);
$nav_active = static function (string $path) use ($is_home): bool {
    if ($path === '/') {
        return $is_home;
    }
    $current = rtrim(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/', '/');
    $path    = '/' . ltrim($path, '/');
    // A hosting plans/enquiry URL belongs to the Web Hosting section, which
    // lives under Services — highlight "Services" for those pages too.
    if (strpos($current, '/hosting-') === 0) {
        return $path === '/services.php';
    }
    // A section root (e.g. /services.php) is active for the overview page
    // and for every page nested beneath it (/services/<page>.php).
    if (preg_match('#^/([a-z0-9-]+)\.php$#', $path, $m)) {
        $section = $m[1];
        if (in_array($section, ['services', 'solutions', 'blog'], true)) {
            return $current === '/' . $section . '.php'
                || strpos($current, '/' . $section . '/') === 0;
        }
    }
    return $current === $path;
};

// Primary navigation is defined once and rendered twice (desktop + mobile).
$primary_nav = [
    ['label' => 'Home',      'path' => '/'],
    ['label' => 'About',     'path' => '/about.php'],
    ['label' => 'Products',  'path' => '/index.php#platforms'],
    ['label' => 'Services',  'path' => '/services.php'],
    ['label' => 'Solutions', 'path' => '/solutions.php'],
    ['label' => 'Portfolio', 'path' => '/portfolio.php'],
    ['label' => 'Pricing',   'path' => '/pricing.php'],
    ['label' => 'Blog',      'path' => '/blog.php'],
    ['label' => 'Contact',   'path' => '/contact.php'],
];
?><!DOCTYPE html>
<html lang="en" data-whatsapp-number="<?= h(WHATSAPP_NUMBER) ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= h($page_title) ?></title>
<meta name="description" content="<?= h($meta_description) ?>">
<link rel="canonical" href="<?= h(site_url($canonical_path)) ?>">

<meta property="og:type" content="website">
<meta property="og:site_name" content="<?= h(SITE_NAME) ?>">
<meta property="og:title" content="<?= h($page_title) ?>">
<meta property="og:description" content="<?= h($meta_description) ?>">
<meta property="og:url" content="<?= h(site_url($canonical_path)) ?>">
<meta property="og:image" content="<?= h($og_image) ?>">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= h($page_title) ?>">
<meta name="twitter:description" content="<?= h($meta_description) ?>">
<meta name="twitter:image" content="<?= h($og_image) ?>">

<link rel="icon" href="<?= h(asset_url('images/favicon.svg')) ?>" type="image/svg+xml">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@600;700;800&family=IBM+Plex+Sans:wght@400;500;600&display=swap" rel="stylesheet">

<link rel="stylesheet" href="<?= h(versioned_asset('css/variables.css')) ?>">
<link rel="stylesheet" href="<?= h(versioned_asset('css/base.css')) ?>">
<link rel="stylesheet" href="<?= h(versioned_asset('css/typography.css')) ?>">
<link rel="stylesheet" href="<?= h(versioned_asset('css/header.css')) ?>">
<link rel="stylesheet" href="<?= h(versioned_asset('css/hero.css')) ?>">
<link rel="stylesheet" href="<?= h(versioned_asset('css/sections.css')) ?>">
<link rel="stylesheet" href="<?= h(versioned_asset('css/service-page.css')) ?>">
<link rel="stylesheet" href="<?= h(versioned_asset('css/hosting-plan.css')) ?>">
<link rel="stylesheet" href="<?= h(versioned_asset('css/contact.css')) ?>">
<link rel="stylesheet" href="<?= h(versioned_asset('css/footer.css')) ?>">
<link rel="stylesheet" href="<?= h(versioned_asset('css/responsive.css')) ?>">
<link rel="stylesheet" href="<?= h(versioned_asset('css/saas-refresh.css')) ?>">

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Organization",
  "name": "<?= h(SITE_LEGAL_NAME) ?>",
  "alternateName": "<?= h(SITE_NAME) ?>",
  "url": "<?= h(SITE_URL) ?>",
  "email": "<?= h(CONTACT_EMAIL_PRIMARY) ?>",
  "areaServed": "NG",
  "identifier": "RC <?= h(SITE_RC_NUMBER) ?>"
}
</script>
</head>
<body>
<a class="skip-link" href="#main">Skip to content</a>

<header class="site-header">
  <div class="container site-header__bar">
    <a href="<?= h(url('/')) ?>" class="brand">
      <!-- <span class="brand__mark" aria-hidden="true">M</span> -->
      <span><img src="<?= h(asset_url('images/martcodeit-logo.png')) ?>" alt="<?= h(SITE_NAME) ?>"></span>
    </a>

    <nav class="nav-primary" aria-label="Primary">
      <ul>
        <?php foreach ($primary_nav as $item): ?>
        <li><a href="<?= h(url($item['path'])) ?>" <?= $nav_active($item['path']) ? 'aria-current="page"' : '' ?>><?= h($item['label']) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </nav>

    <div class="header-actions">
      <a href="<?= h(url('/contact.php')) ?>" class="btn btn--primary">Start a Project</a>
      <button type="button" class="nav-toggle" aria-expanded="false" aria-controls="nav-mobile" aria-label="Open menu">
        <span class="nav-toggle__icon" aria-hidden="true"></span>
      </button>
    </div>
  </div>
</header>

<div id="nav-mobile" class="nav-mobile" aria-label="Mobile" role="dialog" aria-modal="true">
  <div class="nav-mobile__top">
    <a href="<?= h(url('/')) ?>" class="brand">
      <span class="brand__mark" aria-hidden="true">M</span>
      <span>Mart Code IT</span>
    </a>
    <button type="button" class="nav-mobile__close" aria-label="Close menu">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
    </button>
  </div>
  <nav class="nav-mobile__body" aria-label="Mobile primary">
    <ul>
      <?php foreach ($primary_nav as $item): ?>
      <li><a href="<?= h(url($item['path'])) ?>" <?= $nav_active($item['path']) ? 'aria-current="page"' : '' ?>><?= h($item['label']) ?> <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M5 12h14M13 6l6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></a></li>
      <?php endforeach; ?>
    </ul>
    <div class="nav-mobile__actions">
      <a href="<?= h(url('/contact.php')) ?>" class="btn btn--primary">Start a Project</a>
      <a href="#" data-whatsapp="general" class="btn btn--whatsapp">Chat on WhatsApp</a>
    </div>
    <div class="nav-mobile__meta">
      <span><?= h(CONTACT_EMAIL_PRIMARY) ?></span>
      <span>+<?= h(WHATSAPP_NUMBER) ?></span>
    </div>
  </nav>
</div>

<main id="main">
<?php if (!empty($header_breadcrumbs)): ?>
<nav class="breadcrumbs" aria-label="Breadcrumb">
  <div class="container">
    <ol>
      <li><a href="<?= h(url('/')) ?>">Home</a></li>
      <?php foreach ($header_breadcrumbs as $crumb): ?>
        <?php if (!empty($crumb['href'])): ?>
      <li><a href="<?= h(url($crumb['href'])) ?>"><?= h($crumb['label']) ?></a></li>
        <?php else: ?>
      <li aria-current="page"><?= h($crumb['label']) ?></li>
        <?php endif; ?>
      <?php endforeach; ?>
    </ol>
  </div>
</nav>
<?php endif; ?>
