<?php
require_once __DIR__ . '/../includes/functions.php';

$solution = [
    'slug' => 'business-automation',
    'title' => 'Business Automation Solutions Nigeria — Mart Code I.T Limited',
    'meta_description' => 'Business automation systems that replace manual, repetitive processes with reliable digital workflows. By Mart Code I.T Limited (RC 1333471).',
    'breadcrumb_label' => 'Business Automation',
    'badge' => 'Business Automation',
    'h1' => 'Replace manual processes with workflows you can rely on.',
    'lede' => 'Configurable automation that takes repetitive, manual tasks off your team\'s plate and reduces the errors that come with doing them by hand.',
    'problem_heading' => 'Manual processes cost time and introduce errors.',
    'problem_text' => 'Repetitive tasks handled manually — data entry, approvals, notifications, record updates — take up staff time that could go toward more valuable work, and every manual step is a chance for a mistake or a missed record.',
    'solution_heading' => 'Automation built around your actual process',
    'solution' => [
        'We map your current manual process step by step, then design a digital workflow that automates the repetitive parts — while keeping human review wherever judgement genuinely matters.',
        'This might mean automating approvals, routing information between departments, generating reports automatically, or replacing spreadsheet-based tracking with a proper system.',
    ],
    'features' => [
        ['Workflow mapping', 'We document your current process before automating it.'],
        ['Automated notifications', 'Relevant staff are alerted when action is needed.'],
        ['Approval routing', 'Requests move through the right people automatically.'],
        ['Automated reporting', 'Reports generated on schedule instead of compiled by hand.'],
        ['Audit trail', 'A clear record of who did what, and when.'],
        ['Configurable rules', 'Automation logic matched to how your business actually decides things.'],
    ],
    'benefits' => [
        ['Time saved', 'Staff spend less time on repetitive manual tasks.'],
        ['Fewer errors', 'Automated steps remove common sources of manual mistakes.'],
        ['Better visibility', 'See where a request or task stands at any point.'],
        ['Consistent process', 'The same process runs the same way every time.'],
    ],
    'implementation' => [
        ['Map the current process', 'We document each manual step and where time is lost.'],
        ['Design the workflow', 'Define what gets automated and where human review stays.'],
        ['Build and configure', 'Develop the automation rules and interface for your team.'],
        ['Test with real cases', 'Run real scenarios before rolling out fully.'],
        ['Launch and refine', 'Go live and adjust based on how your team actually uses it.'],
    ],
    'related' => [
        ['Custom Business Systems', '/solutions/custom-business-systems.php'],
        ['Internal Business Portals', '/solutions/crm-systems.php'],
        ['Custom Software', '/services/software-development.php'],
        ['Contact Us', '/contact.php'],
    ],
    'whatsapp_context' => 'software',
    'cta_label' => 'Discuss Business Automation',
];

require __DIR__ . '/../includes/solution-page-template.php';
