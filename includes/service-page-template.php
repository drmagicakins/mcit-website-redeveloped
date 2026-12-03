<?php
/**
 * Reusable service-page template.
 *
 * Expects a $service associative array to be set before this file
 * is included. Required keys:
 *   slug, title, meta_description, breadcrumb_label, badge, h1, lede,
 *   problem_heading, problem_text, explanation_heading, explanation,
 *   features (array of [title, desc]),
 *   benefits (array of [title, desc]),
 *   faqs (array of [q, a]),
 *   related (array of [label, href]),
 *   whatsapp_context, cta_label
 * Optional: technologies (array of strings)
 */

if (!isset($service)) {
    throw new RuntimeException('Service page template requires a $service array.');
}

$page_title       = $service['title'];
$meta_description = $service['meta_description'];
$canonical_path   = '/services/' . $service['slug'] . '.php';

// Where the page's primary CTA goes. A service can point straight at its
// dedicated destination (e.g. the hosting service page sends visitors to
// /hosting-plans.php instead of the generic contact form) by setting
// $service['cta_href']. When it is not set, the contact page is used as
// before, with the service preselected if the page provides one.
$service_cta_href = $service['cta_href']
    ?? url('/contact.php' . (!empty($service['enquiry_service']) ? '?service=' . rawurlencode($service['enquiry_service']) : ''));

// Secondary hero CTA (e.g. hosting's "Talk to Our Team"). Its href is a raw
// site path and is escaped once, at output, like every other link.
$service_cta_secondary = $service['cta_secondary'] ?? null;

// Header B: the directory-aware header. It derives the breadcrumb trail
// from $service (see includes/service-header.php) and renders the same
// shared header bar, CSS and navigation as every other page.
require __DIR__ . '/service-header.php';
?>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    {"@type": "ListItem", "position": 1, "name": "Home", "item": "<?= h(site_url('/')) ?>"},
    {"@type": "ListItem", "position": 2, "name": "Services", "item": "<?= h(site_url('services.php')) ?>"},
    {"@type": "ListItem", "position": 3, "name": "<?= h($service['breadcrumb_label']) ?>", "item": "<?= h(site_url($canonical_path)) ?>"}
  ]
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Service",
  "name": "<?= h($service['breadcrumb_label']) ?>",
  "provider": {"@type": "Organization", "name": "<?= h(SITE_LEGAL_NAME) ?>"},
  "areaServed": "NG",
  "description": "<?= h($service['meta_description']) ?>"
}
</script>

<!-- SERVICE HERO -->
<section class="service-hero">
  <div class="container">
    <span class="pill"><span class="dot"></span> <?= h($service['badge']) ?></span>
    <h1><?= h($service['h1']) ?></h1>
    <p class="lede"><?= h($service['lede']) ?></p>
    <div class="service-hero__actions">
      <a href="<?= h($service_cta_href) ?>" class="btn btn--primary"><?= h($service['cta_label']) ?></a>
      <?php if (!empty($service_cta_secondary['label']) && !empty($service_cta_secondary['href'])): ?>
        <a href="<?= h($service_cta_secondary['href']) ?>" class="btn btn--ghost-dark"><?= h($service_cta_secondary['label']) ?></a>
      <?php endif; ?>
      <a href="#" data-whatsapp="<?= h($service['whatsapp_context']) ?>" class="btn btn--whatsapp">Chat on WhatsApp</a>
    </div>
  </div>
</section>

<!-- PROBLEM -->
<section class="section section--tight">
  <div class="container" style="max-width:800px;">
    <h2><?= h($service['problem_heading']) ?></h2>
    <p class="lede"><?= h($service['problem_text']) ?></p>
  </div>
</section>

