<?php
/**
 * HOSTING PLANS PAGE
 * ----------------------------------------------------------------------
 * Public comparison page for MCIT web hosting. All plan data comes from
 * includes/hosting-plans.php — this file contains no plan names, prices or
 * allowances of its own.
 *
 * URL: /hosting-plans.php
 */

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/hosting-plans.php';

$plans           = mcit_hosting_plans();
$comparison_rows = mcit_hosting_comparison_rows();
// Rows that carry at least one confirmed allowance — the table shows only
// these, and any remaining unconfirmed items are covered by one note below.
$confirmed_rows  = mcit_hosting_confirmed_rows($plans);
$show_all_specs  = count($confirmed_rows) === count($comparison_rows);

$page_title       = 'Web Hosting Plans — Linux & Windows Hosting | Mart Code I.T Limited';
$meta_description = 'Compare web hosting plans from Mart Code I.T Limited (RC 1333471) — Linux and Windows hosting with cPanel access, MySQL databases and email on your own domain.';
$canonical_path   = '/hosting-plans.php';
$header_breadcrumbs = [
    ['label' => 'Services', 'href' => '/services.php'],
    ['label' => 'Web Hosting', 'href' => '/services/web-hosting.php'],
    ['label' => 'Hosting Plans'],
];

require __DIR__ . '/includes/header.php';
?>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    {"@type": "ListItem", "position": 1, "name": "Home", "item": "<?= h(site_url('/')) ?>"},
    {"@type": "ListItem", "position": 2, "name": "Services", "item": "<?= h(site_url('services.php')) ?>"},
    {"@type": "ListItem", "position": 3, "name": "Web Hosting", "item": "<?= h(site_url('services/web-hosting.php')) ?>"},
    {"@type": "ListItem", "position": 4, "name": "Hosting Plans", "item": "<?= h(site_url('hosting-plans.php')) ?>"}
  ]
}
</script>

<!-- A. HERO -->
<section class="service-hero hosting-hero">
  <div class="container">
    <span class="pill"><span class="dot"></span> Hosting plans</span>
    <h1>Web Hosting Plans</h1>
    <p class="lede">Linux and Windows hosting sized for anything from a small business website to a larger, higher-traffic platform — with cPanel access, MySQL databases and email on your own domain. Compare the plans below, or talk to us and we'll recommend the right fit.</p>
    <div class="service-hero__actions">
      <a href="#plans" class="btn btn--primary">Choose a Hosting Plan</a>
      <a href="<?= h(url('/contact.php?service=Hosting')) ?>" class="btn btn--ghost-dark">Talk to Our Team</a>
    </div>
  </div>
</section>

<!-- B. PLANS -->
<section class="section hosting-plans-section" id="plans">
  <div class="container">
    <div class="section-head">
      <span class="pill"><span class="dot"></span> Compare plans</span>
      <h2>Hosting plans</h2>
      <p>Each plan is provided on Linux or Windows, depending on what your website requires. Allowances are confirmed with you before your account is set up.</p>
    </div>

    <div class="hosting-plans">
      <?php foreach ($plans as $plan): ?>
      <article class="hosting-plan<?= !empty($plan['featured']) ? ' hosting-plan--featured' : '' ?>" id="plan-<?= h($plan['slug']) ?>">
        <?php if (!empty($plan['featured'])): ?>
          <span class="hosting-plan__badge">Most suitable for growing sites</span>
        <?php endif; ?>

        <h3 class="hosting-plan__name"><?= h($plan['name']) ?></h3>
        <p class="hosting-plan__tagline"><?= h($plan['tagline']) ?></p>

        <p class="hosting-plan__price">
          <?= h(mcit_hosting_price($plan)) ?>
          <?php if (!empty($plan['price'])): ?><small><?= h($plan['period']) ?></small><?php endif; ?>
        </p>
        <?php if (empty($plan['price'])): ?>
          <p class="hosting-plan__price-note">Pricing is confirmed when you enquire — we'll quote the current rate for this plan.</p>
        <?php endif; ?>

        <dl class="hosting-plan__specs">
          <?php foreach ($confirmed_rows as $row): ?>
            <?php [$key, $label] = $row; ?>
            <div>
              <dt><?= h($label) ?></dt>
              <dd><?= h(mcit_hosting_cell($plan, $key)) ?></dd>
            </div>
          <?php endforeach; ?>
        </dl>
        <?php if (!$show_all_specs): ?>
          <p class="hosting-plan__specs-note">Storage, bandwidth, email and database allowances for this plan are confirmed when you enquire.</p>
        <?php endif; ?>

        <ul class="hosting-plan__highlights">
          <?php foreach ($plan['highlights'] as $highlight): ?>
            <li>
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M20 6L9 17l-5-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
              <?= h($highlight) ?>
            </li>
          <?php endforeach; ?>
        </ul>

        <p class="hosting-plan__best-for"><strong>Best for:</strong> <?= h($plan['best_for']) ?></p>

        <a href="<?= h(hosting_enquiry_url($plan['slug'])) ?>" class="btn <?= !empty($plan['featured']) ? 'btn--primary' : 'btn--outline' ?> hosting-plan__cta">Choose <?= h($plan['name']) ?></a>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- C. COMPARISON TABLE -->
