<?php
require_once __DIR__ . '/../includes/functions.php';

$service = [
    'slug' => 'web-hosting',
    'title' => 'Web Hosting Nigeria — Mart Code I.T Limited',
    'meta_description' => 'Reliable Linux and Windows web hosting plans for Nigerian businesses and websites, from Mart Code I.T Limited (RC 1333471).',
    'breadcrumb_label' => 'Web Hosting',
    'badge' => 'Web Hosting',
    'h1' => 'Hosting infrastructure that keeps your site online.',
    'lede' => 'Linux and Windows hosting plans sized to fit anything from a small business site to a larger, higher-traffic platform.',
    'problem_heading' => 'The wrong hosting plan shows up as downtime and slow pages.',
    'problem_text' => 'A website is only as reliable as the server it runs on. Underpowered or poorly managed hosting shows up as slow load times, downtime during traffic spikes, and difficulty getting support when something breaks.',
    'explanation_heading' => 'What our hosting service covers',
    'explanation' => [
        'We provide Linux and Windows hosting plans, from entry-level plans suited to small business or personal websites, up to Professional plans built for higher-traffic or more demanding sites.',
        'Every plan includes standard hosting management tools (cPanel-based control panel access) so you or your developer can manage files, databases and email without needing to contact us for routine tasks.',
    ],
    'features' => [
        ['Linux & Windows options', 'Choose the server environment that fits your site\'s requirements.'],
        ['cPanel access', 'Manage files, databases and email through a standard control panel.'],
        ['MySQL databases', 'Database allowances scaled to your plan.'],
        ['Email accounts', 'Set up mailboxes on your own domain where included in your plan.'],
        ['Tiered plans', 'From entry-level Starter plans up to higher-capacity Professional plans.'],
        ['Support access', 'Reach us for setup help and hosting-related issues.'],
    ],
    'benefits' => [
        ['Reliability', 'Your website stays accessible to visitors and customers.'],
        ['Room to grow', 'Move up a plan as your traffic and storage needs increase.'],
        ['Simplified management', 'One familiar control panel for files, databases and email.'],
        ['Local understanding', 'Hosting recommendations that account for how your site will actually be used.'],
    ],
    'faqs' => [
        ['What hosting plans do you offer?', 'Our plans range from an entry-level Starter tier up to a higher-capacity Professional tier, on Linux or Windows depending on your site\'s requirements. Contact us for current plan details and pricing.'],
        ['Can I move my existing website to your hosting?', 'Yes, we can assist with migrating an existing website and its database to our hosting environment.'],
        ['Do you offer hosting bundled with a new website?', 'Yes — hosting is often included as part of our website development packages. Ask us for details when discussing your project.'],
        ['What if I outgrow my current hosting plan?', 'You can upgrade to a higher plan as your traffic, storage or email needs grow — we\'ll advise on the right time to move up.'],
    ],
    'related' => [
        ['Domain Registration', '/services/domain-registration.php'],
        ['Website Development', '/services/website-development.php'],
        ['Web Application Development', '/services/web-application-development.php'],
        ['Pricing', '/pricing.php'],
    ],
    'whatsapp_context' => 'hosting',
    'cta_label' => 'View Hosting Plans',
    // Hosting's primary CTA opens the plan comparison page; a secondary
    // CTA covers visitors who would rather talk to a person first.
    'cta_href' => url('/hosting-plans.php'),
    'cta_secondary' => [
        'label' => 'Talk to Our Team',
        'href' => url('/contact.php?service=Hosting'),
    ],
];

require __DIR__ . '/../includes/service-page-template.php';
