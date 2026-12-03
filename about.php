<?php
$page_title       = 'About Mart Code I.T Limited — RC 1333471 | Lagos, Nigeria';
$meta_description = 'Mart Code I.T Limited (RC 1333471) is a Lagos-based technology company delivering websites, software and digital solutions for Nigerian businesses, schools and organisations.';
$canonical_path   = '/about.php';
require __DIR__ . '/includes/header.php';
?>

<nav class="breadcrumbs" aria-label="Breadcrumb">
  <div class="container"><ol><li><a href="<?= h(url('/')) ?>">Home</a></li><li aria-current="page">About</li></ol></div>
</nav>

<section class="service-hero">
  <div class="container">
    <span class="pill"><span class="dot"></span> About Mart Code IT</span>
    <h1>Technology built around how your business actually runs.</h1>
    <p class="lede">Mart Code International Technologies Limited (RC: 1333471) is a Lagos-based technology company delivering websites, software and digital infrastructure for Nigerian businesses, schools, churches and organisations.</p>
  </div>
</section>

<section class="section section--tight">
  <div class="container about-grid">
    <div>
      <h2>What we do</h2>
      <p>We design and build websites, custom software, web and mobile applications, and provide hosting and domain services — primarily for Nigerian businesses, educational institutions and organisations that need technology built around how they actually operate, not a generic template.</p>
      <p>Our work spans corporate websites, school administration systems, business automation, and the underlying hosting infrastructure that keeps all of it running reliably.</p>
      <h2>Who we serve</h2>
      <p>We work with small and growing businesses, schools, churches, community associations and organisations across Nigeria — clients who need a credible digital presence or a system that fits their specific way of working.</p>
    </div>
    <dl class="about-grid__facts">
      <div><dt>Registered</dt><dd>CAC RC 1333471</dd></div>
      <div><dt>Based in</dt><dd>Lagos, Nigeria</dd></div>
      <div><dt>Serves</dt><dd>Businesses, schools &amp; churches</dd></div>
      <div><dt>Approach</dt><dd>Built around your workflow</dd></div>
    </dl>
  </div>
</section>

<section class="section section--dark">
  <div class="container">
    <div class="section-head">
      <span class="pill"><span class="dot"></span> Why clients choose us</span>
      <h2>An approach built on understanding your business first.</h2>
    </div>
    <div class="benefit-grid">
      <div class="benefit">
        <h4><svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M20 6L9 17l-5-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>Requirements-first</h4>
        <p>We take time to understand your business before proposing a solution.</p>
      </div>
      <div class="benefit">
        <h4><svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M20 6L9 17l-5-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>Commitment to quality</h4>
        <p>We build with current, maintainable standards rather than shortcuts.</p>
      </div>
      <div class="benefit">
        <h4><svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M20 6L9 17l-5-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>Long-term support</h4>
        <p>We remain available after launch rather than disappearing once a project ships.</p>
      </div>
      <div class="benefit">
        <h4><svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M20 6L9 17l-5-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>Nigerian context</h4>
        <p>Solutions designed with local connectivity, payment norms and business practices in mind.</p>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="cta-band">
      <div>
        <h2>Ready to work with us?</h2>
        <p>Tell us about your project and we'll respond with next steps.</p>
      </div>
      <div class="cta-band__actions">
        <a href="<?= h(url('/contact.php')) ?>" class="btn btn--primary">Start a Project</a>
        <a href="#" data-whatsapp="general" class="btn btn--ghost-dark">Chat on WhatsApp</a>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