<section class="section section--tight" style="background:var(--paper-raised);" id="compare">
  <div class="container">
    <div class="section-head">
      <span class="pill"><span class="dot"></span> Side by side</span>
      <h2>Plan comparison</h2>
      <p>The same information as the cards above, laid out for a quick side-by-side comparison.</p>
    </div>

    <div class="table-scroll" role="region" aria-label="Hosting plan comparison table" tabindex="0">
      <table class="compare-table">
        <caption class="visually-hidden">Comparison of MCIT web hosting plans</caption>
        <thead>
          <tr>
            <th scope="col">Feature</th>
            <?php foreach ($plans as $plan): ?>
              <th scope="col"><?= h($plan['name']) ?></th>
            <?php endforeach; ?>
          </tr>
        </thead>
        <tbody>
          <tr>
            <th scope="row">Price</th>
            <?php foreach ($plans as $plan): ?>
              <td><?= h(mcit_hosting_price($plan)) ?><?php if (!empty($plan['price'])): ?> <small><?= h($plan['period']) ?></small><?php endif; ?></td>
            <?php endforeach; ?>
          </tr>
          <?php foreach ($confirmed_rows as $row): ?>
            <?php [$key, $label] = $row; ?>
            <tr>
              <th scope="row"><?= h($label) ?></th>
              <?php foreach ($plans as $plan): ?>
                <td><?= h(mcit_hosting_cell($plan, $key)) ?></td>
              <?php endforeach; ?>
            </tr>
          <?php endforeach; ?>
          <tr>
            <th scope="row">Best for</th>
            <?php foreach ($plans as $plan): ?>
              <td><?= h($plan['best_for']) ?></td>
            <?php endforeach; ?>
          </tr>
          <tr>
            <th scope="row"><span class="visually-hidden">Choose a plan</span></th>
            <?php foreach ($plans as $plan): ?>
              <td><a href="<?= h(hosting_enquiry_url($plan['slug'])) ?>" class="compare-table__cta">Choose <?= h($plan['name']) ?></a></td>
            <?php endforeach; ?>
          </tr>
        </tbody>
      </table>
    </div>
    <p class="compare-table__note">
      <?php if (!$show_all_specs): ?>Storage, bandwidth, email account and database allowances are confirmed with you when you enquire — we don't list a figure we can't stand behind. <?php endif; ?>Need something larger, or a custom configuration? <a href="<?= h(url('/contact.php?service=Hosting')) ?>">Talk to our team</a> and we'll scope it with you.
    </p>
  </div>
</section>

<!-- D. WHY CHOOSE MCIT -->
<section class="section section--dark">
  <div class="container">
    <div class="section-head">
      <span class="pill"><span class="dot"></span> Why MCIT</span>
      <h2>Why choose MCIT hosting?</h2>
      <p>Hosting from the same team that builds and supports your website.</p>
    </div>
    <div class="benefit-grid">
      <div class="benefit">
        <h4><svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M20 6L9 17l-5-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>Linux &amp; Windows options</h4>
        <p>Choose the server environment that fits your site's requirements.</p>
      </div>
      <div class="benefit">
        <h4><svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M20 6L9 17l-5-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>One familiar control panel</h4>
        <p>cPanel access so you or your developer can manage files, databases and email directly.</p>
      </div>
      <div class="benefit">
        <h4><svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M20 6L9 17l-5-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>Room to grow</h4>
        <p>Move up a plan as your traffic, storage or email needs increase.</p>
      </div>
      <div class="benefit">
        <h4><svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M20 6L9 17l-5-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>Support from the team that built your site</h4>
        <p>Reach us for setup help and hosting-related issues, rather than being passed around.</p>
      </div>
    </div>
  </div>
