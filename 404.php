<?php
http_response_code(404);
$page_title       = 'Page Not Found | Mart Code I.T Limited';
$meta_description = 'The page you are looking for could not be found.';
$canonical_path   = '/404.php';
require __DIR__ . '/includes/header.php';
?>

<section class="hero" style="min-height:60vh;display:flex;align-items:center;">
  <div class="container" style="text-align:center;">
    <p class="hero__eyebrow" style="color:var(--gold);">404</p>
    <h1>This page went offline.</h1>
    <p class="hero__lede" style="margin-inline:auto;">The page you're looking for could not be found. It may have been moved, renamed, or never existed.</p>
    <div class="hero__actions" style="justify-content:center;">
      <a href="<?= h(url('/')) ?>" class="btn btn--primary">Back Home</a>
      <a href="<?= h(url('/contact.php')) ?>" class="btn btn--ghost-dark">Contact MCIT</a>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