<!-- EXPLANATION -->
<section class="section section--tight" style="background:var(--paper-raised);">
  <div class="container" style="max-width:800px;">
    <h2><?= h($service['explanation_heading']) ?></h2>
    <?php foreach ($service['explanation'] as $para): ?>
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
      <?php foreach ($service['features'] as $f): ?>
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
      <h2>Why it matters for your business</h2>
    </div>
    <div class="benefit-grid">
      <?php foreach ($service['benefits'] as $b): ?>
      <div class="benefit">
        <h4><svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M20 6L9 17l-5-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg><?= h($b[0]) ?></h4>
        <p><?= h($b[1]) ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- PROCESS (shared six-step, consistent across services) -->
<section class="section section--dark" style="background:var(--ink-800);">
  <div class="container">
    <div class="section-head">
      <span class="pill"><span class="dot"></span> Our process</span>
      <h2>How we deliver this service</h2>
    </div>
    <div class="process-list">
      <div class="process-item"><span class="process-item__num">01</span><div><h4>Discover</h4><p>We take time to understand your business and what this project needs to achieve.</p></div></div>
      <div class="process-item"><span class="process-item__num">02</span><div><h4>Plan</h4><p>We define requirements, scope and technical architecture before building anything.</p></div></div>
      <div class="process-item"><span class="process-item__num">03</span><div><h4>Design</h4><p>We create the interface and experience your users will actually interact with.</p></div></div>
      <div class="process-item"><span class="process-item__num">04</span><div><h4>Develop</h4><p>We build the solution using current, maintainable technologies.</p></div></div>
      <div class="process-item"><span class="process-item__num">05</span><div><h4>Test</h4><p>We check functionality, performance and security before anything goes live.</p></div></div>
      <div class="process-item"><span class="process-item__num">06</span><div><h4>Launch &amp; Support</h4><p>We deploy your project and remain available for ongoing support.</p></div></div>
    </div>
  </div>
</section>

<?php if (!empty($service['technologies'])): ?>
<!-- TECHNOLOGIES -->
<section class="section section--tight">
  <div class="container">
    <div class="section-head">
      <span class="pill"><span class="dot"></span> Technology</span>
      <h2>Built with proven, maintainable tools</h2>
    </div>
    <div class="tech-chips">
      <?php foreach ($service['technologies'] as $t): ?>
        <span><?= h($t) ?></span>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- FAQs -->
<section class="section" style="background:var(--paper-raised);">
  <div class="container">
    <div class="section-head">
      <span class="pill"><span class="dot"></span> FAQs</span>
      <h2>Common questions</h2>
    </div>
    <div class="faq-list">
      <?php foreach ($service['faqs'] as $i => $faq): ?>
      <div class="faq-item">
        <button type="button" class="faq-item__question" aria-expanded="false">
          <?= h($faq[0]) ?>
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M6 9l6 6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </button>
        <div class="faq-item__answer"><p><?= h($faq[1]) ?></p></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    <?php foreach ($service['faqs'] as $i => $faq): ?>
    {
      "@type": "Question",
      "name": <?= json_encode($faq[0]) ?>,
      "acceptedAnswer": {"@type": "Answer", "text": <?= json_encode($faq[1]) ?>}
    }<?= $i < count($service['faqs']) - 1 ? ',' : '' ?>
    <?php endforeach; ?>
  ]
}
</script>

<!-- RELATED SERVICES -->
<section class="section section--tight">
  <div class="container">
    <div class="section-head">
      <span class="pill"><span class="dot"></span> Related</span>
      <h2>Other services you may need</h2>
    </div>
    <div class="related-services">
      <?php foreach ($service['related'] as $r): ?>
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
        <h2><?= h($service['cta_label']) ?></h2>
        <p>Tell us about your project and we'll respond with next steps.</p>
      </div>
      <div class="cta-band__actions">
        <a href="<?= h($service_cta_href) ?>" class="btn btn--primary"><?= h($service['cta_label']) ?></a>
        <a href="#" data-whatsapp="<?= h($service['whatsapp_context']) ?>" class="btn btn--ghost-dark">Chat on WhatsApp</a>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/footer.php'; ?>
