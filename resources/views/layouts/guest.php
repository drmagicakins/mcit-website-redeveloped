<?php
/**
 * Guest layout — authentication pages and legal/error documents.
 * Expects $content plus optional $pageTitle.
 */

require_once RESOURCE_PATH . '/views/partials/icons.php';

$toasts     = pull_toasts();
$flashError = flash('error');
$flashOk    = flash('status');
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="robots" content="noindex, nofollow">
<meta name="theme-color" content="#031A3D">
<title><?= e($pageTitle ?? 'Sign in') ?> · MCIT Client Area</title>
<link rel="icon" href="<?= e(assets('images/favicon.svg')) ?>" type="image/svg+xml">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;550;600;650;700;750;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(assets('css/app/tokens.css')) ?>">
<link rel="stylesheet" href="<?= e(assets('css/app/base.css')) ?>">
<link rel="stylesheet" href="<?= e(assets('css/app/components.css')) ?>">
<link rel="stylesheet" href="<?= e(assets('css/app/auth.css')) ?>">
<meta name="csrf-token" content="<?= e(csrf_token()) ?>">
</head>
<body>
<a class="skip-link" href="#main-content">Skip to main content</a>

<?php if (!empty($authSplit)): ?>
<div class="auth">
  <aside class="auth__aside" aria-hidden="false">
    <div class="auth__brand">
      <span class="brand-mark" aria-hidden="true">MC</span>
      <div>
        <span class="auth__brand-text">MCIT</span>
        <span class="auth__brand-sub">Client Area</span>
      </div>
    </div>

    <div class="auth__pitch">
      <h2>Everything MCIT does for you, in one secure place.</h2>
      <p>Track projects, pay invoices, manage hosting and domains, and talk to our team — all from your MCIT Client Area.</p>
      <div class="auth__features">
        <div class="auth__feature"><span class="auth__feature-icon"><?= icon('projects') ?></span> Follow every project and update in real time</div>
        <div class="auth__feature"><span class="auth__feature-icon"><?= icon('billing') ?></span> View, pay and download invoices and receipts</div>
        <div class="auth__feature"><span class="auth__feature-icon"><?= icon('server') ?></span> Manage hosting, domains and business email</div>
      </div>

      <div class="auth__visual" aria-hidden="true">
        <div class="auth__visual-bar"><span class="auth__visual-dot"></span><span class="auth__visual-dot"></span><span class="auth__visual-dot"></span></div>
        <div class="auth__visual-grid">
          <div class="auth__visual-card"><div class="auth__visual-label"></div><div class="auth__visual-value"></div></div>
          <div class="auth__visual-card"><div class="auth__visual-label"></div><div class="auth__visual-value"></div></div>
          <div class="auth__visual-card auth__visual-card--wide">
            <div class="auth__visual-label"></div>
            <div class="auth__visual-line"></div>
            <div class="auth__visual-line" style="width:80%"></div>
            <div class="auth__visual-bar-fill"></div>
          </div>
        </div>
      </div>
    </div>

    <div class="auth__foot">
      <span><?= e(COMPANY_LEGAL_NAME) ?> · RC <?= e(COMPANY_RC) ?></span>
      <span><?= e(COMPANY_EMAIL) ?> · <?= e(COMPANY_PHONE_1) ?></span>
    </div>
  </aside>

  <main class="auth__main" id="main-content">
    <div class="auth__card">
      <div class="auth__mobile-brand">
        <span class="brand-mark" aria-hidden="true">MC</span>
        <div>
          <strong style="letter-spacing:0.04em">MCIT</strong>
          <div class="text-xs text-muted">Client Area</div>
        </div>
      </div>
      <?php if ($flashError): ?>
        <div class="alert alert--error" role="alert"><span class="alert__icon" aria-hidden="true">!</span><div class="alert__body"><?= e($flashError) ?></div></div>
      <?php endif; ?>
      <?php if ($flashOk): ?>
        <div class="alert alert--success" role="status"><span class="alert__icon" aria-hidden="true">✓</span><div class="alert__body"><?= e($flashOk) ?></div></div>
      <?php endif; ?>
      <?= $content ?? '' ?>
      <div class="auth__security"><?= icon('lock') ?> Protected by MCIT Security</div>
    </div>
  </main>
</div>
<?php else: ?>
  <?= $content ?? '' ?>
<?php endif; ?>

<div class="toast-stack" aria-live="polite" data-toast-stack></div>
<script type="application/json" id="mcit-config"><?= json_encode([
  'csrf'   => csrf_token(),
  'toasts' => $toasts,
], JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
<script src="<?= e(assets('js/app.js')) ?>" defer></script>
<?php if (!empty($pageScripts)): foreach ($pageScripts as $script): ?>
<script src="<?= e(assets('js/' . $script)) ?>" defer></script>
<?php endforeach; endif; ?>
</body>
</html>
