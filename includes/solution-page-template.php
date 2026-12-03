<?php
/**
 * Reusable solution-page template.
 * Expects a $solution array with:
 *   slug, title, meta_description, breadcrumb_label, badge, h1, lede,
 *   problem_heading, problem_text, solution_heading, solution,
 *   features (array of [title, desc]),
 *   benefits (array of [title, desc]),
 *   implementation (array of [title, desc]) — short numbered steps,
 *   related (array of [label, href]), whatsapp_context, cta_label
 */

if (!isset($solution)) {
    throw new RuntimeException('Solution page template requires a $solution array.');
}

$page_title       = $solution['title'];
$meta_description = $solution['meta_description'];
$canonical_path   = '/solutions/' . $solution['slug'] . '.php';

// Solution enquiries are handled as Custom Software requests, so the contact
// form opens with that service already selected instead of a blank dropdown.
$solution_cta_href = $solution['cta_href']
    ?? url('/contact.php?service=' . rawurlencode($solution['enquiry_service'] ?? 'Custom Software'));

// Header B: the directory-aware header. It derives the breadcrumb trail
// from $solution (see includes/service-header.php) and renders the same
// shared header bar, CSS and navigation as every other page.
require __DIR__ . '/service-header.php';
?>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    {"@type": "ListItem", "position": 1, "name": "Home", "item": "<?= h(site_url('/')) ?>"},
    {"@type": "ListItem", "position": 2, "name": "Solutions", "item": "<?= h(site_url('/solutions.php')) ?>"},
    {"@type": "ListItem", "position": 3, "name": "<?= h($solution['breadcrumb_label']) ?>", "item": "<?= h(site_url($canonical_path)) ?>"}
  ]
}
</script>

<section class="service-hero">
  <div class="container">
    <span class="pill"><span class="dot"></span> <?= h($solution['badge']) ?></span>
    <h1><?= h($solution['h1']) ?></h1>
    <p class="lede"><?= h($solution['lede']) ?></p>
    <p style="color:var(--gold);font-size:var(--step--1);font-weight:600;">Configurable solution — built and adapted around your organisation's specific requirements.</p>
    <div class="service-hero__actions">
      <a href="<?= h($solution_cta_href) ?>" class="btn btn--primary"><?= h($solution['cta_label']) ?></a>
      <a href="#" data-whatsapp="<?= h($solution['whatsapp_context']) ?>" class="btn btn--whatsapp">Chat on WhatsApp</a>
    </div>
  </div>
</section>

<!-- PROBLEM -->
<section class="section section--tight">
  <div class="container" style="max-width:800px;">
    <h2><?= h($solution['problem_heading']) ?></h2>
    <p class="lede"><?= h($solution['problem_text']) ?></p>
  </div>
</section>

<!-- SOLUTION -->
<section class="section section--tight" style="background:var(--paper-raised);">
  <div class="container" style="max-width:800px;">
    <h2><?= h($solution['solution_heading']) ?></h2>
    <?php foreach ($solution['solution'] as $para): ?>
      <p><?= h($para) ?></p>
    <?php endforeach; ?>
  </div>
</section>

<!-- FEATURES -->
<section class="section section--dark">
  <div class="container">
    <div class="section-head">
      <span class="pill"><span class="dot"></span> Key features</span>
      <h2>What's included</h2>
    </div>
    <ul class="feature-list" style="grid-template-columns: repeat(auto-fit, minmax(280px,1fr)); display:grid;">
      <?php foreach ($solution['features'] as $f): ?>
      <li>
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M20 6L9 17l-5-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        <span><strong><?= h($f[0]) ?></strong><?= h($f[1]) ?></span>
      </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<!-- BENEFITS -->
<section class="section">
  <div class="container">
    <div class="section-head">
      <span class="pill"><span class="dot"></span> Benefits</span>
      <h2>Why organisations choose this solution</h2>
    </div>
    <div class="benefit-grid">
      <?php foreach ($solution['benefits'] as $b): ?>
      <div class="benefit">
        <h4><svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M20 6L9 17l-5-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg><?= h($b[0]) ?></h4>
        <p><?= h($b[1]) ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- IMPLEMENTATION -->
<section class="section section--dark" style="background:var(--ink-800);">
  <div class="container">
    <div class="section-head">
      <span class="pill"><span class="dot"></span> Implementation</span>
      <h2>How we roll this out for your organisation</h2>
    </div>
    <div class="process-list">
      <?php foreach ($solution['implementation'] as $i => $step): ?>
      <div class="process-item">
        <span class="process-item__num"><?= sprintf('%02d', $i + 1) ?></span>
        <div><h4><?= h($step[0]) ?></h4><p><?= h($step[1]) ?></p></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- RELATED -->
<section class="section section--tight">
  <div class="container">
    <div class="section-head">
      <span class="pill"><span class="dot"></span> Related</span>
      <h2>Other solutions you may need</h2>
    </div>
    <div class="related-services">
      <?php foreach ($solution['related'] as $r): ?>
        <a href="<?= h(url($r[1])) ?>"><?= h($r[0]) ?> →</a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="section">
  <div class="container">
    <div class="cta-band">
      <div>
        <h2><?= h($solution['cta_label']) ?></h2>
        <p>Tell us about your organisation and we'll advise on the right approach.</p>
      </div>
      <div class="cta-band__actions">
        <a href="<?= h($solution_cta_href) ?>" class="btn btn--primary"><?= h($solution['cta_label']) ?></a>
        <a href="#" data-whatsapp="<?= h($solution['whatsapp_context']) ?>" class="btn btn--ghost-dark">Chat on WhatsApp</a>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/footer.php'; ?>
