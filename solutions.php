<?php
$page_title       = 'Business Solutions — Configurable Systems | Mart Code I.T Limited';
$meta_description = 'Configurable business systems from Mart Code I.T Limited: school management, business automation, payroll, inventory, CRM and custom enterprise systems.';
$canonical_path   = '/solutions.php';
$header_breadcrumbs = [
    ['label' => 'Solutions'],
];
require __DIR__ . '/includes/header.php';
?>

<section class="service-hero">
  <div class="container">
    <span class="pill"><span class="dot"></span> Business solutions</span>
    <h1>Configurable systems built around how your organisation operates.</h1>
    <p class="lede">These are not off-the-shelf products — each solution is configured and, where needed, custom-built around your organisation's specific requirements.</p>
    <div class="service-hero__actions">
      <a href="<?= h(url('/contact.php?service=Custom+Software')) ?>" class="btn btn--primary">Discuss Your Requirements</a>
      <a href="#" data-whatsapp="general" class="btn btn--whatsapp">Chat on WhatsApp</a>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="solutions-grid">
      <div class="solution-card">
        <h3>School Management</h3>
        <p>Admissions, results processing and school-wide administration in one system.</p>
        <p style="margin-top:1rem;"><a href="<?= h(url('/solutions/school-management.php')) ?>" class="card__link" style="color:var(--cyan-deep);font-weight:600;">Learn more →</a></p>
      </div>
      <div class="solution-card">
        <h3>Business Automation</h3>
        <p>Replace manual, repetitive processes with workflows your team can rely on.</p>
        <p style="margin-top:1rem;"><a href="<?= h(url('/solutions/business-automation.php')) ?>" class="card__link" style="color:var(--cyan-deep);font-weight:600;">Learn more →</a></p>
      </div>
      <div class="solution-card">
        <h3>Payroll &amp; HR</h3>
        <p>Structured, configurable payroll and staff management for growing teams.</p>
        <p style="margin-top:1rem;"><a href="<?= h(url('/solutions/payroll-hr.php')) ?>" class="card__link" style="color:var(--cyan-deep);font-weight:600;">Learn more →</a></p>
      </div>
      <div class="solution-card">
        <h3>Inventory Management</h3>
        <p>Track stock, sales and operations across one or multiple locations.</p>
        <p style="margin-top:1rem;"><a href="<?= h(url('/solutions/inventory-management.php')) ?>" class="card__link" style="color:var(--cyan-deep);font-weight:600;">Learn more →</a></p>
      </div>
      <div class="solution-card">
        <h3>CRM &amp; Internal Portals</h3>
        <p>Track customer relationships and internal operations in one shared system.</p>
        <p style="margin-top:1rem;"><a href="<?= h(url('/solutions/crm-systems.php')) ?>" class="card__link" style="color:var(--cyan-deep);font-weight:600;">Learn more →</a></p>
      </div>
      <div class="solution-card">
        <h3>Custom Business Systems</h3>
        <p>When an off-the-shelf tool doesn't fit, we build the system your business actually needs.</p>
        <p style="margin-top:1rem;"><a href="<?= h(url('/solutions/custom-business-systems.php')) ?>" class="card__link" style="color:var(--cyan-deep);font-weight:600;">Learn more →</a></p>
      </div>
    </div>
  </div>
</section>

<section class="section section--dark">
  <div class="container">
    <div class="cta-band">
      <div>
        <h2>Not sure which solution fits?</h2>
        <p>Tell us how your organisation currently operates and we'll recommend the right approach.</p>
      </div>
      <div class="cta-band__actions">
        <a href="<?= h(url('/contact.php?service=Custom+Software')) ?>" class="btn btn--primary">Start a Project</a>
        <a href="#" data-whatsapp="general" class="btn btn--ghost-dark">Chat on WhatsApp</a>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
