<?php
$page_title       = 'Portfolio — Our Work | Mart Code I.T Limited';
$meta_description = 'Selected projects delivered by Mart Code I.T Limited for Nigerian schools, businesses and organisations, including Lara Day School, Brightest Hope Group and more.';
$canonical_path   = '/portfolio.php';
require __DIR__ . '/includes/header.php';
?>

<nav class="breadcrumbs" aria-label="Breadcrumb">
  <div class="container"><ol><li><a href="<?= h(url('/')) ?>">Home</a></li><li aria-current="page">Portfolio</li></ol></div>
</nav>

<section class="service-hero">
  <div class="container">
    <span class="pill"><span class="dot"></span> Our work</span>
    <h1>Projects built for real Nigerian institutions.</h1>
    <p class="lede">A selection of work across education, organisations and community groups. Some project details below are marked as placeholders where specifics haven't yet been documented for publication.</p>
  </div>
</section>

<section class="section section--tight">
  <div class="container">
    <div class="benefit-grid" role="group" aria-label="Filter portfolio by industry" style="display:flex;flex-wrap:wrap;gap:0.6rem;margin-bottom:0;">
      <button type="button" class="btn btn--outline" data-filter="all" aria-pressed="true">All</button>
      <button type="button" class="btn btn--outline" data-filter="Education" aria-pressed="false">Education</button>
      <button type="button" class="btn btn--outline" data-filter="Organisation" aria-pressed="false">Organisation</button>
      <button type="button" class="btn btn--outline" data-filter="Community" aria-pressed="false">Community</button>
      <button type="button" class="btn btn--outline" data-filter="Healthcare" aria-pressed="false">Healthcare</button>
      <button type="button" class="btn btn--outline" data-filter="Faith-based" aria-pressed="false">Faith-based</button>
    </div>
  </div>
</section>

<section class="section" style="padding-top:0;">
  <div class="container">
    <div class="portfolio-grid">

      <article class="portfolio-card" data-industry="Education">
        <div class="portfolio-card__thumb"><span>Lara Day School</span></div>
        <div class="portfolio-card__body">
          <p class="portfolio-card__industry">Education</p>
          <h3>Lara Day School</h3>
          <p><strong>Challenge:</strong> The school needed a modern, professional website to support admissions and communication with parents.</p>
          <p><strong>Solution:</strong> A custom-built, mobile-friendly website with content management, admissions information and a contact system.</p>
          <p><strong>Technology:</strong> HTML5, CSS3, JavaScript, PHP</p>
          <p><strong>Outcome:</strong> <em>[Placeholder — specific results to be added once documented with the client.]</em></p>
        </div>
      </article>

      <article class="portfolio-card" data-industry="Organisation">
        <div class="portfolio-card__thumb"><span>Brightest Hope Group</span></div>
        <div class="portfolio-card__body">
          <p class="portfolio-card__industry">Organisation</p>
          <h3>Brightest Hope Group</h3>
          <p><strong>Challenge:</strong> <em>[Placeholder — specific project brief to be added.]</em></p>
          <p><strong>Solution:</strong> A corporate web presence built to represent the organisation online.</p>
          <p><strong>Technology:</strong> HTML5, CSS3, JavaScript, PHP</p>
          <p><strong>Outcome:</strong> <em>[Placeholder — specific results to be added once documented with the client.]</em></p>
        </div>
      </article>

      <article class="portfolio-card" data-industry="Organisation">
        <div class="portfolio-card__thumb"><span>Nnek Group</span></div>
        <div class="portfolio-card__body">
          <p class="portfolio-card__industry">Organisation</p>
          <h3>Nnek Group</h3>
          <p><strong>Challenge:</strong> <em>[Placeholder — specific project brief to be added.]</em></p>
          <p><strong>Solution:</strong> A web presence built for the organisation's operations.</p>
          <p><strong>Technology:</strong> HTML5, CSS3, JavaScript, PHP</p>
          <p><strong>Outcome:</strong> <em>[Placeholder — specific results to be added once documented with the client.]</em></p>
        </div>
      </article>

      <article class="portfolio-card" data-industry="Healthcare">
        <div class="portfolio-card__thumb"><span>The Greenhouse Health</span></div>
        <div class="portfolio-card__body">
          <p class="portfolio-card__industry">Healthcare</p>
          <h3>The Greenhouse Health</h3>
          <p><strong>Challenge:</strong> <em>[Placeholder — specific project brief to be added.]</em></p>
          <p><strong>Solution:</strong> A website built to represent the healthcare provider online.</p>
          <p><strong>Technology:</strong> HTML5, CSS3, JavaScript, PHP</p>
          <p><strong>Outcome:</strong> <em>[Placeholder — specific results to be added once documented with the client.]</em></p>
        </div>
      </article>

      <article class="portfolio-card" data-industry="Community">
        <div class="portfolio-card__thumb"><span>Pro-Esan Indigene Association</span></div>
        <div class="portfolio-card__body">
          <p class="portfolio-card__industry">Community</p>
          <h3>Progressive Esan Indigene Association</h3>
          <p><strong>Challenge:</strong> The association needed a website to support membership information and community outreach.</p>
          <p><strong>Solution:</strong> A community-focused website presenting the association's activities and membership details.</p>
          <p><strong>Technology:</strong> HTML5, CSS3, JavaScript, PHP</p>
          <p><strong>Outcome:</strong> <em>[Placeholder — specific results to be added once documented with the client.]</em></p>
        </div>
      </article>

      <article class="portfolio-card" data-industry="Faith-based">
        <div class="portfolio-card__thumb"><span>RCCG Demo Portal</span></div>
        <div class="portfolio-card__body">
          <p class="portfolio-card__industry">Faith-based</p>
          <h3>RCCG Demo Portal</h3>
          <p><strong>Challenge:</strong> <em>[Placeholder — specific project brief to be added.]</em></p>
          <p><strong>Solution:</strong> A demonstration portal built for a faith-based organisation.</p>
          <p><strong>Technology:</strong> HTML5, CSS3, JavaScript, PHP</p>
          <p><strong>Outcome:</strong> <em>[Placeholder — specific results to be added once documented with the client.]</em></p>
        </div>
      </article>

    </div>
  </div>
</section>

<section class="section section--dark">
  <div class="container">
    <div class="cta-band">
      <div>
        <h2>Want a project like this for your organisation?</h2>
        <p>Tell us about what you're trying to build and we'll get back to you with next steps.</p>
      </div>
      <div class="cta-band__actions">
        <a href="<?= h(url('/contact.php')) ?>" class="btn btn--primary">Start Your Project</a>
        <a href="#" data-whatsapp="general" class="btn btn--ghost-dark">Chat on WhatsApp</a>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
