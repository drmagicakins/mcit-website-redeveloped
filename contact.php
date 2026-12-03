<?php
require_once __DIR__ . '/includes/csrf.php';

$page_title       = 'Contact Us — Start Your Project | Mart Code I.T Limited';
$meta_description = 'Get in touch with Mart Code I.T Limited to discuss your website, software or hosting project. Reach us by form, email or WhatsApp.';
$canonical_path   = '/contact.php';
$header_breadcrumbs = [
    ['label' => 'Contact'],
];
require __DIR__ . '/includes/header.php';

$prefillService = $_GET['service'] ?? '';
$prefillPackage = $_GET['package'] ?? '';
// Product links on the homepage (/contact.php?product=StockPulse) express
// interest in a specific product rather than a service category.
$prefillProduct = isset($_GET['product']) && is_string($_GET['product']) ? trim($_GET['product']) : '';
$serviceOptions = ['Website Development', 'Custom Software', 'Web Application', 'Mobile Application', 'Hosting', 'Domain', 'Digital Marketing', 'Other'];

$prefillIntro = '';
if ($prefillProduct !== '') {
    $prefillIntro = "I'm interested in {$prefillProduct}. ";
} elseif ($prefillPackage !== '') {
    $prefillIntro = "I'm interested in the {$prefillPackage} package. ";
}

// A prefilled intro counts as real content, so the required message field
// must not be rejected by the browser as empty on first submit.
$messageHasLength = function_exists('mb_strlen') ? mb_strlen(trim($prefillIntro)) >= 10 : strlen(trim($prefillIntro)) >= 10;
?>

<section class="service-hero">
  <div class="container">
    <span class="pill"><span class="dot"></span> Contact us</span>
    <h1>Tell us about your project.</h1>
    <p class="lede">Fill in the form below and we'll respond with next steps, or reach us directly through WhatsApp or email.</p>
  </div>
</section>

