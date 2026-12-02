<?php
require_once __DIR__ . '/functions.php';

$page_title       = $page_title ?? SITE_NAME . ' — SaaS Platforms & Digital Innovation';
$meta_description = $meta_description ?? 'Mart Code I.T Limited (RC 1333471) delivers SaaS platforms, custom software and digital experiences for businesses, churches, creators and organisations.';
$canonical_path   = $canonical_path ?? '/';
$og_image         = $og_image ?? site_url('assets/images/og-default.png');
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

<link rel="icon" href="assets/images/favicon.svg" type="image/svg+xml">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@600;700;800&family=IBM+Plex+Sans:wght@400;500;600&display=swap" rel="stylesheet">

<link rel="stylesheet" href="assets/css/variables.css">
<link rel="stylesheet" href="assets/css/base.css">
<link rel="stylesheet" href="assets/css/typography.css">
<link rel="stylesheet" href="assets/css/header.css">
<link rel="stylesheet" href="assets/css/hero.css">
<link rel="stylesheet" href="assets/css/sections.css">
<link rel="stylesheet" href="assets/css/service-page.css">
<link rel="stylesheet" href="assets/css/contact.css">
<link rel="stylesheet" href="assets/css/footer.css">
<link rel="stylesheet" href="assets/css/responsive.css">
<link rel="stylesheet" href="assets/css/saas-refresh.css">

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
    <a href="index.php" class="brand">
      <!-- <span class="brand__mark" aria-hidden="true">M</span> -->
      <span><img src="assets/images/martcodeit-logo.png" alt="<?= h(SITE_NAME) ?>"></span>
    </a>

    <nav class="nav-primary" aria-label="Primary">
      <ul>
        <li><a href="index.php" <?= is_active_nav('index.php') ? 'aria-current="page"' : '' ?>>Home</a></li>
        <li><a href="about.php" <?= is_active_nav('about.php') ? 'aria-current="page"' : '' ?>>About</a></li>
        <li><a href="index.php#platforms">Products</a></li>
        <li><a href="services.php" <?= is_active_nav('services.php') ? 'aria-current="page"' : '' ?>>Services</a></li>
        <li><a href="solutions.php" <?= is_active_nav('solutions.php') ? 'aria-current="page"' : '' ?>>Solutions</a></li>
        <li><a href="portfolio.php" <?= is_active_nav('portfolio.php') ? 'aria-current="page"' : '' ?>>Portfolio</a></li>
        <li><a href="pricing.php" <?= is_active_nav('pricing.php') ? 'aria-current="page"' : '' ?>>Pricing</a></li>
        <li><a href="blog.php" <?= is_active_nav('blog.php') ? 'aria-current="page"' : '' ?>>Blog</a></li>
        <li><a href="contact.php" <?= is_active_nav('contact.php') ? 'aria-current="page"' : '' ?>>Contact</a></li>
      </ul>
    </nav>

    <div class="header-actions">
      <a href="contact.php" class="btn btn--primary">Start a Project</a>
      <button type="button" class="nav-toggle" aria-expanded="false" aria-controls="nav-mobile" aria-label="Open menu">
        <span class="nav-toggle__icon" aria-hidden="true"></span>
      </button>
    </div>
  </div>
</header>

<div id="nav-mobile" class="nav-mobile" aria-label="Mobile" role="dialog" aria-modal="true">
  <div class="nav-mobile__top">
    <a href="index.php" class="brand">
      <span class="brand__mark" aria-hidden="true">M</span>
      <span>Mart Code IT</span>
    </a>
    <button type="button" class="nav-mobile__close" aria-label="Close menu">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
    </button>
  </div>
  <nav class="nav-mobile__body" aria-label="Mobile primary">
    <ul>
      <li><a href="index.php">Home <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M5 12h14M13 6l6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></a></li>
      <li><a href="about.php">About <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M5 12h14M13 6l6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></a></li>
      <li><a href="index.php#platforms">Products</a></li>
        <li><a href="services.php">Services <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M5 12h14M13 6l6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></a></li>
      <li><a href="solutions.php">Solutions <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M5 12h14M13 6l6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></a></li>
      <li><a href="portfolio.php">Portfolio <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M5 12h14M13 6l6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></a></li>
      <li><a href="pricing.php">Pricing <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M5 12h14M13 6l6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></a></li>
      <li><a href="blog.php">Blog <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M5 12h14M13 6l6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></a></li>
      <li><a href="contact.php">Contact <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M5 12h14M13 6l6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></a></li>
    </ul>
    <div class="nav-mobile__actions">
      <a href="contact.php" class="btn btn--primary">Start a Project</a>
      <a href="#" data-whatsapp="general" class="btn btn--whatsapp">Chat on WhatsApp</a>
    </div>
    <div class="nav-mobile__meta">
      <span><?= h(CONTACT_EMAIL_PRIMARY) ?></span>
      <span>+<?= h(WHATSAPP_NUMBER) ?></span>
    </div>
  </nav>
</div>

<main id="main">
