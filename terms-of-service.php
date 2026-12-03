<?php
$page_title       = 'Terms of Service | Mart Code I.T Limited';
$meta_description = 'Terms of Service for Mart Code I.T Limited (RC 1333471).';
$canonical_path   = '/terms-of-service.php';
require __DIR__ . '/includes/header.php';
?>

<nav class="breadcrumbs" aria-label="Breadcrumb">
  <div class="container"><ol><li><a href="<?= h(url('/')) ?>">Home</a></li><li aria-current="page">Terms of Service</li></ol></div>
</nav>

<section class="section section--tight">
  <div class="container" style="max-width:760px;">
    <h1>Terms of Service</h1>
    <p class="lede">Last updated: <em>[Placeholder — insert publish date before going live]</em></p>

    <h2>1. Overview</h2>
    <p>These terms govern your use of this website, operated by Mart Code International Technologies Limited (RC: 1333471). By using this website, you agree to these terms.</p>

    <h2>2. Services</h2>
    <p>Specific project terms — scope, pricing, timelines and deliverables — are agreed separately with each client in writing before work begins. The general service descriptions on this website are for informational purposes and do not constitute a binding quote.</p>

    <h2>3. Intellectual property</h2>
    <p><em>[Placeholder — confirm ownership terms for delivered code, designs and content upon full payment, before publishing.]</em></p>

    <h2>4. Payment terms</h2>
    <p><em>[Placeholder — insert standard payment terms, e.g. deposit requirements and payment schedule, before publishing.]</em></p>

    <h2>5. Limitation of liability</h2>
    <p><em>[Placeholder — to be reviewed with a qualified professional before publishing.]</em></p>

    <h2>6. Changes to these terms</h2>
    <p>We may update these terms from time to time. Continued use of this website after changes constitutes acceptance of the updated terms.</p>

    <h2>7. Contact</h2>
    <p>Questions about these terms can be sent to <a href="mailto:<?= h(CONTACT_EMAIL_PRIMARY) ?>"><?= h(CONTACT_EMAIL_PRIMARY) ?></a>.</p>

    <p style="margin-top:2rem;color:var(--paper-ink-muted);font-size:var(--step--1);"><em>This document is a starting template and should be reviewed by a qualified professional before publication.</em></p>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
