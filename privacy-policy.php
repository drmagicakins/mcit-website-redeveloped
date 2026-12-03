<?php
$page_title       = 'Privacy Policy | Mart Code I.T Limited';
$meta_description = 'Privacy Policy for Mart Code I.T Limited (RC 1333471).';
$canonical_path   = '/privacy-policy.php';
require __DIR__ . '/includes/header.php';
?>

<nav class="breadcrumbs" aria-label="Breadcrumb">
  <div class="container"><ol><li><a href="<?= h(url('/')) ?>">Home</a></li><li aria-current="page">Privacy Policy</li></ol></div>
</nav>

<section class="section section--tight">
  <div class="container" style="max-width:760px;">
    <h1>Privacy Policy</h1>
    <p class="lede">Last updated: <em>[Placeholder — insert publish date before going live]</em></p>

    <h2>1. Information we collect</h2>
    <p>When you submit our contact form, we collect the information you provide: your name, email address, phone number, company name (if given), service of interest, budget range, timeline and message. We do not collect information beyond what you voluntarily submit.</p>

    <h2>2. How we use your information</h2>
    <p>We use the information you submit to respond to your enquiry, discuss your project, and provide the services you request. We do not sell or share your information with third parties for marketing purposes.</p>

    <h2>3. Third-party sharing</h2>
    <p><em>[Placeholder — confirm and list any third-party services used, e.g. analytics, email delivery providers, before publishing.]</em></p>

    <h2>4. Cookies</h2>
    <p>See our <a href="<?= h(url('/cookie-policy.php')) ?>">Cookie Policy</a> for details on how this website uses cookies.</p>

    <h2>5. Data security</h2>
    <p>We take reasonable technical measures to protect information submitted through this website, including input validation and secure form handling. However, no method of transmission over the internet is completely secure.</p>

    <h2>6. Your rights</h2>
    <p>You may request access to, correction of, or deletion of your personal information held by us by contacting us at <a href="mailto:<?= h(CONTACT_EMAIL_PRIMARY) ?>"><?= h(CONTACT_EMAIL_PRIMARY) ?></a>.</p>

    <h2>7. Contact</h2>
    <p>Questions about this policy can be sent to <a href="mailto:<?= h(CONTACT_EMAIL_PRIMARY) ?>"><?= h(CONTACT_EMAIL_PRIMARY) ?></a>.</p>

    <p style="margin-top:2rem;color:var(--paper-ink-muted);font-size:var(--step--1);"><em>This policy is a starting template and should be reviewed by a qualified professional before publication to ensure compliance with the Nigeria Data Protection Act and any other applicable regulations.</em></p>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
