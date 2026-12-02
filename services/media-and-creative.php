<?php
require_once __DIR__ . '/../includes/functions.php';

$service = [
    'slug' => 'media-and-creative',
    'title' => 'Media &amp; Creative Services Nigeria — Mart Code I.T Limited',
    'meta_description' => 'Graphics, branding and creative media support for Nigerian businesses, alongside our website and software services. By Mart Code I.T Limited (RC 1333471).',
    'breadcrumb_label' => 'Media & Creative',
    'badge' => 'Media & Creative',
    'h1' => 'Visuals that match the quality of your technology.',
    'lede' => 'Graphics, branding assets and creative media support that keep your visual identity consistent across your website, social media and print.',
    'problem_heading' => 'Mismatched visuals undercut a professional website.',
    'problem_text' => 'A well-built website loses credibility fast when the logo, graphics or photography around it feel inconsistent or amateurish. Visual identity and technology need to work together.',
    'explanation_heading' => 'What our media & creative service covers',
    'explanation' => [
        'We provide graphic design and creative media support — including graphics for your website, social media visuals, and branding assets — so your visual identity stays consistent across every platform.',
        'This service is typically delivered alongside a website or software project, though it can also be requested on its own for existing digital properties.',
    ],
    'features' => [
        ['Web graphics', 'Custom visuals designed specifically for your website.'],
        ['Social media visuals', 'Graphics sized and styled for your active platforms.'],
        ['Branding assets', 'Consistent visual elements across your digital presence.'],
        ['Print-ready materials', 'Assets prepared for flyers, banners or other printed material.'],
        ['Brand consistency review', 'Checking that visuals align across your website and social channels.'],
        ['Fast turnaround', 'Suited to ongoing content needs, not just one-off projects.'],
    ],
    'benefits' => [
        ['Professional consistency', 'One visual identity across your website, social and print.'],
        ['Stronger first impression', 'Quality visuals reinforce the credibility your website builds.'],
        ['Less back-and-forth', 'Creative work coordinated alongside your existing MCIT project.'],
        ['Flexible engagement', 'Available as part of a larger project or as a standalone request.'],
    ],
    'faqs' => [
        ['Can I request creative work without a full website project?', 'Yes — while this is often bundled with a website or software project, it can also be requested on its own.'],
        ['Do you design logos?', 'Logo design is available and can be scoped as part of a project — let us know what you need when you get in touch.'],
        ['How does pricing work for creative services?', 'This depends on the scope of graphics or materials needed — request a quote and we\'ll advise based on your specific requirements.'],
        ['Can you match an existing brand identity?', 'Yes, we can work within your existing branding guidelines if you already have an established visual identity.'],
    ],
    'related' => [
        ['Social Media Management', '/services/social-media-management.php'],
        ['Digital Marketing', '/services/digital-marketing.php'],
        ['Website Development', '/services/website-development.php'],
        ['Contact Us', '/contact.php'],
    ],
    'whatsapp_context' => 'general',
    'cta_label' => 'Discuss Creative Services',
];

require __DIR__ . '/../includes/service-page-template.php';
