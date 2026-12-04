<?php
/**
 * Shared site footer — closes <main> opened by the header shell and emits
 * the shared JavaScript. Loaded after the page body on every page.
 *
 * All links go through url() so they resolve identically from the homepage
 * and from /services/, /solutions/ or /blog/.
 */
if (!function_exists('url')) {
    require_once __DIR__ . '/functions.php';
}
?>
</main>

<footer class="site-footer">
  <div class="container">
    <div class="footer-grid">
      <div class="footer-brand">
        <a href="<?= h(url('/')) ?>" class="brand" style="margin-bottom:1rem;">
          <!-- <span class="brand__mark" aria-hidden="true">M</span> -->
          <span><img src="<?= h(asset_url('images/martcodeit-logo.png')) ?>" alt="<?= h(SITE_NAME) ?>"></span>
        </a>
        <p><?= h(SITE_LEGAL_NAME) ?> (RC: <?= h(SITE_RC_NUMBER) ?>) builds SaaS platforms, custom software and digital experiences for businesses, churches, creators and organisations.</p>
      </div>

      <div class="footer-col">
        <h4>Services</h4>
        <ul>
          <li><a href="<?= h(url('/services/website-development.php')) ?>">Website Development</a></li>
          <li><a href="<?= h(url('/services/software-development.php')) ?>">Custom Software</a></li>
          <li><a href="<?= h(url('/services/web-application-development.php')) ?>">Web Applications</a></li>
          <li><a href="<?= h(url('/services/mobile-application-development.php')) ?>">Mobile Applications</a></li>
          <li><a href="<?= h(url('/services/web-hosting.php')) ?>">Web Hosting</a></li>
          <li><a href="<?= h(url('/hosting-plans.php')) ?>">Hosting Plans</a></li>
          <li><a href="<?= h(url('/services/domain-registration.php')) ?>">Domain Registration</a></li>
        </ul>
      </div>

      <div class="footer-col">
        <h4>Products</h4>
        <ul>
          <li><a href="https://www.churchflow.com.ng" target="_blank" rel="noopener">ChurchFlow</a></li>
          <li><a href="<?= h(url('/index.php#platforms')) ?>">StockPulse</a></li>
          <li><a href="<?= h(url('/index.php#platforms')) ?>">Growza</a></li>
          <li><a href="<?= h(url('/index.php#platforms')) ?>">Marttoon</a></li>
        </ul>
      </div>

      <div class="footer-col">
        <h4>Company</h4>
        <ul>
          <li><a href="<?= h(url('/about.php')) ?>">About MCIT</a></li>
          <li><a href="<?= h(url('/portfolio.php')) ?>">Portfolio</a></li>
          <li><a href="<?= h(url('/pricing.php')) ?>">Pricing</a></li>
          <li><a href="<?= h(url('/blog.php')) ?>">Blog</a></li>
          <li><a href="<?= h(url('/contact.php')) ?>">Contact</a></li>
        </ul>
      </div>

      <div class="footer-col">
        <h4>Contact</h4>
        <ul>
          <li><a href="mailto:<?= h(CONTACT_EMAIL_PRIMARY) ?>"><?= h(CONTACT_EMAIL_PRIMARY) ?></a></li>
          <li><a href="tel:+<?= h(WHATSAPP_NUMBER) ?>">+<?= h(WHATSAPP_NUMBER) ?></a></li>
          <li><a href="#" data-whatsapp="general">Chat on WhatsApp</a></li>
          <li>Lagos, Nigeria</li>
        </ul>
      </div>
    </div>

    <div class="footer-legal">
      <p>&copy; <?= h(date('Y')) ?> <?= h(SITE_LEGAL_NAME) ?>. RC: <?= h(SITE_RC_NUMBER) ?>. All rights reserved.</p>
      <ul>
        <li><a href="<?= h(url('/privacy-policy.php')) ?>">Privacy Policy</a></li>
        <li><a href="<?= h(url('/terms-of-service.php')) ?>">Terms of Service</a></li>
        <li><a href="<?= h(url('/cookie-policy.php')) ?>">Cookie Policy</a></li>
      </ul>
    </div>
  </div>
</footer>

<a href="#" data-whatsapp="general" class="whatsapp-float" aria-label="Chat with Mart Code IT on WhatsApp">
  <svg width="26" height="26" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M17.5 14.4c-.3-.2-1.8-.9-2.1-1-.3-.1-.5-.2-.7.2-.2.3-.8 1-.9 1.2-.2.2-.3.2-.6.1-.3-.2-1.2-.5-2.4-1.5-.9-.8-1.5-1.8-1.6-2.1-.2-.3 0-.5.1-.6.1-.1.3-.3.4-.5.1-.1.2-.3.3-.5.1-.2 0-.4 0-.5C10 9 9.4 7.5 9.1 7c-.2-.5-.4-.4-.6-.4h-.5c-.2 0-.5.1-.7.3-.3.3-1 1-1 2.4s1 2.8 1.2 3c.1.2 2 3.1 4.9 4.3.7.3 1.2.5 1.6.6.7.2 1.3.2 1.8.1.5-.1 1.8-.7 2-1.4.3-.7.3-1.3.2-1.4-.1-.1-.3-.2-.6-.3z" fill="currentColor"/><path d="M12 2C6.5 2 2 6.5 2 12c0 1.8.5 3.5 1.3 5L2 22l5.2-1.4c1.4.8 3.1 1.2 4.8 1.2 5.5 0 10-4.5 10-10S17.5 2 12 2zm0 18.2c-1.6 0-3.1-.4-4.5-1.2l-.3-.2-3.1.8.8-3-.2-.3C4 14.9 3.6 13.5 3.6 12c0-4.6 3.8-8.4 8.4-8.4s8.4 3.8 8.4 8.4-3.8 8.2-8.4 8.2z" fill="currentColor"/></svg>
</a>
<button type="button" class="back-to-top" aria-label="Back to top">
  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 19V5M5 12l7-7 7 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
</button>

<script src="<?= h(versioned_asset('js/main.js')) ?>" defer></script>
</body>
</html>
<?php
// The document is complete: re-arm the header guard so a page that runs
// later in the same PHP process (local harness, or any future loop that
// renders more than one page) still gets its own correctly scoped header.
$header_shell_loaded = false;
?>