<section class="section">
  <div class="container contact-layout">
    <div>
      <form id="contact-form" method="post" action="<?= h(url('/api/contact.php')) ?>" novalidate>
        <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
        <div class="honeypot-field" aria-hidden="true">
          <label for="website_url">Leave this field empty</label>
          <input type="text" id="website_url" name="website_url" tabindex="-1" autocomplete="off">
        </div>

        <div class="form-row form-row--2">
          <div class="form-field">
            <label for="name">Full Name <span class="required">*</span></label>
            <input type="text" id="name" name="name" required autocomplete="name">
          </div>
          <div class="form-field">
            <label for="email">Email Address <span class="required">*</span></label>
            <input type="email" id="email" name="email" required autocomplete="email">
          </div>
        </div>

        <div class="form-row form-row--2">
          <div class="form-field">
            <label for="phone">Phone Number <span class="required">*</span></label>
            <input type="tel" id="phone" name="phone" required autocomplete="tel">
          </div>
          <div class="form-field">
            <label for="company">Company / Organisation</label>
            <input type="text" id="company" name="company" autocomplete="organization">
          </div>
        </div>

        <div class="form-row form-row--2">
          <div class="form-field">
            <label for="service">Service <span class="required">*</span></label>
            <select id="service" name="service" required>
              <option value="">Select a service</option>
              <?php foreach ($serviceOptions as $opt): ?>
                <option value="<?= h($opt) ?>" <?= $prefillService === $opt ? 'selected' : '' ?>><?= h($opt) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-field">
            <label for="budget">Budget Range</label>
            <select id="budget" name="budget">
              <option value="">Select a range (optional)</option>
              <option value="Under ₦100,000">Under ₦100,000</option>
              <option value="₦100,000 – ₦300,000">₦100,000 – ₦300,000</option>
              <option value="₦300,000 – ₦1,000,000">₦300,000 – ₦1,000,000</option>
              <option value="Above ₦1,000,000">Above ₦1,000,000</option>
              <option value="Not sure yet">Not sure yet</option>
            </select>
          </div>
        </div>

        <div class="form-field">
          <label for="timeline">Project Timeline</label>
          <select id="timeline" name="timeline">
            <option value="">Select a timeline (optional)</option>
            <option value="As soon as possible">As soon as possible</option>
            <option value="Within 1 month">Within 1 month</option>
            <option value="1–3 months">1–3 months</option>
            <option value="Just exploring options">Just exploring options</option>
          </select>
        </div>

        <div class="form-field">
          <label for="message">Message <span class="required">*</span></label>
          <textarea id="message" name="message" required placeholder="<?= h($prefillIntro) ?>Tell us about your project..."><?= h($prefillIntro) ?></textarea>
          <?php if (!$messageHasLength): ?>
            <p style="font-size:var(--step--1);color:var(--paper-ink-muted);margin-top:0.35rem;">Tell us a little more — at least a sentence about what you need.</p>
          <?php endif; ?>
          <script>
            (function () {
              var ta = document.getElementById('message');
              if (!ta) return;
              function check() {
                var ok = ta.value.trim().length >= 10;
                ta.setAttribute('aria-invalid', ok ? 'false' : 'true');
              }
              ta.addEventListener('input', check);
              check();
            })();
          </script>
        </div>

        <button type="submit" class="btn btn--primary" style="width:100%;padding-block:1rem;">Send Project Request</button>
        <p id="form-status" class="form-status"></p>
      </form>
    </div>

    <div>
      <div class="contact-info-card">
        <h3>Other ways to reach us</h3>
        <ul>
          <li>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M4 4h16v16H4z" stroke="currentColor" stroke-width="1.6"/><path d="M4 6l8 7 8-7" stroke="currentColor" stroke-width="1.6"/></svg>
            <span>Email<br><a href="mailto:<?= h(CONTACT_EMAIL_PRIMARY) ?>"><?= h(CONTACT_EMAIL_PRIMARY) ?></a></span>
          </li>
          <li>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M17.5 14.4c-.3-.2-1.8-.9-2.1-1-.3-.1-.5-.2-.7.2-.2.3-.8 1-.9 1.2-.2.2-.3.2-.6.1-.3-.2-1.2-.5-2.4-1.5-.9-.8-1.5-1.8-1.6-2.1-.2-.3 0-.5.1-.6.1-.1.3-.3.4-.5.1-.1.2-.3.3-.5.1-.2 0-.4 0-.5C10 9 9.4 7.5 9.1 7c-.2-.5-.4-.4-.6-.4h-.5c-.2 0-.5.1-.7.3-.3.3-1 1-1 2.4s1 2.8 1.2 3c.1.2 2 3.1 4.9 4.3.7.3 1.2.5 1.6.6.7.2 1.3.2 1.8.1.5-.1 1.8-.7 2-1.4.3-.7.3-1.3.2-1.4-.1-.1-.3-.2-.6-.3z" fill="currentColor"/><path d="M12 2C6.5 2 2 6.5 2 12c0 1.8.5 3.5 1.3 5L2 22l5.2-1.4c1.4.8 3.1 1.2 4.8 1.2 5.5 0 10-4.5 10-10S17.5 2 12 2z" stroke="currentColor" stroke-width="0.2"/></svg>
            <span>WhatsApp<br><a href="#" data-whatsapp="general"><?= h(WHATSAPP_DISPLAY_NUMBER) ?></a></span>
          </li>
          <li>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M12 21s-7-6-7-11a7 7 0 0114 0c0 5-7 11-7 11z" stroke="currentColor" stroke-width="1.6"/><circle cx="12" cy="10" r="2.5" stroke="currentColor" stroke-width="1.6"/></svg>
            <span>Location<br>Lagos, Nigeria</span>
          </li>
        </ul>
      </div>
    </div>
  </div>
</section>

<script src="<?= h(asset_url('js/contact-form.js')) ?>" defer></script>

<?php require __DIR__ . '/includes/footer.php'; ?>
