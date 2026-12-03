<?php
/**
 * HOSTING ENQUIRY / ORDER-REQUEST PAGE
 * ----------------------------------------------------------------------
 * Step 4–8 of the hosting flow: the visitor arrives here from a
 * "Choose <plan>" CTA with ?plan=<slug>. The slug is validated against
 * includes/hosting-plans.php (unknown slugs fall back to the first plan),
 * and the form posts to api/hosting-enquiry.php which re-validates the
 * slug server-side before emailing the enquiry.
 *
 * Nothing here provisions a hosting account or takes a payment — the page
 * says so plainly.
 */

require_once __DIR__ . '/includes/csrf.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/hosting-plans.php';

$plans       = mcit_hosting_plans();
$planSlugs   = array_keys($plans);

// Validate the requested plan. An unknown/inactive slug is not an error we
// echo back — we simply preselect the first configured plan.
$requestedSlug = isset($_GET['plan']) && is_string($_GET['plan']) ? trim($_GET['plan']) : '';
$selectedSlug  = in_array($requestedSlug, $planSlugs, true) ? $requestedSlug : ($planSlugs[0] ?? '');
$selectedPlan  = $selectedSlug !== '' ? mcit_hosting_plan($selectedSlug) : null;

if ($selectedPlan === null) {
    // No plans configured at all: send the visitor to the contact page
    // rather than rendering a broken form.
    header('Location: ' . url('/contact.php?service=Hosting'), true, 302);
    exit;
}

$page_title       = 'Hosting Enquiry — ' . $selectedPlan['name'] . ' Plan | Mart Code I.T Limited';
$meta_description = 'Request the ' . $selectedPlan['name'] . ' web hosting plan from Mart Code I.T Limited. Confirm details, pricing and next steps with our team.';
$canonical_path   = '/hosting-enquiry.php';
$header_breadcrumbs = [
    ['label' => 'Services', 'href' => '/services.php'],
    ['label' => 'Web Hosting', 'href' => '/services/web-hosting.php'],
    ['label' => 'Hosting Plans', 'href' => '/hosting-plans.php'],
    ['label' => 'Hosting Enquiry'],
];

require __DIR__ . '/includes/header.php';
?>

<section class="service-hero">
  <div class="container">
    <span class="pill"><span class="dot"></span> Hosting enquiry</span>
    <h1>Request your hosting plan.</h1>
    <p class="lede">Tell us a little about your website and we'll confirm the plan details, current pricing and setup steps with you.</p>
  </div>
</section>

<section class="section">
  <div class="container contact-layout">
    <div>
      <div class="enquiry-plan-summary">
        <h2>Selected plan: <?= h($selectedPlan['name']) ?></h2>
        <p><?= h($selectedPlan['tagline']) ?></p>
        <dl>
          <div><dt>Price</dt><dd><?= h(mcit_hosting_price($selectedPlan)) ?></dd></div>
          <div><dt>Server</dt><dd><?= h(mcit_hosting_cell($selectedPlan, 'server')) ?></dd></div>
          <div><dt>Control panel</dt><dd><?= h(mcit_hosting_cell($selectedPlan, 'control_panel')) ?></dd></div>
        </dl>
        <p style="margin-top:0.9rem;"><a href="<?= h(url('/hosting-plans.php')) ?>#plans">Compare plans</a> &middot; <a href="<?= h(url('/services/web-hosting.php')) ?>">About our hosting service</a></p>
      </div>

      <form id="hosting-enquiry-form" method="post" action="<?= h(url('/api/hosting-enquiry.php')) ?>" novalidate>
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
            <label for="phone">Phone / WhatsApp Number <span class="required">*</span></label>
            <input type="tel" id="phone" name="phone" required autocomplete="tel">
          </div>
          <div class="form-field">
            <label for="company">Company / Organisation</label>
            <input type="text" id="company" name="company" autocomplete="organization">
          </div>
        </div>

        <div class="form-row form-row--2">
          <div class="form-field">
            <label for="plan">Hosting Plan <span class="required">*</span></label>
            <select id="plan" name="plan" required>
              <?php foreach ($plans as $plan): ?>
                <option value="<?= h($plan['slug']) ?>" <?= $plan['slug'] === $selectedSlug ? 'selected' : '' ?>><?= h($plan['name']) ?> — <?= h(mcit_hosting_price($plan)) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-field">
            <label for="domain">Domain Name (if you have one)</label>
            <input type="text" id="domain" name="domain" placeholder="e.g. yourbusiness.com" autocomplete="off" inputmode="url">
          </div>
        </div>

        <div class="form-field">
          <label for="message">Tell us about your website <span class="required">*</span></label>
          <textarea id="message" name="message" required placeholder="What will the site be for? Is it an existing site you want to move, or a new one?"><?= h("I'm interested in the {$selectedPlan['name']} hosting plan. ") ?></textarea>
        </div>

        <button type="submit" class="btn btn--primary" style="width:100%;padding-block:1rem;">Send Hosting Enquiry</button>
        <p id="form-status" class="form-status"></p>
        <p style="margin-top:0.9rem;font-size:var(--step--1);color:var(--paper-ink-muted);">Submitting this form sends us an enquiry — it does not create a hosting account or take a payment. We'll confirm availability, price and the setup steps with you first.</p>
      </form>
    </div>

    <div>
      <div class="contact-info-card">
        <h3>Prefer to talk it through?</h3>
        <ul>
          <li>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 4h16v16H4z" stroke="currentColor" stroke-width="1.6"/><path d="M4 6l8 7 8-7" stroke="currentColor" stroke-width="1.6"/></svg>
            <span>Email<br><a href="mailto:<?= h(CONTACT_EMAIL_PRIMARY) ?>"><?= h(CONTACT_EMAIL_PRIMARY) ?></a></span>
          </li>
          <li>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M17.5 14.4c-.3-.2-1.8-.9-2.1-1-.3-.1-.5-.2-.7.2-.2.3-.8 1-.9 1.2-.2.2-.3.2-.6.1-.3-.2-1.2-.5-2.4-1.5-.9-.8-1.5-1.8-1.6-2.1-.2-.3 0-.5.1-.6.1-.1.3-.3.4-.5.1-.1.2-.3.3-.5.1-.2 0-.4 0-.5C10 9 9.4 7.5 9.1 7c-.2-.5-.4-.4-.6-.4h-.5c-.2 0-.5.1-.7.3-.3.3-1 1-1 2.4s1 2.8 1.2 3c.1.2 2 3.1 4.9 4.3.7.3 1.2.5 1.6.6.7.2 1.3.2 1.8.1.5-.1 1.8-.7 2-1.4.3-.7.3-1.3.2-1.4-.1-.1-.3-.2-.6-.3z" fill="currentColor"/></svg>
            <span>WhatsApp<br><a href="#" data-whatsapp="hosting"><?= h(WHATSAPP_DISPLAY_NUMBER) ?></a></span>
          </li>
          <li>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 21s-7-6-7-11a7 7 0 0114 0c0 5-7 11-7 11z" stroke="currentColor" stroke-width="1.6"/><circle cx="12" cy="10" r="2.5" stroke="currentColor" stroke-width="1.6"/></svg>
            <span>Location<br>Lagos, Nigeria</span>
          </li>
        </ul>
      </div>
    </div>
  </div>
</section>

<script src="<?= h(asset_url('js/contact-form.js')) ?>" defer></script>

<?php require __DIR__ . '/includes/footer.php'; ?>
