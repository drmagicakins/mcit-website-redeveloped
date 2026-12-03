<?php
$page_title       = 'Our Services — Websites, Software, Hosting & Digital Solutions | Mart Code I.T Limited';
$meta_description = 'Explore Mart Code I.T Limited\'s full range of services: website development, custom software, web and mobile applications, hosting, domains, digital marketing and creative media.';
$canonical_path   = 'services.php';
$header_breadcrumbs = [
    ['label' => 'Services'],
];
require __DIR__ . '/includes/header.php';
?>

<section class="service-hero">
  <div class="container">
    <span class="pill"><span class="dot"></span> Our services</span>
    <h1>Technology services built around your business.</h1>
    <p class="lede">From your first website to the software that runs your daily operations — explore what we offer, or get in touch to discuss something more specific.</p>
    <div class="service-hero__actions">
      <a href="<?= h(url('/contact.php')) ?>" class="btn btn--primary">Start a Project</a>
      <a href="#" data-whatsapp="general" class="btn btn--whatsapp">Chat on WhatsApp</a>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="card-grid" style="--card-bg:var(--paper-raised);">
      <article class="card" style="background:var(--paper-raised);border-color:rgba(15,21,34,0.08);">
        <div class="card__icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M3 5a2 2 0 012-2h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V5z" stroke="currentColor" stroke-width="1.6"/><path d="M3 9h18" stroke="currentColor" stroke-width="1.6"/></svg></div>
        <h3 style="color:var(--paper-ink);">Website Development</h3>
        <p style="color:var(--paper-ink-muted);">Professional websites designed to establish credibility and generate enquiries.</p>
        <a href="<?= h(url('/services/website-development.php')) ?>" class="card__link" style="color:var(--cyan-deep);">View service →</a>
      </article>
      <article class="card" style="background:var(--paper-raised);border-color:rgba(15,21,34,0.08);">
        <div class="card__icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M8 9l-4 3 4 3M16 9l4 3-4 3M13 6l-2 12" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg></div>
        <h3 style="color:var(--paper-ink);">Custom Software</h3>
        <p style="color:var(--paper-ink-muted);">Business software designed around your specific workflows.</p>
        <a href="<?= h(url('/services/software-development.php')) ?>" class="card__link" style="color:var(--cyan-deep);">View service →</a>
      </article>
      <article class="card" style="background:var(--paper-raised);border-color:rgba(15,21,34,0.08);">
        <div class="card__icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none"><rect x="3" y="4" width="18" height="13" rx="1.5" stroke="currentColor" stroke-width="1.6"/><path d="M8 21h8" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg></div>
        <h3 style="color:var(--paper-ink);">Web Applications</h3>
        <p style="color:var(--paper-ink-muted);">Scalable browser-based applications for modern organisations.</p>
        <a href="<?= h(url('/services/web-application-development.php')) ?>" class="card__link" style="color:var(--cyan-deep);">View service →</a>
      </article>
      <article class="card" style="background:var(--paper-raised);border-color:rgba(15,21,34,0.08);">
        <div class="card__icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none"><rect x="7" y="2" width="10" height="20" rx="1.5" stroke="currentColor" stroke-width="1.6"/><path d="M11 18h2" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg></div>
        <h3 style="color:var(--paper-ink);">Mobile Applications</h3>
        <p style="color:var(--paper-ink-muted);">Custom mobile experiences where a mobile-first approach fits best.</p>
        <a href="<?= h(url('/services/mobile-application-development.php')) ?>" class="card__link" style="color:var(--cyan-deep);">View service →</a>
      </article>
      <article class="card" style="background:var(--paper-raised);border-color:rgba(15,21,34,0.08);">
        <div class="card__icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M12 2a5 5 0 015 5c0 2-1 3-2 4l-1 1v2h-4v-2l-1-1c-1-1-2-2-2-4a5 5 0 015-5z" stroke="currentColor" stroke-width="1.6"/><path d="M4 15h16" stroke="currentColor" stroke-width="1.6"/></svg></div>
        <h3 style="color:var(--paper-ink);">Web Hosting</h3>
        <p style="color:var(--paper-ink-muted);">Reliable Linux and Windows hosting plans for any size of website.</p>
        <a href="<?= h(url('/services/web-hosting.php')) ?>" class="card__link" style="color:var(--cyan-deep);">View service →</a>
      </article>
      <article class="card" style="background:var(--paper-raised);border-color:rgba(15,21,34,0.08);">
        <div class="card__icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.6"/><path d="M3 12h18M12 3a14 14 0 010 18 14 14 0 010-18z" stroke="currentColor" stroke-width="1.6"/></svg></div>
        <h3 style="color:var(--paper-ink);">Domain Registration</h3>
        <p style="color:var(--paper-ink-muted);">Nigerian and international domain names, set up correctly from day one.</p>
        <a href="<?= h(url('/services/domain-registration.php')) ?>" class="card__link" style="color:var(--cyan-deep);">View service →</a>
      </article>
      <article class="card" style="background:var(--paper-raised);border-color:rgba(15,21,34,0.08);">
        <div class="card__icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M4 19l6-6 4 4 6-8" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg></div>
        <h3 style="color:var(--paper-ink);">Digital Marketing</h3>
        <p style="color:var(--paper-ink-muted);">Building visibility so the right customers find your website.</p>
        <a href="<?= h(url('/services/digital-marketing.php')) ?>" class="card__link" style="color:var(--cyan-deep);">View service →</a>
      </article>
      <article class="card" style="background:var(--paper-raised);border-color:rgba(15,21,34,0.08);">
        <div class="card__icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none"><rect x="3" y="5" width="18" height="14" rx="2" stroke="currentColor" stroke-width="1.6"/><circle cx="8" cy="10" r="1.4" fill="currentColor"/><path d="M4 17l4-4 3 3 5-5 4 4" stroke="currentColor" stroke-width="1.6"/></svg></div>
        <h3 style="color:var(--paper-ink);">Social Media Management</h3>
        <p style="color:var(--paper-ink-muted);">Consistent, professional activity across the platforms your customers use.</p>
        <a href="<?= h(url('/services/social-media-management.php')) ?>" class="card__link" style="color:var(--cyan-deep);">View service →</a>
      </article>
      <article class="card" style="background:var(--paper-raised);border-color:rgba(15,21,34,0.08);">
        <div class="card__icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M4 16l4-8 4 5 3-4 5 7" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg></div>
        <h3 style="color:var(--paper-ink);">Media &amp; Creative</h3>
        <p style="color:var(--paper-ink-muted);">Graphics and branding assets that match the quality of your technology.</p>
        <a href="<?= h(url('/services/media-and-creative.php')) ?>" class="card__link" style="color:var(--cyan-deep);">View service →</a>
      </article>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="cta-band">
      <div>
        <h2>Not sure which service fits your project?</h2>
        <p>Tell us what you're trying to achieve and we'll recommend the right approach.</p>
      </div>
      <div class="cta-band__actions">
        <a href="<?= h(url('/contact.php')) ?>" class="btn btn--primary">Start a Project</a>
        <a href="#" data-whatsapp="general" class="btn btn--ghost-dark">Chat on WhatsApp</a>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
