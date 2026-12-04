<?php /** @var string $title @var array $intro @var string $slug */ ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?= e($title) ?> · MCIT</title>
<link rel="icon" href="<?= e(assets('images/favicon.svg')) ?>" type="image/svg+xml">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(assets('css/app/tokens.css')) ?>">
<link rel="stylesheet" href="<?= e(assets('css/app/base.css')) ?>">
<link rel="stylesheet" href="<?= e(assets('css/app/components.css')) ?>">
<link rel="stylesheet" href="<?= e(assets('css/app/auth.css')) ?>">
</head>
<body>
<main class="doc-page">
  <div class="doc-brand">
    <span class="brand-mark" aria-hidden="true">MC</span>
    <div>
      <div class="doc-brand__name">MCIT</div>
      <div class="doc-brand__sub"><?= e(COMPANY_LEGAL_NAME) ?> · RC <?= e(COMPANY_RC) ?></div>
    </div>
  </div>

  <h1><?= e($title) ?></h1>
  <div class="doc-placeholder">
    This is a placeholder page. The official <?= e($title) ?> will be published here once
    supplied by MCIT. For questions, contact <?= e(COMPANY_EMAIL) ?>.
  </div>

  <?php foreach ($intro as $para): ?>
    <p><?= e($para) ?></p>
  <?php endforeach; ?>

  <h2>About MCIT</h2>
  <p>
    MCIT is the trading brand of <?= e(COMPANY_LEGAL_NAME) ?>, providing technology, innovation
    and growth services to businesses and organisations. Our office is located at
    <?= e(COMPANY_ADDRESS) ?>
  </p>
  <p>
    Phone: <?= e(COMPANY_PHONE_1) ?> · <?= e(COMPANY_PHONE_2) ?><br>
    Email: <?= e(COMPANY_EMAIL) ?> · <?= e(COMPANY_EMAIL_2) ?>
  </p>

  <p style="margin-top:var(--sp-8)">
    <a href="<?= e(url('/login')) ?>" class="btn btn--secondary">Back to Client Area</a>
  </p>
</main>
</body>
</html>
