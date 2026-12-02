<?php
require_once __DIR__ . '/../includes/functions.php';

$service = [
    'slug' => 'software-development',
    'title' => 'Custom Software Development Nigeria — Mart Code I.T Limited',
    'meta_description' => 'Custom software development for Nigerian businesses and institutions — built around your actual workflow, not a generic off-the-shelf tool. By Mart Code I.T Limited (RC 1333471).',
    'breadcrumb_label' => 'Custom Software',
    'badge' => 'Custom Software Development',
    'h1' => 'Software built around how your business actually works.',
    'lede' => 'When off-the-shelf tools don\'t fit your process, we build software designed specifically around your workflow.',
    'problem_heading' => 'Generic software forces you to change how you work.',
    'problem_text' => 'Many businesses adopt off-the-shelf software and then spend months working around its limitations — re-entering data across systems, using spreadsheets to fill the gaps, or simply not using features that don\'t match how their team actually operates.',
    'explanation_heading' => 'What our custom software service covers',
    'explanation' => [
        'We design and build software around your specific requirements — whether that\'s a system for managing school admissions, tracking inventory, processing payroll, or automating an internal process that currently runs on paper or spreadsheets.',
        'We start by understanding your current workflow before writing any code, so the finished system fits how your team actually works rather than forcing your team to adapt to generic software.',
    ],
    'features' => [
        ['Requirements-first design', 'We map your actual workflow before building anything.'],
        ['Role-based access', 'Different staff see and do only what\'s relevant to their role.'],
        ['Reporting & dashboards', 'See the numbers that matter to your business at a glance.'],
        ['Data migration support', 'Move existing records into the new system where practical.'],
        ['Ongoing support', 'We remain available to fix issues and adjust as your needs change.'],
        ['Scalable architecture', 'Built to grow as your organisation and data grow.'],
    ],
    'benefits' => [
        ['Fits your process', 'Software designed around your workflow, not the other way round.'],
        ['Less manual work', 'Automate the repetitive tasks currently done by hand.'],
        ['Better data', 'One system instead of scattered spreadsheets means more reliable records.'],
        ['Long-term value', 'A system that grows with your organisation instead of being outgrown.'],
    ],
    'technologies' => ['PHP', 'MySQL', 'JavaScript', 'HTML5', 'CSS3'],
    'faqs' => [
        ['How is this different from buying existing software?', 'Off-the-shelf software is built for a general audience and requires you to adapt your process to fit it. Custom software is designed specifically around how your business already operates.'],
        ['What kinds of businesses is this suited for?', 'Any organisation with a workflow that generic tools don\'t handle well — schools, clinics, retail businesses, membership organisations and internal business operations are common examples.'],
        ['Do you provide support after the software is delivered?', 'Yes, we remain available for ongoing support, fixes and adjustments as your requirements evolve.'],
        ['How do we start a custom software project?', 'We begin with a discovery conversation to understand your current process and pain points, then propose a scope and timeline before development starts.'],
    ],
    'related' => [
        ['Web Application Development', '/services/web-application-development.php'],
        ['Mobile Application Development', '/services/mobile-application-development.php'],
        ['Business Solutions', '/solutions.php'],
        ['Website Development', '/services/website-development.php'],
    ],
    'whatsapp_context' => 'software',
    'cta_label' => 'Discuss Your Software Project',
];

require __DIR__ . '/../includes/service-page-template.php';
