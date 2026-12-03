<?php
$page_title       = 'Cookie Policy | Mart Code I.T Limited';
$meta_description = 'Cookie Policy for Mart Code I.T Limited (RC 1333471).';
$canonical_path   = '/cookie-policy.php';
require __DIR__ . '/includes/header.php';
?>

<nav class="breadcrumbs" aria-label="Breadcrumb">
  <div class="container"><ol><li><a href="<?= h(url('/')) ?>">Home</a></li><li aria-current="page">Cookie Policy</li></ol></div>
</nav>

<section class="section section--tight">
  <div class="container" style="max-width:760px;">
    <h1>Cookie Policy</h1>
    <p class="lede">Last updated: <em>[Placeholder — insert publish date before going live]</em></p>

    <h2>1. What cookies this site uses</h2>
    <p>This website uses a session cookie to support the contact form (maintaining your session for security verification while you fill in the form). This is a functional cookie required for the form to work, not a tracking or advertising cookie.</p>

    <h2>2. Analytics cookies</h2>
    <p><em>[Placeholder — if analytics (e.g. Google Analytics) is added, list the specific cookies used here before publishing.]</em></p>

    <h2>3. Managing cookies</h2>
    <p>Most browsers let you control or disable cookies through their settings. Disabling the session cookie used by this site may prevent the contact form from working correctly.</p>

    <h2>4. Contact</h2>
    <p>Questions about this policy can be sent to <a href="mailto:<?= h(CONTACT_EMAIL_PRIMARY) ?>"><?= h(CONTACT_EMAIL_PRIMARY) ?></a>.</p>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
