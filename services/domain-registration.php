<?php
require_once __DIR__ . '/../includes/functions.php';

$service = [
    'slug' => 'domain-registration',
    'title' => 'Domain Registration Nigeria — Mart Code I.T Limited',
    'meta_description' => 'Domain name registration for Nigerian businesses, including .com.ng, .org.ng, .edu.ng and international extensions. By Mart Code I.T Limited (RC 1333471).',
    'breadcrumb_label' => 'Domain Registration',
    'badge' => 'Domain Registration',
    'h1' => 'Your business, on the right domain name.',
    'lede' => 'Domain registration and management for Nigerian and international domain extensions, set up correctly from day one.',
    'problem_heading' => 'The wrong domain setup causes problems later.',
    'problem_text' => 'Domains registered without proper DNS setup, forgotten renewal dates, or names that do not match a business\'s brand all cause avoidable headaches — from lost websites to confused customers.',
    'explanation_heading' => 'What our domain registration service covers',
    'explanation' => [
        'We help you register the right domain name for your business — including Nigerian extensions like .com.ng, .org.ng and .edu.ng, as well as international options — and configure the DNS correctly so your website and email work as expected.',
        'Domain registration is often bundled with our website and hosting packages, and we handle renewal reminders so your domain doesn\'t lapse unexpectedly.',
    ],
    'features' => [
        ['Nigerian extensions', '.com.ng, .org.ng, .edu.ng, .biz.ng and .online.ng available.'],
        ['International extensions', 'Standard options like .com are also available.'],
        ['DNS configuration', 'Correctly pointed to your hosting and email from the start.'],
        ['Renewal management', 'Reminders so your domain doesn\'t expire unexpectedly.'],
        ['Bundled with hosting', 'Available as part of website and hosting packages.'],
        ['Ownership transfer support', 'Assistance if you need to move a domain between accounts.'],
    ],
    'benefits' => [
        ['Professional identity', 'A proper domain builds more trust than a generic subdomain.'],
        ['Branded email', 'Use addresses like info@yourbusiness.com.ng instead of a free webmail account.'],
        ['No surprise lapses', 'Renewal reminders protect against losing your domain by accident.'],
        ['One point of contact', 'Domain, hosting and website support from a single provider.'],
    ],
    'faqs' => [
        ['Which domain extension should I choose?', '.com.ng suits most Nigerian businesses; .edu.ng is reserved for educational institutions; .org.ng suits non-profits and associations. We can advise based on your specific situation.'],
        ['Is a domain included with a new website?', 'It can be — domain registration is often bundled into our website packages. Ask us when discussing your project.'],
        ['What happens if I forget to renew my domain?', 'An expired domain can go offline or be registered by someone else. We send renewal reminders to help you avoid this.'],
        ['Can you transfer a domain I already own?', 'Yes, we can assist with transferring an existing domain to be managed alongside your hosting.'],
    ],
    'related' => [
        ['Web Hosting', '/services/web-hosting.php'],
        ['Website Development', '/services/website-development.php'],
        ['Pricing', '/pricing.php'],
        ['Contact Us', '/contact.php'],
    ],
    'whatsapp_context' => 'domain',
    'cta_label' => 'Register a Domain',
];

require __DIR__ . '/../includes/service-page-template.php';
