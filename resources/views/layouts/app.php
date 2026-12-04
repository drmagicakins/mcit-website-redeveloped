<?php
/**
 * App shell — sidebar, topbar, mobile drawer, bottom nav, content slot.
 *
 * Expects from the controller:
 *   $content, $pageTitle, $currentPath, $breadcrumbs, $authUser, $navCounts
 * Optional page-level variables (header actions, tabs) are rendered by
 * each page view, not here.
 */

require_once RESOURCE_PATH . '/views/partials/icons.php';

$user        = $authUser ?? null;
$navCounts   = $navCounts ?? [];
$currentPath = $currentPath ?? '/dashboard';
$displayName = $user ? trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? '')) : 'Customer';
$displayName = $displayName !== '' ? $displayName : 'Customer';
$firstName   = $user['first_name'] ?? 'there';
$email       = $user['email'] ?? '';
$photo       = $profile['photo_path'] ?? null;
$toasts      = pull_toasts();
$flashError  = flash('error');
$unread      = (int) ($navCounts['notifications'] ?? 0);

$navGroups   = App\Support\Navigation::groups();
$userMenu    = App\Support\Navigation::userMenu();
$bottomNav   = App\Support\Navigation::bottomNav();
$activePath  = $activeNav ?? $currentPath;
$profile     = $profile ?? (App\Security\AuthContext::profile() ?? []);
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="robots" content="noindex, nofollow">
<meta name="theme-color" content="#031A3D">
<title><?= e($pageTitle ?? 'Dashboard') ?> · MCIT Client Area</title>
<link rel="icon" href="<?= e(assets('images/favicon.svg')) ?>" type="image/svg+xml">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;550;600;650;700;750;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(assets('css/app/tokens.css')) ?>">
<link rel="stylesheet" href="<?= e(assets('css/app/base.css')) ?>">
<link rel="stylesheet" href="<?= e(assets('css/app/shell.css')) ?>">
<link rel="stylesheet" href="<?= e(assets('css/app/components.css')) ?>">
<link rel="stylesheet" href="<?= e(assets('css/app/pages.css')) ?>">
<meta name="csrf-token" content="<?= e(csrf_token()) ?>">
</head>
<body data-page="<?= e(ltrim($currentPath, '/') ?: 'dashboard') ?>">
<a class="skip-link" href="#main-content">Skip to main content</a>

