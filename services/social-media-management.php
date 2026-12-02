<?php
require_once __DIR__ . '/../includes/functions.php';

$service = [
    'slug' => 'social-media-management',
    'title' => 'Social Media Management Nigeria — Mart Code I.T Limited',
    'meta_description' => 'Social media management for Nigerian businesses and organisations — consistent, professional presence across the platforms your customers use. By Mart Code I.T Limited (RC 1333471).',
    'breadcrumb_label' => 'Social Media Management',
    'badge' => 'Social Media Management',
    'h1' => 'A social media presence that stays consistent.',
    'lede' => 'Regular, professional social media activity that keeps your business visible without it falling on your own to-do list every week.',
    'problem_heading' => 'Inconsistent posting undermines an otherwise good brand.',
    'problem_text' => 'Many businesses start strong on social media and then go quiet for weeks at a time, or post inconsistently across platforms — which makes even a well-designed website and brand look less credible.',
    'explanation_heading' => 'What our social media management service covers',
    'explanation' => [
        'We manage day-to-day social media activity — planning content, posting consistently, and keeping your presence active across the platforms most relevant to your audience.',
        'This is coordinated with your website and broader digital marketing so your social presence and website reinforce each other rather than working separately.',
    ],
    'features' => [
        ['Content planning', 'A regular posting schedule instead of sporadic activity.'],
        ['Platform selection', 'Focus on the platforms your actual customers use.'],
        ['Consistent branding', 'Visuals and tone aligned with your website and identity.'],
        ['Engagement monitoring', 'Keeping an eye on comments and messages that need a response.'],
        ['Performance review', 'Regular check-ins on what content is actually resonating.'],
        ['Coordination with marketing', 'Aligned with SEO and advertising efforts where relevant.'],
    ],
    'benefits' => [
        ['Saves your time', 'Consistent posting without it depending on your personal schedule.'],
        ['Stronger brand presence', 'A steady, professional feed builds more trust than sporadic posts.'],
        ['Better customer connection', 'Regular engagement keeps your business top of mind.'],
        ['Works with your website', 'Social activity that drives traffic back to your site.'],
    ],
    'faqs' => [
        ['Which social media platforms do you manage?', 'This depends on where your audience actually is — we help identify the right platforms rather than managing every platform by default.'],
        ['Do you create the content or do I need to provide it?', 'We can create content based on your brand and business, and can also incorporate material you provide — this is agreed during scoping.'],
        ['How often will you post?', 'Posting frequency is planned around your goals and budget and agreed upfront rather than fixed for every client.'],
        ['Can this be combined with digital marketing or website work?', 'Yes — social media management is often coordinated alongside our digital marketing and website services for a more consistent result.'],
    ],
    'related' => [
        ['Digital Marketing', '/services/digital-marketing.php'],
        ['Media & Creative', '/services/media-and-creative.php'],
        ['Website Development', '/services/website-development.php'],
        ['Contact Us', '/contact.php'],
    ],
    'whatsapp_context' => 'general',
    'cta_label' => 'Discuss Social Media Management',
];

require __DIR__ . '/../includes/service-page-template.php';
