<?php
require_once __DIR__ . '/../includes/functions.php';

$solution = [
    'slug' => 'crm-systems',
    'title' => 'CRM & Internal Business Portal Nigeria — Mart Code I.T Limited',
    'meta_description' => 'A configurable CRM and internal business portal to manage customer relationships and internal operations in one place. By Mart Code I.T Limited (RC 1333471).',
    'breadcrumb_label' => 'CRM & Internal Portals',
    'badge' => 'CRM & Internal Portals',
    'h1' => 'Keep customer relationships and internal operations organised.',
    'lede' => 'A configurable CRM and internal portal that gives your team one place to track customers, leads and day-to-day operations.',
    'problem_heading' => 'Customer information scattered across phones, notebooks and chats gets lost.',
    'problem_text' => 'When customer details, enquiries and follow-ups live across someone\'s phone contacts, notebooks and chat threads, it\'s easy to lose track of leads, forget follow-ups, and lose institutional knowledge when a staff member leaves.',
    'solution_heading' => 'A portal configured around your team\'s operations',
    'solution' => [
        'We build CRM and internal portal systems configured around how your team actually manages customers and internal tasks — tracking leads, recording customer interactions, and giving staff a shared view of what\'s happening.',
        'For internal operations beyond customer management, the same portal approach can extend to internal request tracking, document access and team communication.',
    ],
    'features' => [
        ['Customer records', 'A shared, centralised view of customer and lead information.'],
        ['Lead & follow-up tracking', 'Nothing falls through the cracks between staff.'],
        ['Interaction history', 'See past communication with any customer at a glance.'],
        ['Role-based access', 'Staff see the information relevant to their role.'],
        ['Internal request tracking', 'Extend the same portal to internal tasks and approvals.'],
        ['Reporting', 'Visibility into leads, conversions and team activity.'],
    ],
    'benefits' => [
        ['No lost leads', 'Follow-ups are tracked instead of relying on memory.'],
        ['Institutional knowledge stays', 'Customer history remains even if a staff member leaves.'],
        ['Better teamwork', 'Shared visibility instead of siloed personal records.'],
        ['More organised operations', 'One system for both customer and internal tracking.'],
    ],
    'implementation' => [
        ['Understand your process', 'We review how your team currently tracks customers and tasks.'],
        ['Configure the portal', 'Set up fields, stages and roles to match your workflow.'],
        ['Migrate existing data', 'Bring in existing customer records where practical.'],
        ['Train your team', 'Walk staff through daily use of the new portal.'],
        ['Launch and support', 'Go live with ongoing support as adoption grows.'],
    ],
    'related' => [
        ['Business Automation', '/solutions/business-automation.php'],
        ['Custom Business Systems', '/solutions/custom-business-systems.php'],
        ['Web Application Development', '/services/web-application-development.php'],
        ['Contact Us', '/contact.php'],
    ],
    'whatsapp_context' => 'software',
    'cta_label' => 'Discuss a CRM or Portal',
];

require __DIR__ . '/../includes/solution-page-template.php';