</section>

<!-- E. FEATURES -->
<section class="section">
  <div class="container">
    <div class="section-head">
      <span class="pill"><span class="dot"></span> Included</span>
      <h2>Hosting features</h2>
      <p>Standard features available across our hosting plans.</p>
    </div>
    <ul class="feature-list" style="grid-template-columns: repeat(auto-fit, minmax(280px,1fr)); display:grid;">
      <li>
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M20 6L9 17l-5-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        <span><strong>Linux &amp; Windows hosting</strong>Pick the environment your site needs.</span>
      </li>
      <li>
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M20 6L9 17l-5-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        <span><strong>cPanel access</strong>Manage files, databases and email through a standard control panel.</span>
      </li>
      <li>
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M20 6L9 17l-5-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        <span><strong>MySQL databases</strong>Database allowances scaled to your plan.</span>
      </li>
      <li>
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M20 6L9 17l-5-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        <span><strong>Email accounts</strong>Set up mailboxes on your own domain where included in your plan.</span>
      </li>
      <li>
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M20 6L9 17l-5-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        <span><strong>Website migration</strong>We can assist with moving an existing site and its database to our hosting.</span>
      </li>
      <li>
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M20 6L9 17l-5-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        <span><strong>Bundled with website packages</strong>Hosting is often included as part of our website development packages.</span>
      </li>
    </ul>
  </div>
</section>

<!-- F. FAQ -->
<section class="section" style="background:var(--paper-raised);">
  <div class="container">
    <div class="section-head">
      <span class="pill"><span class="dot"></span> FAQs</span>
      <h2>Hosting questions</h2>
    </div>
    <div class="faq-list">
      <div class="faq-item">
        <button type="button" class="faq-item__question" aria-expanded="false">
          What hosting plans do you offer?
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M6 9l6 6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </button>
        <div class="faq-item__answer"><p>We provide Linux and Windows hosting plans, from an entry-level Starter tier up to a higher-capacity Professional tier. Contact us for the current allowances and pricing of each plan.</p></div>
      </div>
      <div class="faq-item">
        <button type="button" class="faq-item__question" aria-expanded="false">
          Can I move my existing website to your hosting?
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M6 9l6 6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </button>
        <div class="faq-item__answer"><p>Yes, we can assist with migrating an existing website and its database to our hosting environment. Tell us about your current setup when you enquire.</p></div>
      </div>
      <div class="faq-item">
        <button type="button" class="faq-item__question" aria-expanded="false">
          Do you offer hosting bundled with a new website?
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M6 9l6 6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </button>
        <div class="faq-item__answer"><p>Yes — hosting is often included as part of our website development packages (Silver, Business and Platinum). Ask us for details when discussing your project.</p></div>
      </div>
      <div class="faq-item">
        <button type="button" class="faq-item__question" aria-expanded="false">
          What if I outgrow my current hosting plan?
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M6 9l6 6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </button>
        <div class="faq-item__answer"><p>You can upgrade to a higher plan as your traffic, storage or email needs grow — we'll advise on the right time to move up.</p></div>
      </div>
      <div class="faq-item">
        <button type="button" class="faq-item__question" aria-expanded="false">
          How do I order a hosting plan?
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M6 9l6 6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </button>
        <div class="faq-item__answer"><p>Choose a plan above and complete the hosting enquiry form. We'll confirm availability, the current price and the setup steps with you. Hosting is activated after that confirmation — submitting the form does not provision an account or take a payment.</p></div>
      </div>
    </div>
  </div>
</section>

<!-- G. FINAL CTA -->
<section class="section">
  <div class="container">
    <div class="cta-band">
      <div>
        <h2>Choose your hosting plan</h2>
        <p>Compare the plans, ask a question, or request a consultation — we'll help you pick the right fit.</p>
      </div>
      <div class="cta-band__actions">
        <a href="#plans" class="btn btn--primary">Choose Your Hosting Plan</a>
        <a href="<?= h(url('/contact.php?service=Hosting')) ?>" class="btn btn--ghost-dark">Contact Our Team</a>
        <a href="<?= h(url('/contact.php?service=Hosting')) ?>" class="btn btn--ghost-dark">Request a Hosting Consultation</a>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
