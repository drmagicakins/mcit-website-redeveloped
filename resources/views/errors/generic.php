<?php
/** Generic error page. Expects $status, $message, $reference (all optional). */
$status = $status ?? 500;
$message = $message ?? '';
$reference = $reference ?? null;
$titles = [
    403 => 'Access denied',
    404 => 'Page not found',
    405 => 'Method not allowed',
    419 => 'Session expired',
    429 => 'Too many requests',
    500 => 'Something went wrong',
    503 => 'Service unavailable',
];
$title = $titles[$status] ?? 'Something went wrong';
$homeHref = !empty($_SESSION['user_id']) ? '/dashboard' : '/login';
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?= e($title) ?> · MCIT</title>
<link rel="icon" href="<?= e(assets('images/favicon.svg')) ?>" type="image/svg+xml">
<link rel="stylesheet" href="<?= e(assets('css/app/tokens.css')) ?>">
<link rel="stylesheet" href="<?= e(assets('css/app/base.css')) ?>">
<link rel="stylesheet" href="<?= e(assets('css/app/components.css')) ?>">
<link rel="stylesheet" href="<?= e(assets('css/app/auth.css')) ?>">
</head>
<body>
<main class="error-page" id="main-content">
  <div class="error-page__inner">
    <div class="error-page__code"><?= e((string) $status) ?></div>
    <h1><?= e($title) ?></h1>
    <p>
      <?php if ($message !== ''): ?>
        <?= e($message) ?>
      <?php elseif ($status === 404): ?>
        The page you're looking for doesn't exist or may have moved.
      <?php elseif ($status === 419): ?>
        Your session expired for security. Please go back and try again.
      <?php elseif ($status === 429): ?>
        You've made too many requests. Please wait a moment and try again.
      <?php else: ?>
        Please try again. If the problem continues, contact MCIT support.
      <?php endif; ?>
    </p>
    <div class="btn-row" style="justify-content:center;margin-top:var(--sp-4)">
      <a href="<?= e(url($homeHref)) ?>" class="btn btn--primary">Go to <?= !empty($_SESSION['user_id']) ? 'dashboard' : 'sign in' ?></a>
      <a href="<?= e(url('/support/new')) ?>" class="btn btn--secondary">Contact support</a>
    </div>
    <?php if ($reference): ?><div class="error-page__ref">Reference: <?= e($reference) ?></div><?php endif; ?>
  </div>
</main>
</body>
</html>
