<?php
$page_title       = 'Privacy Policy | Mart Code International Technologies Limited (MCIT)';
$meta_description = 'How Mart Code International Technologies Limited (MCIT) collects, uses, stores, protects and discloses personal information across its website, services and SaaS products, in line with the Nigeria Data Protection Act 2023.';
$canonical_path   = '/privacy-policy.php';
require __DIR__ . '/includes/header.php';

/** Last updated date shown in the page header. */
$last_updated = '3 December 2026';
?>

<nav class="breadcrumbs" aria-label="Breadcrumb">
  <div class="container"><ol><li><a href="<?= h(url('/')) ?>">Home</a></li><li aria-current="page">Privacy Policy</li></ol></div>
</nav>

<section class="section section--tight">
  <div class="container legal-doc" style="max-width:760px;">
    <h1>Privacy Policy</h1>
    <p class="lede">Last updated: <strong><?= h($last_updated) ?></strong></p>

    <p>Mart Code International Technologies Limited (&ldquo;MCIT&rdquo;, &ldquo;we&rdquo;, &ldquo;us&rdquo; or &ldquo;our&rdquo;) respects the privacy of everyone who visits our website, contacts us, works with us or uses our digital products. This Privacy Policy explains what personal information we collect, how we collect and use it, how it is stored and protected, and when and how it may be shared.</p>

    <p>This summary is a quick overview. The numbered sections below contain the full policy. Our <a href="<?= h(url('/terms-of-service.php')) ?>">Terms of Service</a> and <a href="<?= h(url('/cookie-policy.php')) ?>">Cookie Policy</a> should be read alongside this document.</p>

    <nav class="legal-doc__toc" aria-label="Table of contents">
      <h2>Contents</h2>
      <ol>
        <li><a href="#introduction">Introduction</a></li>
        <li><a href="#scope">Scope</a></li>
        <li><a href="#information-we-collect">Information We Collect</a></li>
        <li><a href="#how-we-collect">How We Collect Information</a></li>
        <li><a href="#how-we-use">How We Use Personal Information</a></li>
        <li><a href="#lawful-basis">Lawful Basis for Processing</a></li>
        <li><a href="#sharing">Sharing of Information</a></li>
        <li><a href="#retention">Data Retention</a></li>
        <li><a href="#security">Data Security</a></li>
        <li><a href="#rights">Data Subject Rights</a></li>
        <li><a href="#third-parties">Third-Party Websites and Services</a></li>
        <li><a href="#children">Children&rsquo;s Privacy</a></li>
        <li><a href="#international-transfers">International Data Transfers</a></li>
        <li><a href="#changes">Changes to This Policy</a></li>
        <li><a href="#contact">Contact Us</a></li>
      </ol>
    </nav>

    <h2 id="introduction">1. Introduction</h2>
    <p>MCIT respects the privacy of website visitors, customers, prospective customers and users of its digital products. We are committed to handling personal information responsibly, transparently and in accordance with applicable data protection law.</p>
    <p>This policy describes how personal information is collected, used, stored, protected and disclosed when you interact with MCIT. By using our website or engaging our services, you acknowledge the practices described in this policy. Where you do not wish your information to be processed in this way, you may choose not to use the relevant features or services.</p>

    <h2 id="scope">2. Scope</h2>
    <p>This policy applies to personal information processed by MCIT in connection with:</p>
    <ul>
      <li>Our corporate website at <a href="<?= h(site_url('/')) ?>"><?= h(SITE_URL) ?></a>;</li>
      <li>Contact forms, enquiry forms and other website forms;</li>
      <li>Website design and development services;</li>
      <li>Web application development;</li>
      <li>Mobile application development;</li>
      <li>Hosting and domain registration services;</li>
      <li>SSL certificate services;</li>
      <li>Software and custom technology solutions;</li>
      <li>Our SaaS products and platforms (including ChurchFlow, Growza, StockPulse and Marttoon where applicable);</li>
      <li>Customer support, maintenance and business communications.</li>
    </ul>
    <p>Where a product or service has its own privacy notice, that notice applies to the use of that product or service in addition to this policy.</p>

    <h2 id="information-we-collect">3. Information We Collect</h2>
    <p>Depending on how you interact with us, the categories of information we may collect include:</p>
    <ul>
      <li><strong>Identity details</strong> &mdash; your name;</li>
      <li><strong>Contact details</strong> &mdash; email address, telephone number, WhatsApp number;</li>
      <li><strong>Business details</strong> &mdash; business or organisation name, business address and related information;</li>
      <li><strong>Billing and transaction information</strong> &mdash; information required to process payments and issue receipts, such as the amount paid, payment reference, payment method and related transaction details;</li>
      <li><strong>Project information</strong> &mdash; your project requirements, specifications, scope, timelines, budget range, feedback and approvals;</li>
      <li><strong>Website and technical information</strong> &mdash; information required to deliver website, hosting, domain and SSL services, such as domain names, hosting account details and technical configuration;</li>
      <li><strong>Form submissions</strong> &mdash; information you choose to submit through contact and enquiry forms;</li>
      <li><strong>Account information</strong> &mdash; where a customer account is created, login and profile information associated with that account;</li>
      <li><strong>Technical logs</strong> &mdash; IP addresses, browser type and version, device information, pages accessed and timestamps recorded by our webserver and hosting infrastructure;</li>
      <li><strong>Cookie and analytics information</strong> &mdash; only where cookies or analytics tools are used and, where consent is required, only after you have given it (see our <a href="<?= h(url('/cookie-policy.php')) ?>">Cookie Policy</a>).</li>
    </ul>
    <p>We do not intentionally collect information beyond what is reasonably necessary to respond to your enquiry, deliver our services or operate our products.</p>

    <h2 id="how-we-collect">4. How We Collect Information</h2>
    <p>We collect personal information through:</p>
    <ul>
      <li><strong>Website forms</strong> &mdash; contact, enquiry, hosting and quotation forms;</li>
      <li><strong>Direct emails</strong> &mdash; messages you send to our published email addresses;</li>
      <li><strong>Telephone calls</strong> &mdash; conversations and messages relating to enquiries or projects;</li>
      <li><strong>WhatsApp communications</strong> &mdash; messages sent to our published WhatsApp numbers;</li>
      <li><strong>Service agreements</strong> &mdash; information provided during the contracting and onboarding process;</li>
      <li><strong>Payment transactions</strong> &mdash; information generated when you pay for services;</li>
      <li><strong>Customer accounts</strong> &mdash; information you provide when registering for or using a product or account;</li>
      <li><strong>Cookies and analytics tools</strong> &mdash; where used, and subject to consent where required;</li>
      <li><strong>Direct business interactions</strong> &mdash; meetings, proposals, correspondence and other engagements relating to our services.</li>
    </ul>

    <h2 id="how-we-use">5. How We Use Personal Information</h2>
    <p>We use personal information to:</p>
    <ul>
      <li>Respond to enquiries and requests;</li>
      <li>Prepare quotations and proposals;</li>
      <li>Provide the services you have requested;</li>
      <li>Manage projects, milestones and deliverables;</li>
      <li>Process payments and issue receipts;</li>
      <li>Register, renew and manage domains;</li>
      <li>Provision and maintain hosting and SSL services;</li>
      <li>Maintain and administer customer accounts;</li>
      <li>Deliver technical support and maintenance;</li>
      <li>Send important service notifications, such as renewal reminders, security notices and updates relating to your project;</li>
      <li>Improve website functionality and the quality of our services;</li>
      <li>Prevent fraud and security incidents and protect our systems;</li>
      <li>Meet our legal, tax, accounting and regulatory obligations.</li>
    </ul>
    <p>We do not sell personal information, and we do not use the information you submit for unrelated marketing purposes without an appropriate legal basis.</p>

    <h2 id="lawful-basis">6. Lawful Basis for Processing</h2>
    <p>We process personal information in accordance with the <strong>Nigeria Data Protection Act 2023</strong> and the guidance issued by the Nigeria Data Protection Commission. Depending on the circumstances, we may rely on one or more of the following lawful bases:</p>
    <ul>
      <li><strong>Consent</strong> &mdash; where you have given clear consent to the processing;</li>
      <li><strong>Contractual necessity</strong> &mdash; where processing is necessary to perform a contract with you or to take steps at your request before entering a contract;</li>
      <li><strong>Legal obligations</strong> &mdash; where processing is necessary to comply with a legal obligation;</li>
      <li><strong>Legitimate interests</strong> &mdash; where processing is necessary for our legitimate business interests, provided those interests are not overridden by your rights and freedoms;</li>
      <li><strong>Other lawful grounds</strong> &mdash; where processing is otherwise permitted or required under applicable law.</li>
    </ul>

    <h2 id="sharing">7. Sharing of Information</h2>
    <p>We may share personal information with relevant third parties where necessary to operate our business and deliver the services you have requested, including:</p>
    <ul>
      <li>Hosting providers;</li>
      <li>Domain registrars;</li>
      <li>Payment processors;</li>
      <li>Email delivery providers;</li>
      <li>Software and infrastructure providers used to deliver our products and services;</li>
      <li>Security and analytics providers, where applicable;</li>
      <li>Professional advisers, such as accountants or legal advisers;</li>
      <li>Government and regulatory authorities, where required by law.</li>
    </ul>
    <p>When information is shared with a third party, we take reasonable steps to ensure that it is handled in accordance with applicable data protection requirements and only to the extent necessary for the relevant purpose.</p>
    <p><strong>We do not sell personal information to third parties.</strong></p>

    <h2 id="retention">8. Data Retention</h2>
    <p>We retain personal information only for as long as is reasonably necessary for the purposes for which it was collected, for our contractual obligations, for legitimate business needs such as accounting and records management, and to comply with applicable legal requirements. When information is no longer needed, we take reasonable steps to delete, anonymise or securely dispose of it.</p>

    <h2 id="security">9. Data Security</h2>
    <p>We use technical and organisational measures designed to protect personal information against unauthorised access, alteration, disclosure or destruction. These measures may include access controls on our systems, secure form handling and input validation, encrypted connections (HTTPS) on our website, restricted access to customer information on a need-to-know basis, and keeping software and infrastructure reasonably up to date.</p>
    <p>No method of transmission over the internet, or of electronic storage, is completely secure. While we take reasonable steps to protect your information, we cannot promise absolute security. If we become aware of a security incident affecting personal information, we will respond in accordance with applicable law.</p>

    <h2 id="rights">10. Data Subject Rights</h2>
    <p>Subject to applicable law, and to the limitations and exceptions recognised by that law, you may have the right to:</p>
    <ul>
      <li>Access the personal information we hold about you;</li>
      <li>Request correction of inaccurate or incomplete personal information;</li>
      <li>Request deletion of personal information where applicable;</li>
      <li>Object to certain processing of your personal information;</li>
      <li>Withdraw consent where processing is based on consent;</li>
      <li>Request restriction of processing where applicable;</li>
      <li>Request data portability where applicable;</li>
      <li>Lodge a complaint with the appropriate authority, such as the Nigeria Data Protection Commission.</li>
    </ul>
    <p>These rights are subject to applicable legal limitations and may not apply in every circumstance &mdash; for example, where we must retain information to comply with a legal obligation or to perform an existing contract. To exercise a right, please contact us using the details in section 15. We may ask for reasonable information to verify your identity before acting on a request.</p>

    <h2 id="third-parties">11. Third-Party Websites and Services</h2>
    <p>Our website may link to, or embed, services operated by third parties, such as product websites, social media platforms or payment pages. These external websites and services have their own privacy policies, and we are not responsible for their content or privacy practices. We encourage you to review the privacy policy of any third-party website or service you use.</p>

    <h2 id="children">12. Children&rsquo;s Privacy</h2>
    <p>Our website and services are intended for businesses, organisations and individuals acting for professional purposes. MCIT does not knowingly seek to collect personal information from children without an appropriate legal basis and appropriate safeguards. If you believe that a child has provided personal information to us without appropriate grounds, please contact us so that we can take appropriate action.</p>

    <h2 id="international-transfers">13. International Data Transfers</h2>
    <p>Some of the third-party service providers we rely on (for example, hosting, email delivery and payment providers) may process or store information outside Nigeria. Where personal information is transferred outside Nigeria, we take reasonable steps to ensure that the transfer is carried out in accordance with applicable data protection requirements and appropriate safeguards.</p>

    <h2 id="changes">14. Changes to This Policy</h2>
    <p>We may update this Privacy Policy from time to time to reflect changes in our practices, services or legal requirements. When we do, we will revise the &ldquo;Last updated&rdquo; date at the top of this page. We encourage you to review this policy periodically.</p>

    <h2 id="contact">15. Contact Us</h2>
    <p>If you have questions about this Privacy Policy, or wish to exercise your rights, please contact us:</p>
    <ul>
      <li><strong>Company:</strong> <?= h(SITE_LEGAL_NAME) ?> (MCIT)</li>
      <li><strong>Website:</strong> <a href="<?= h(site_url('/')) ?>"><?= h(SITE_URL) ?></a></li>
      <li><strong>Email:</strong> <a href="mailto:<?= h(CONTACT_EMAIL_PRIMARY) ?>"><?= h(CONTACT_EMAIL_PRIMARY) ?></a></li>
      <li><strong>Alternative email:</strong> <a href="mailto:<?= h(CONTACT_EMAIL_SECONDARY) ?>"><?= h(CONTACT_EMAIL_SECONDARY) ?></a></li>
      <li><strong>Telephone:</strong> <a href="tel:+2349043212319">09043212319</a> / <a href="tel:+2348099554484">08099554484</a></li>
      <li><strong>Location:</strong> Lagos, Nigeria</li>
    </ul>

    <div class="legal-doc__cta">
      <p>Have a question about your data, or a project in mind?</p>
      <a href="<?= h(url('/contact.php')) ?>" class="btn btn--primary">Contact MCIT</a>
    </div>

    <p class="legal-doc__footnote"><em>This policy should be read together with our <a href="<?= h(url('/terms-of-service.php')) ?>">Terms of Service</a> and <a href="<?= h(url('/cookie-policy.php')) ?>">Cookie Policy</a>.</em></p>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
