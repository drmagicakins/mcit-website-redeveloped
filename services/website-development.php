<?php
require_once __DIR__ . '/../includes/functions.php';

$service = [
    'slug' => 'website-development',
    'title' => 'Website Development in Lagos, Nigeria — Mart Code I.T Limited',
    'meta_description' => 'Professional website development for Nigerian businesses, schools and organisations. Custom-built, mobile-friendly websites from Mart Code I.T Limited (RC 1333471).',
    'breadcrumb_label' => 'Website Development',
    'badge' => 'Website Development',
    'h1' => 'Websites that turn visitors into enquiries.',
    'lede' => 'A custom-built, mobile-friendly website designed to represent your business properly and make it easy for people to reach you.',
    'problem_heading' => 'Most business websites don\'t work hard enough.',
    'problem_text' => 'Many Nigerian businesses either have no website at all, or one built years ago on outdated tools that looks unprofessional, loads slowly on mobile data, and gives visitors no clear way to get in touch. That costs enquiries every day it stays online.',
    'explanation_heading' => 'What our website development service covers',
    'explanation' => [
        'We design and build custom websites — not pre-made templates recoloured to fit your brand. Every site starts with understanding your business, your customers and what you want a visitor to do once they land on your homepage.',
        'Sites are built mobile-first, since most visitors in Nigeria will reach your website on a phone first. We handle the design, the coding, content organisation and a content management system so you can update pages yourself once the site is live.',
    ],
    'features' => [
        ['Custom design', 'Built around your brand — not a recoloured template.'],
        ['Mobile-first build', 'Designed and tested to work properly on phones first.'],
        ['Content management', 'Update text, images and pages yourself after launch.'],
        ['Contact & enquiry forms', 'Clear paths for visitors to reach you, including WhatsApp.'],
        ['SEO-ready structure', 'Pages structured so search engines can find and rank you.'],
        ['Fast loading', 'Optimised images and code so pages load quickly on mobile data.'],
    ],
    'benefits' => [
        ['Credibility', 'A professional website signals that your business is established and serious.'],
        ['More enquiries', 'Clear calls-to-action turn visitors into leads instead of losing them.'],
        ['Control', 'A content management system means you\'re not stuck waiting on a developer for small edits.'],
        ['Search visibility', 'A properly structured site gives you a real chance of ranking on Google.'],
    ],
    'technologies' => ['HTML5', 'CSS3', 'JavaScript', 'PHP', 'MySQL'],
    'faqs' => [
        ['How long does a website take to build?', 'It depends on scope — a small business site typically takes a few weeks from approved design to launch, while larger sites with more pages or custom features take longer. We\'ll give you a realistic timeline once we understand your requirements.'],
        ['Can I update the website myself after launch?', 'Yes. We build with a content management system so you can edit text, swap images and add pages without needing a developer for routine changes.'],
        ['Do you also handle hosting and domain registration?', 'Yes — we offer hosting and domain registration as separate services, and can set both up as part of your website project.'],
        ['What information do you need from me to start?', 'Your business details, any existing branding, examples of sites you like, and a sense of what you want visitors to do on your site. We\'ll guide you through the rest.'],
    ],
    'related' => [
        ['Web Hosting', '/services/web-hosting.php'],
        ['Domain Registration', '/services/domain-registration.php'],
        ['Web Application Development', '/services/web-application-development.php'],
        ['Digital Marketing', '/services/digital-marketing.php'],
    ],
    'whatsapp_context' => 'website',
    'cta_label' => 'Get a Website Quote',
];

require __DIR__ . '/../includes/service-page-template.php';

// This is a service page, not a solution page — clear any solution data so
// the directory-aware header always picks the Services trail.
unset($solution);
