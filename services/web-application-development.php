<?php
require_once __DIR__ . '/../includes/functions.php';

$service = [
    'slug' => 'web-application-development',
    'title' => 'Web Application Development Nigeria — Mart Code I.T Limited',
    'meta_description' => 'Scalable, browser-based web application development for Nigerian businesses and institutions. By Mart Code I.T Limited (RC 1333471).',
    'breadcrumb_label' => 'Web Application Development',
    'badge' => 'Web Application Development',
    'h1' => 'Browser-based applications built for real workloads.',
    'lede' => 'When a static website isn\'t enough, we build interactive, browser-based applications your team and customers can rely on.',
    'problem_heading' => 'A website can\'t handle everything a growing business needs.',
    'problem_text' => 'Booking systems, customer portals, internal dashboards and multi-user tools all need more than a standard website — they need an application with logins, permissions and data that updates in real time.',
    'explanation_heading' => 'What our web application service covers',
    'explanation' => [
        'We build web applications that run in the browser — no installation required — covering everything from customer-facing portals and booking systems to internal dashboards used by your team.',
        'Applications are built with proper user authentication, role-based permissions, and a database structure designed to handle your actual data volumes as your organisation grows.',
    ],
    'features' => [
        ['User authentication', 'Secure logins with role-based access for different user types.'],
        ['Real-time data', 'Information stays current across every user session.'],
        ['Custom dashboards', 'See the data that matters most to your role or department.'],
        ['Database-backed', 'Structured MySQL databases built for your actual data.'],
        ['Cross-device access', 'Works in the browser on desktop, tablet and mobile.'],
        ['Secure by design', 'Input validation, escaping and access control built in from the start.'],
    ],
    'benefits' => [
        ['No installation needed', 'Users access it through any browser — nothing to download.'],
        ['Centralised data', 'Everyone works from the same up-to-date information.'],
        ['Scales with you', 'Built to handle growing users and data over time.'],
        ['Accessible anywhere', 'Staff and customers can use it from any device with internet access.'],
    ],
    'technologies' => ['PHP', 'MySQL', 'JavaScript', 'HTML5', 'CSS3'],
    'faqs' => [
        ['What\'s the difference between a website and a web application?', 'A website mainly presents information. A web application lets users log in, interact with data, and perform tasks — like booking a service, managing records or viewing a personalised dashboard.'],
        ['Can a web application work on mobile phones?', 'Yes — we build web applications to work properly across desktop, tablet and mobile browsers.'],
        ['How many users can a web application support?', 'This depends on the hosting and database architecture, which we design around your expected usage. We can discuss your expected user numbers during planning.'],
        ['Do you maintain the application after launch?', 'Yes, ongoing support and updates are available after your application goes live.'],
    ],
    'related' => [
        ['Custom Software', '/services/software-development.php'],
        ['Mobile Application Development', '/services/mobile-application-development.php'],
        ['Web Hosting', '/services/web-hosting.php'],
        ['Business Solutions', '/solutions.php'],
    ],
    'whatsapp_context' => 'webapp',
    'cta_label' => 'Discuss Your Web Application',
];

require __DIR__ . '/../includes/service-page-template.php';
