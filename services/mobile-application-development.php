<?php
require_once __DIR__ . '/../includes/functions.php';

$service = [
    'slug' => 'mobile-application-development',
    'title' => 'Mobile Application Development Lagos — Mart Code I.T Limited',
    'meta_description' => 'Custom mobile application development for Nigerian businesses where a mobile-first approach fits best. By Mart Code I.T Limited (RC 1333471).',
    'breadcrumb_label' => 'Mobile Application Development',
    'badge' => 'Mobile Application Development',
    'h1' => 'Mobile experiences built for how customers actually use their phones.',
    'lede' => 'When your customers or team need something on their phone home screen — not just a website — we build a custom mobile experience around that need.',
    'problem_heading' => 'Not every business need fits inside a browser tab.',
    'problem_text' => 'For some businesses, customers expect an app they can open from their home screen — for ordering, bookings, loyalty, or staying updated. A website alone doesn\'t fit that expectation.',
    'explanation_heading' => 'What our mobile application service covers',
    'explanation' => [
        'We scope and build custom mobile experiences where a mobile-first or app-based approach genuinely fits the business need — evaluated case by case rather than recommended for every project.',
        'This includes defining what the app needs to do, how it connects to your existing systems or database, and how customers or staff will actually use it day to day.',
    ],
    'features' => [
        ['Requirements scoping', 'We assess whether a mobile app is the right fit before building.'],
        ['Custom functionality', 'Built around the specific tasks your users need to complete.'],
        ['Backend integration', 'Connects to the same data and systems as your other platforms.'],
        ['User-focused design', 'Interfaces built for how people actually use their phones.'],
        ['Testing across devices', 'Checked on a range of screen sizes before launch.'],
        ['Ongoing support', 'Updates and fixes available after your app is live.'],
    ],
    'benefits' => [
        ['Direct access', 'An icon on the home screen keeps your business top of mind.'],
        ['Better engagement', 'Push notifications and app-specific features build habits.'],
        ['Purpose-built', 'Designed around one clear job, not a repurposed website.'],
        ['Competitive edge', 'A proper app can set your business apart in your sector.'],
    ],
    'faqs' => [
        ['Does my business actually need a mobile app?', 'Not always — for many businesses, a well-built mobile-friendly website covers the need. We\'ll assess your specific case honestly before recommending an app.'],
        ['How long does a mobile application take to build?', 'It depends heavily on scope and complexity. We\'ll provide a realistic timeline once requirements are defined.'],
        ['Will the app work on both Android and iPhone?', 'We discuss platform requirements during scoping and recommend the right approach based on your target users and budget.'],
        ['Can the app connect to a system we already have?', 'In many cases, yes — we assess your existing systems during planning to determine the best integration approach.'],
    ],
    'related' => [
        ['Web Application Development', '/services/web-application-development.php'],
        ['Custom Software', '/services/software-development.php'],
        ['Website Development', '/services/website-development.php'],
        ['Business Solutions', '/solutions.php'],
    ],
    'whatsapp_context' => 'mobile',
    'cta_label' => 'Discuss Your Mobile Project',
];

require __DIR__ . '/../includes/service-page-template.php';
