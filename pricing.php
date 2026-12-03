<?php
$page_title       = 'Pricing — Website, Hosting & Software Packages | Mart Code I.T Limited';
$meta_description = 'Website development, hosting and add-on pricing from Mart Code I.T Limited (RC 1333471). Transparent packages for Nigerian businesses, schools and organisations.';
$canonical_path   = '/pricing.php';
require __DIR__ . '/includes/header.php';
?>

<nav class="breadcrumbs" aria-label="Breadcrumb">
  <div class="container"><ol><li><a href="<?= h(url('/')) ?>">Home</a></li><li aria-current="page">Pricing</li></ol></div>
</nav>

<section class="service-hero">
  <div class="container">
    <span class="pill"><span class="dot"></span> Pricing</span>
    <h1>Clear packages, no hidden surprises.</h1>
    <p class="lede">Website packages below cover the most common project sizes. Custom software, web applications and business solutions are scoped and quoted individually, since every one is different.</p>
  </div>
</section>

<!-- WEBSITE PACKAGES -->
<section class="section">
  <div class="container">
    <div class="section-head">
      <span class="pill"><span class="dot"></span> Website development</span>
      <h2>One-time website packages</h2>
      <p>Prices are one-time development costs. Hosting is included with Silver, Business and Platinum packages.</p>
    </div>
    <div class="pricing-grid">
      <div class="price-card">
        <p class="price-card__name">Bronze</p>
        <p class="price-card__price">₦85,000 <small>one-time</small></p>
        <ul>
          <li><svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M20 6L9 17l-5-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>Up to 6 web pages</li>
          <li><svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M20 6L9 17l-5-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>10 graphics included</li>
          <li><svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M20 6L9 17l-5-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>Content management enabled</li>
          <li><svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M20 6L9 17l-5-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>1 domain, 1 MySQL database</li>
        </ul>
        <a href="<?= h(url('/contact.php?service=Website+Development&package=Bronze')) ?>" class="btn btn--outline">Choose Bronze</a>
      </div>
      <div class="price-card price-card--featured">
        <p class="price-card__name">Silver</p>
        <p class="price-card__price">₦135,000 <small>one-time</small></p>
        <ul>
          <li><svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M20 6L9 17l-5-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>15–35 web pages</li>
          <li><svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M20 6L9 17l-5-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>20–50 graphics included</li>
          <li><svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M20 6L9 17l-5-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>5 MySQL databases</li>
          <li><svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M20 6L9 17l-5-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>Corporate hosting plan included</li>
        </ul>
        <a href="<?= h(url('/contact.php?service=Website+Development&package=Silver')) ?>" class="btn btn--primary">Choose Silver</a>
      </div>
      <div class="price-card">
        <p class="price-card__name">Business</p>
        <p class="price-card__price">₦285,000 <small>one-time</small></p>
        <ul>
          <li><svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M20 6L9 17l-5-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>35–95 web pages</li>
          <li><svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M20 6L9 17l-5-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>50–110 graphics included</li>
          <li><svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M20 6L9 17l-5-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>20 MySQL databases</li>
          <li><svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M20 6L9 17l-5-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>Corporate hosting plan included</li>
        </ul>
        <a href="<?= h(url('/contact.php?service=Website+Development&package=Business')) ?>" class="btn btn--outline">Choose Business</a>
      </div>
      <div class="price-card">
        <p class="price-card__name">Platinum</p>
        <p class="price-card__price">₦350,000 <small>one-time</small></p>
        <ul>
          <li><svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M20 6L9 17l-5-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>Unlimited pages &amp; graphics</li>
          <li><svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M20 6L9 17l-5-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>Logo design included</li>
          <li><svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M20 6L9 17l-5-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>Unlimited MySQL databases</li>
          <li><svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M20 6L9 17l-5-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>Premium hosting plan included</li>
        </ul>
        <a href="<?= h(url('/contact.php?service=Website+Development&package=Platinum')) ?>" class="btn btn--outline">Choose Platinum</a>
      </div>
    </div>
  </div>
</section>

<!-- HOSTING & ADD-ONS -->
<section class="section section--dark">
  <div class="container">
    <div class="section-head">
      <span class="pill"><span class="dot"></span> Hosting &amp; add-ons</span>
      <h2>Infrastructure and supporting services</h2>
    </div>
    <div class="card-grid">
      <article class="card">
        <h3>Web Hosting</h3>
        <p>Linux and Windows hosting plans, from an entry-level Starter tier up to a higher-capacity Professional tier.</p>
        <p style="color:var(--dark-ink);font-family:var(--font-display);font-weight:700;font-size:var(--step-1);">From $9/mo</p>
        <a href="<?= h(url('/hosting-plans.php')) ?>" class="card__link">View hosting plans →</a>
      </article>
      <article class="card">
        <h3>SSL Certificates</h3>
        <p>Secure your site with an SSL certificate, priced by certificate type and validation level.</p>
        <p style="color:var(--dark-ink);font-family:var(--font-display);font-weight:700;font-size:var(--step-1);">₦8,500 – ₦50,000/yr</p>
        <a href="<?= h(url('/contact.php?service=Hosting')) ?>" class="card__link">Ask about SSL →</a>
      </article>
      <article class="card">
        <h3>Business Email</h3>
        <p>Branded email addresses on your own domain, priced by mailbox count and storage.</p>
        <p style="color:var(--dark-ink);font-family:var(--font-display);font-weight:700;font-size:var(--step-1);">₦54,800 – ₦290,000/yr</p>
        <a href="<?= h(url('/contact.php?service=Hosting')) ?>" class="card__link">Ask about email →</a>
      </article>
      <article class="card">
        <h3>Domain Registration</h3>
        <p>Nigerian (.com.ng, .org.ng, .edu.ng) and international domain names.</p>
        <p style="color:var(--dark-ink);font-family:var(--font-display);font-weight:700;font-size:var(--step-1);">Request a quote</p>
        <a href="<?= h(url('/services/domain-registration.php')) ?>" class="card__link">View domain details →</a>
      </article>
    </div>
  </div>
</section>

<!-- CUSTOM PROJECTS -->
<section class="section section--tight">
  <div class="container" style="max-width:800px;">
    <h2>Custom software, web applications &amp; business solutions</h2>
    <p class="lede">Custom software, web applications, mobile apps and configurable business solutions (school management, payroll, inventory, CRM and similar systems) are scoped and quoted individually based on your specific requirements — there's no fixed price list for these, since no two projects are the same.</p>
    <a href="<?= h(url('/contact.php?service=Custom+Software')) ?>" class="btn btn--primary">Request a Custom Quote</a>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="cta-band">
      <div>
        <h2>Need something different?</h2>
        <p>Request a Custom Quote and we'll get back to you with next steps.</p>
      </div>
      <div class="cta-band__actions">
        <a href="<?= h(url('/contact.php')) ?>" class="btn btn--primary">Request a Custom Quote</a>
        <a href="#" data-whatsapp="pricing" class="btn btn--ghost-dark">Chat on WhatsApp</a>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
