<?php
$page_title       = 'Terms of Service | Mart Code International Technologies Limited (MCIT)';
$meta_description = 'The Terms of Service governing MCIT services — website design, web and mobile application development, custom software, SaaS products, hosting, domains, SSL and support — including payment terms, refunds and intellectual property.';
$canonical_path   = '/terms-of-service.php';
require __DIR__ . '/includes/header.php';

/** Last updated date shown in the page header. */
$last_updated = '3 December 2026';
?>

<nav class="breadcrumbs" aria-label="Breadcrumb">
  <div class="container"><ol><li><a href="<?= h(url('/')) ?>">Home</a></li><li aria-current="page">Terms of Service</li></ol></div>
</nav>

<section class="section section--tight">
  <div class="container legal-doc">
    <h1>Terms of Service</h1>
    <p class="lede">Last updated: <strong><?= h($last_updated) ?></strong></p>

    <p>These Terms of Service (&ldquo;Terms&rdquo;) govern your access to and use of the website and services of <?= h(SITE_LEGAL_NAME) ?> (&ldquo;MCIT&rdquo;, &ldquo;we&rdquo;, &ldquo;us&rdquo; or &ldquo;our&rdquo;), including our website at <a href="<?= h(site_url('/')) ?>"><?= h(SITE_URL) ?></a>, our websites and applications for clients, and our software products and platforms. They apply alongside any separately agreed project quotation, proposal, service agreement or statement of work.</p>

    <p>This summary is a quick overview. The numbered sections below contain the full terms. Our <a href="<?= h(url('/privacy-policy.php')) ?>">Privacy Policy</a> and <a href="<?= h(url('/cookie-policy.php')) ?>">Cookie Policy</a> should be read alongside these Terms.</p>

    <nav class="legal-doc__toc" aria-label="Table of contents">
      <h2>Contents</h2>
      <ol>
        <li><a href="#acceptance">Introduction and Acceptance</a></li>
        <li><a href="#services">Company Services</a></li>
        <li><a href="#quotations">Quotations and Project Agreements</a></li>
        <li><a href="#payment">Payment Terms</a></li>
        <li><a href="#commencement">Project Commencement and Client Responsibilities</a></li>
        <li><a href="#revisions">Project Revisions and Additional Work</a></li>
        <li><a href="#delivery">Delivery and Final Payment</a></li>
        <li><a href="#refunds">Cancellation and Refund Policy</a></li>
        <li><a href="#intellectual-property">Intellectual Property and Copyright Ownership</a></li>
        <li><a href="#confidentiality">Confidentiality</a></li>
        <li><a href="#third-party-services">Hosting, Domains and Third-Party Services</a></li>
        <li><a href="#acceptable-use">Acceptable Use</a></li>
        <li><a href="#maintenance">Maintenance and Support</a></li>
        <li><a href="#liability">Limitation of Liability</a></li>
        <li><a href="#governing-law">Governing Law and Disputes</a></li>
        <li><a href="#changes">Changes to Terms</a></li>
        <li><a href="#contact">Contact Information</a></li>
      </ol>
    </nav>

    <h2 id="acceptance">1. Introduction and Acceptance</h2>
    <p>These Terms apply to anyone who accesses our website, requests a quotation, purchases our services or uses our digital products. By doing any of these things, you agree to be bound by these Terms, together with any separate written agreement between you and MCIT that applies to the relevant project or service.</p>
    <p>Where a separate written agreement, proposal, statement of work or product-specific terms apply, those documents take precedence over these Terms to the extent of any conflict. If you do not agree to these Terms, please do not use our website or services.</p>
    <p>You confirm that you have authority to accept these Terms on behalf of yourself and, where applicable, the business or organisation you represent.</p>

    <h2 id="services">2. Company Services</h2>
    <p>MCIT provides technology and digital services, which may include:</p>
    <ul>
      <li>Website design and website redesign;</li>
      <li>Web application development;</li>
      <li>Mobile application development;</li>
      <li>Custom software development;</li>
      <li>SaaS solutions and software platforms;</li>
      <li>Software integration;</li>
      <li>Domain registration and management;</li>
      <li>Web hosting services;</li>
      <li>SSL certificate services;</li>
      <li>Website maintenance and technical support;</li>
      <li>Other digital and technology-related services we may agree with you.</li>
    </ul>
    <p>The services described on our website are for general information only. The specific services we will provide to you are those set out in the applicable quotation, proposal or written agreement.</p>

    <h2 id="quotations">3. Quotations and Project Agreements</h2>
    <p>Quotations are prepared on the basis of the agreed scope, specifications, deliverables and project requirements at the time the quotation is issued. A quotation is not a commitment to deliver anything beyond that agreed scope.</p>
    <p>Any additional feature, modification, integration or scope expansion that is not included in the original agreement may attract additional charges. Changes to the agreed scope should be documented (for example, in a revised quotation or change request) and approved before the additional work is carried out. Changes may also affect project timelines.</p>

    <h2 id="payment">4. Payment Terms</h2>
    <p><strong>Our standard payment structure is 70% upfront payment and 30% upon successful job delivery.</strong></p>
    <ul>
      <li>The <strong>70% initial payment</strong> confirms your acceptance of the project and enables work to commence.</li>
      <li>The remaining <strong>30% balance</strong> is payable upon delivery of the agreed project.</li>
    </ul>
    <p>For projects with milestones or special payment arrangements, a separate written agreement may specify a different structure. Unless a different structure has been expressly agreed in writing, the 70% upfront / 30% on delivery structure applies to ordinary projects.</p>
    <p>Unless otherwise agreed in writing, payment obligations to MCIT are stated in the applicable quotation or agreement and must be paid through the payment channels officially designated by MCIT. Payments are generally not treated as received until confirmed by MCIT or its payment provider. Statutory taxes, fees or third-party charges may apply where required.</p>

    <h2 id="commencement">5. Project Commencement and Client Responsibilities</h2>
    <p>Work begins after we have received the required initial payment and the essential materials needed to start the project.</p>
    <p>Clients are responsible for supplying, in a timely manner:</p>
    <ul>
      <li>Accurate business information, including the correct company name, address and contact details;</li>
      <li>Text and website content, in the agreed format;</li>
      <li>Logos and brand assets;</li>
      <li>Images and media that they own or have permission to use;</li>
      <li>Required account access (for example, domain, hosting, social media or analytics accounts);</li>
      <li>Feedback and approvals at the agreed points in the project;</li>
      <li>Other materials reasonably necessary for the delivery of the agreed work.</li>
    </ul>
    <p>Delays caused by missing information, unavailable access, slow feedback or pending approvals may affect delivery timelines. Where a client is unresponsive for an extended period, MCIT may place the project on hold and resume it once the outstanding items are provided.</p>

    <h2 id="revisions">6. Project Revisions and Additional Work</h2>
    <p>Revisions must remain within the agreed scope. We will make reasonable efforts to accommodate feedback within the scope of the project.</p>
    <p>Additional features, major redesigns, new integrations, changes to the overall direction of the design after approval, or other substantial changes may require additional fees and revised timelines. Where this is the case, we will inform you before carrying out the additional work.</p>

    <h2 id="delivery">7. Delivery and Final Payment</h2>
    <p>We will notify you when the agreed work is ready for delivery. The outstanding 30% balance becomes payable upon delivery of the agreed project.</p>
    <p>The handover process is agreed as part of the project. Where the agreement includes handover of files, account access, credentials or documentation, these are provided once the agreed terms (including payment of amounts due) have been met. You are responsible for keeping any credentials or access we provide safe and confidential.</p>

    <h2 id="refunds">8. Cancellation and Refund Policy</h2>
    <p>Because our services involve work, time and third-party costs, the refund position depends on the type of service and the stage it has reached. The following policy applies to our standard services, subject to the statutory exceptions in section 8.F.</p>

    <h3>A. Domain Registration</h3>
    <p>Payments made for domain registration, renewal, transfer and related registrar services are generally non-refundable once the registration or renewal has been successfully processed. Domain registration is subject to the applicable registrar and registry rules.</p>

    <h3>B. Web Hosting</h3>
    <p>Hosting payments are generally non-refundable once the hosting service has been provisioned or the applicable subscription period has commenced.</p>

    <h3>C. SSL Certificates</h3>
    <p>Payments for SSL certificates are generally non-refundable once the certificate has been issued, activated or provisioned.</p>

    <h3>D. Website Design and Redesign</h3>
    <p>Payments for website design and redesign services are not refundable merely because a client changes their mind after work has commenced or approved work has been performed.</p>

    <h3>E. Web Application and Custom Software Development</h3>
    <p>Payments for web application development, mobile applications and custom software solutions are generally non-refundable for work already performed, milestones completed or deliverables supplied.</p>

    <h3>F. Statutory Exceptions</h3>
    <p>The policy above relates to our commercial refund arrangements. <strong>It does not remove any refund, cancellation, correction or other remedy that a customer is entitled to under applicable Nigerian law.</strong></p>
    <p>Where MCIT fails to perform an agreed service, materially fails to meet the agreed specifications, or is otherwise legally required to provide a remedy, the customer&rsquo;s statutory rights remain unaffected. Any refund assessment will take account of the work performed, the services already supplied, third-party costs (such as registrar, hosting or certificate fees), the contractual terms and applicable law.</p>
    <p>To request cancellation or discuss a refund, please contact us in writing using the details in section 17.</p>

    <h2 id="intellectual-property">9. Intellectual Property and Copyright Ownership</h2>
    <p>Intellectual property rights in our work are an important part of our business, and this section explains how they are handled. It should be read together with any specific provisions in your project agreement.</p>

    <h3>9.1 MCIT&rsquo;s proprietary rights</h3>
    <p>MCIT retains ownership of its proprietary website, web application, mobile application and software source code, architecture, frameworks, reusable components, development tools, libraries, templates, methodologies and other intellectual property created or owned by MCIT.</p>
    <p>Payment for website design, web application development, mobile app development or custom software development does not automatically constitute a complete copyright buyoff or assignment of all underlying intellectual property.</p>

    <h3>9.2 What the client receives</h3>
    <p>Unless a separate written software buyoff or intellectual property assignment agreement has been executed and paid for:</p>
    <ul>
      <li>MCIT retains ownership of the underlying proprietary source code and reusable intellectual property;</li>
      <li>The client receives the agreed right to use the delivered solution for the agreed purpose;</li>
      <li>MCIT may retain and reuse general-purpose components, tools and development methodologies that do not disclose the client&rsquo;s confidential information;</li>
      <li>Client-supplied content, trademarks, logos and materials remain the property of their respective owners, subject to the licences granted to MCIT to perform the project;</li>
      <li>Third-party software and open-source components remain subject to their own licences.</li>
    </ul>

    <h3>9.3 Software buyoff</h3>
    <p>Where the client purchases a software buyoff:</p>
    <ul>
      <li>The exact deliverables and intellectual property rights being transferred must be documented in writing;</li>
      <li>The agreed buyoff fee must be fully paid;</li>
      <li>The written agreement must identify whether the transfer includes source code, copyright assignment, exclusive rights or other specified rights;</li>
      <li>Rights not expressly transferred remain with MCIT or their respective owners.</li>
    </ul>
    <p>These intellectual property arrangements are intended to operate in accordance with the <strong>Nigerian Copyright Act 2022</strong> and other applicable law, subject to any rights that cannot lawfully be excluded or transferred.</p>

    <h2 id="confidentiality">10. Confidentiality</h2>
    <p>Both parties should protect confidential business information, technical information, credentials, financial details and proprietary materials disclosed during a project. Information should only be used for the purposes of the project and should not be disclosed to third parties except as necessary for delivery, where required by law, or with the other party&rsquo;s permission. These obligations continue after the project ends.</p>

    <h2 id="third-party-services">11. Hosting, Domains and Third-Party Services</h2>
    <p>Domain registration, hosting, SSL certificates and certain other services depend on third-party providers. These services are subject to the relevant providers&rsquo; terms, policies and operational conditions, including their uptime, renewal and transfer rules.</p>
    <p>While we choose and work with providers carefully and will assist you with issues as reasonably possible, MCIT is not responsible for outages, failures, suspensions, delays or losses caused by third-party providers beyond our reasonable control. Nothing in this section limits MCIT&rsquo;s responsibility for its own contractual obligations under your agreement.</p>

    <h2 id="acceptable-use">12. Acceptable Use</h2>
    <p>You must not use our website, systems or services to engage in or facilitate:</p>
    <ul>
      <li>Illegal activities;</li>
      <li>Fraud or financial scams;</li>
      <li>Distribution of malware or malicious code;</li>
      <li>Phishing or deceptive communications;</li>
      <li>Unauthorised access to systems, accounts or data;</li>
      <li>Spam or unsolicited bulk messaging;</li>
      <li>Copyright or trademark infringement;</li>
      <li>Abuse of our infrastructure, servers or networks;</li>
      <li>Other activities prohibited by applicable law.</li>
    </ul>
    <p>We may suspend or terminate access to our services where we reasonably believe these rules have been breached, subject to applicable law and to our obligations under any relevant agreement.</p>

    <h2 id="maintenance">13. Maintenance and Support</h2>
    <p>Maintenance and support obligations depend on the package, contract or service agreement you have purchased. Not all services include ongoing maintenance or support, and support arrangements do not include unlimited changes, new features or work outside the agreed scope.</p>
    <p>Where you have purchased a maintenance or support arrangement, its scope, response expectations and duration are set out in the relevant agreement. Without such an arrangement, support is provided on the basis we agree separately.</p>

    <h2 id="liability">14. Limitation of Liability</h2>
    <p>To the extent permitted by applicable law, MCIT is not liable for indirect or consequential losses, loss of profit, loss of anticipated savings, loss of business opportunity or loss of data (save where caused by our negligence or breach), arising out of or in connection with your use of our website or services.</p>
    <p>To the extent permitted by applicable law, our total liability in connection with a project will not exceed the total fees paid by you to MCIT for the specific service giving rise to the claim.</p>
    <p>Nothing in these Terms excludes or limits liability that cannot lawfully be excluded or limited under Nigerian law, including liability for fraud, wilful misconduct or any other liability that the law does not permit us to exclude.</p>

    <h2 id="governing-law">15. Governing Law and Disputes</h2>
    <p>These Terms are governed by the laws of the Federal Republic of Nigeria. Before pursuing formal legal remedies, the parties agree to make good-faith efforts to resolve any dispute through discussion and direct communication.</p>
    <p>Where a dispute cannot be resolved amicably, either party may pursue any remedy available under applicable law, including the courts or other competent dispute resolution mechanisms in Nigeria. Nothing in these Terms excludes or limits any statutory consumer rights or regulatory complaint channels available to you.</p>

    <h2 id="changes">16. Changes to Terms</h2>
    <p>We may update these Terms from time to time to reflect changes in our services or legal requirements. Updated Terms will be published on this page with a revised &ldquo;Last updated&rdquo; date. Where changes are material, we may take reasonable steps to bring them to your attention. Continued use of our website or services after updated Terms are published constitutes acceptance of those updated Terms, to the extent permitted by law.</p>

    <h2 id="contact">17. Contact Information</h2>
    <p>If you have questions about these Terms, please contact us:</p>
    <ul>
      <li><strong>Company:</strong> <?= h(SITE_LEGAL_NAME) ?></li>
      <li><strong>Website:</strong> <a href="<?= h(site_url('/')) ?>"><?= h(SITE_URL) ?></a></li>
      <li><strong>Email:</strong> <a href="mailto:<?= h(CONTACT_EMAIL_PRIMARY) ?>"><?= h(CONTACT_EMAIL_PRIMARY) ?></a></li>
      <li><strong>Alternative email:</strong> <a href="mailto:<?= h(CONTACT_EMAIL_SECONDARY) ?>"><?= h(CONTACT_EMAIL_SECONDARY) ?></a></li>
      <li><strong>Phone:</strong> <a href="tel:+2349043212319">09043212319</a> / <a href="tel:+2348099554484">08099554484</a></li>
      <li><strong>Location:</strong> Lagos, Nigeria</li>
    </ul>

    <div class="legal-doc__cta">
      <p>Ready to start a project, or have a question about these Terms?</p>
      <a href="<?= h(url('/contact.php')) ?>" class="btn btn--primary">Contact MCIT</a>
    </div>

    <p class="legal-doc__footnote"><em>These Terms should be read together with our <a href="<?= h(url('/privacy-policy.php')) ?>">Privacy Policy</a> and <a href="<?= h(url('/cookie-policy.php')) ?>">Cookie Policy</a>.</em></p>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