<div class="app">
  <!-- ================= Sidebar ================= -->
  <aside class="sidebar" id="sidebar" aria-label="Main navigation">
    <div class="sidebar__brand">
      <a href="<?= e(url('/dashboard')) ?>" class="brand-mark" aria-label="MCIT Client Area home" style="text-decoration:none">MC</a>
      <div class="brand-text">
        <span class="brand-text__name">MCIT</span>
        <span class="brand-text__sub">Client Area</span>
      </div>
      <button type="button" class="icon-btn sidebar__close" data-menu-close aria-label="Close navigation menu" style="display:none">
        <?= icon('close') ?>
      </button>
    </div>

    <div class="sidebar__scroll">
      <?php foreach ($navGroups as $groupLabel => $items): ?>
        <nav class="nav-group" aria-label="<?= e($groupLabel) ?>">
          <span class="nav-group__label"><?= e($groupLabel) ?></span>
          <?php foreach ($items as $item):
              $isActive = App\Support\Navigation::isActive($item['path'], $activePath);
              $badge = $item['badge'] ?? null;
              $badgeCount = $badge ? (int) ($navCounts[$badge] ?? 0) : 0;
          ?>
          <a class="nav-link" href="<?= e(url($item['path'])) ?>" <?= $isActive ? 'aria-current="page"' : '' ?>>
            <?= icon($item['icon'], 'nav-link__icon') ?>
            <span class="nav-link__label"><?= e($item['label']) ?></span>
            <?php if ($badgeCount > 0): ?>
              <span class="nav-badge" aria-label="<?= $badgeCount ?> unread"><?= $badgeCount > 99 ? '99+' : $badgeCount ?></span>
            <?php endif; ?>
          </a>
          <?php endforeach; ?>
        </nav>
      <?php endforeach; ?>
    </div>

    <div class="sidebar__footer">
      <form method="post" action="<?= e(url('/logout')) ?>">
        <?= csrf_field() ?>
        <button type="submit" class="nav-link" style="width:100%;border:0;background:none;cursor:pointer;text-align:left">
          <?= icon('logout', 'nav-link__icon') ?>
          <span class="nav-link__label">Logout</span>
        </button>
      </form>
      <p class="text-xs" style="color:#6D86AA;padding:10px 12px 0;margin:0">
        MCIT Client Area v1.0 · RC 1333471
      </p>
    </div>
  </aside>

  <div class="sidebar-backdrop" data-menu-backdrop></div>

  <!-- ================= Main ================= -->
  <div class="app__main">
    <header class="topbar">
      <button type="button" class="topbar__menu-btn" data-menu-open aria-label="Open navigation menu" aria-controls="sidebar" aria-expanded="false">
        <?= icon('menu') ?>
      </button>

      <form class="topbar__search" role="search" action="<?= e(url('/search')) ?>" method="get" data-search-form>
        <?= icon('search') ?>
        <label for="global-search" class="visually-hidden">Search your account</label>
        <input type="search" id="global-search" name="q" placeholder="Search invoices, projects, tickets…"
               value="<?= e($_GET['q'] ?? '') ?>" autocomplete="off" data-search-input
               aria-describedby="search-hint">
        <span id="search-hint" class="visually-hidden">Search results are limited to your own account.</span>
      </form>

      <div class="topbar__actions">
        <a href="<?= e(url('/notifications')) ?>" class="icon-btn" aria-label="<?= $unread > 0 ? $unread . ' unread notifications' : 'Notifications' ?>">
          <?= icon('bell') ?>
          <?php if ($unread > 0): ?><span class="icon-btn__dot" aria-hidden="true"><?= $unread > 9 ? '9+' : $unread ?></span><?php endif; ?>
        </a>
        <a href="<?= e(url('/knowledge-base')) ?>" class="icon-btn" aria-label="Help centre" title="Help centre">
          <?= icon('help') ?>
        </a>

        <div class="user-menu" data-dropdown>
          <button type="button" class="user-menu__trigger" aria-haspopup="true" aria-expanded="false" data-dropdown-trigger>
            <span class="avatar" aria-hidden="true"><?= $photo ? '<img src="' . e(url('/profile/photo')) . '" alt="">' : e(initials($displayName)) ?></span>
            <span class="user-menu__name"><?= e($displayName) ?></span>
            <?= icon('chevron', 'user-menu__chev') ?>
          </button>
          <div class="dropdown" hidden data-dropdown-panel>
            <div class="dropdown__header">
              <div class="dropdown__name"><?= e($displayName) ?></div>
              <div class="dropdown__email"><?= e($email) ?></div>
            </div>
            <?php foreach ($userMenu as $i => $item): ?>
              <?php if ($i === 5): ?><div class="dropdown__divider"></div><?php endif; ?>
              <a class="dropdown__item" href="<?= e(url($item['path'])) ?>"><?= e($item['label']) ?></a>
            <?php endforeach; ?>
            <div class="dropdown__divider"></div>
            <form method="post" action="<?= e(url('/logout')) ?>">
              <?= csrf_field() ?>
              <button type="submit" class="dropdown__item dropdown__item--danger" style="width:100%;border:0;background:none;cursor:pointer;text-align:left">Logout</button>
            </form>
          </div>
        </div>
      </div>
    </header>

    <main class="app__content" id="main-content" tabindex="-1">
      <?php if ($flashError): ?>
        <div class="alert alert--error" role="alert">
          <span class="alert__icon" aria-hidden="true">!</span>
          <div class="alert__body"><?= e($flashError) ?></div>
        </div>
      <?php endif; ?>

      <?php if (!empty($breadcrumbs)): ?>
        <nav class="breadcrumbs" aria-label="Breadcrumb">
          <ol>
            <li><a href="<?= e(url('/dashboard')) ?>">Dashboard</a></li>
            <?php foreach ($breadcrumbs as $crumb): ?>
              <?php if (!empty($crumb['href'])): ?>
                <li><a href="<?= e(url($crumb['href'])) ?>"><?= e($crumb['label']) ?></a></li>
              <?php else: ?>
                <li aria-current="page"><?= e($crumb['label']) ?></li>
              <?php endif; ?>
            <?php endforeach; ?>
          </ol>
        </nav>
      <?php endif; ?>

      <?= $content ?? '' ?>
    </main>
  </div>

  <!-- ================= Mobile bottom nav ================= -->
  <nav class="bottom-nav" aria-label="Quick navigation">
    <?php foreach ($bottomNav as $item): ?>
      <?php if (($item['action'] ?? '') === 'open-menu'): ?>
        <button type="button" class="bottom-nav__item" data-menu-open>
          <?= icon($item['icon']) ?><span><?= e($item['label']) ?></span>
        </button>
      <?php else: ?>
        <a class="bottom-nav__item" href="<?= e(url($item['path'])) ?>" <?= App\Support\Navigation::isActive($item['path'], $activePath) ? 'aria-current="page"' : '' ?>>
          <?= icon($item['icon']) ?><span><?= e($item['label']) ?></span>
        </a>
      <?php endif; ?>
    <?php endforeach; ?>
  </nav>
</div>

<!-- Toast stack -->
<div class="toast-stack" aria-live="polite" aria-atomic="false" data-toast-stack></div>
<script type="application/json" id="mcit-config"><?= json_encode([
  'csrf'           => csrf_token(),
  'base'           => '',
  'toasts'         => $toasts,
  'sessionTimeout' => (int) SESSION_LIFETIME,
], JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
<script src="<?= e(assets('js/app.js')) ?>" defer></script>
<?php if (!empty($pageScripts)): foreach ($pageScripts as $script): ?>
<script src="<?= e(assets('js/' . $script)) ?>" defer></script>
<?php endforeach; endif; ?>
</body>
</html>
