<?php
/**
 * 404 — PAGE NOT FOUND
 * ----------------------------------------------------------------------
 * Served for any URL that does not resolve to a real file. The status code
 * is set before the header is included so the response is a genuine 404,
 * not a soft 200 that search engines would index as a real page.
 *
 * Reached two ways:
 *   - Apache:  ErrorDocument 404 /404.php  (see .htaccess)
 *   - PHP's built-in server: router.php delegates missing paths here
 *
 * Uses the shared header/footer and the design-system hero classes
 * (.hero, .hero__badge, .hero__lede, .hero__actions) so it matches the rest
 * of the site. No page-specific CSS is added.
 */
http_response_code(404);

$page_title       = 'Page Not Found (404) | Mart Code I.T Limited';
$meta_description = 'The page you are looking for could not be found. Browse our services, hosting plans or contact Mart Code I.T Limited.';
$canonical_path   = '/404.php';

require __DIR__ . '/includes/header.php';
?>

<section class="hero" style="min-height:60vh;display:flex;align-items:center;">
  <div class="container" style="text-align:center;">
    <p class="hero__badge" style="margin-inline:auto;">
      <span class="dot" aria-hidden="true"></span> Error 404
    </p>

    <h1 style="margin-inline:auto;">This page went offline.</h1>

    <p class="hero__lede" style="margin-inline:auto;">
      The page you're looking for could not be found. It may have been moved,
      renamed, or never existed. Try one of the links below instead.
    </p>

    <div class="hero__actions" style="justify-content:center;">
      <a href="<?= h(url('/')) ?>" class="btn btn--primary">Back Home</a>
      <a href="<?= h(url('/contact.php')) ?>" class="btn btn--ghost-dark">Contact MCIT</a>
    </div>
  </div>
</section>

<!-- Helpful next steps instead of a dead end -->
<section class="section section--tight">
  <div class="container">
    <div class="section-head" style="text-align:center;margin-inline:auto;">
      <span class="pill"><span class="dot"></span> Where to next</span>
      <h2>Looking for something specific?</h2>
      <p>These are the pages visitors most often want.</p>
    </div>

    <div class="related-services">
      <a href="<?= h(url('/services.php')) ?>">Our Services &rarr;</a>
      <a href="<?= h(url('/hosting-plans.php')) ?>">Hosting Plans &rarr;</a>
      <a href="<?= h(url('/solutions.php')) ?>">Business Solutions &rarr;</a>
      <a href="<?= h(url('/pricing.php')) ?>">Pricing &rarr;</a>
      <a href="<?= h(url('/portfolio.php')) ?>">Portfolio &rarr;</a>
      <a href="<?= h(url('/blog.php')) ?>">Blog &rarr;</a>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
