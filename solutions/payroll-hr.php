<?php
require_once __DIR__ . '/../includes/functions.php';

$solution = [
    'slug' => 'payroll-hr',
    'title' => 'Payroll & HR System Nigeria — Mart Code I.T Limited',
    'meta_description' => 'A configurable payroll and staff management system for growing Nigerian businesses and institutions. By Mart Code I.T Limited (RC 1333471).',
    'breadcrumb_label' => 'Payroll & HR',
    'badge' => 'Payroll & HR',
    'h1' => 'Structured payroll and staff management as your team grows.',
    'lede' => 'A configurable payroll and HR system that keeps staff records, salary processing and leave tracking organised in one place.',
    'problem_heading' => 'Spreadsheet-based payroll doesn\'t scale with your team.',
    'problem_text' => 'Payroll and staff records managed through spreadsheets become harder to maintain as a team grows — deductions, allowances, leave balances and staff records all need to stay accurate and consistent every pay cycle.',
    'solution_heading' => 'A system configured around your pay structure',
    'solution' => [
        'We build payroll and HR systems configured around your organisation\'s actual pay structure — salary grades, allowances, deductions and leave policies — rather than a rigid template that doesn\'t match how you actually pay staff.',
        'The system centralises staff records alongside payroll processing, so HR and finance are working from the same up-to-date information.',
    ],
    'features' => [
        ['Staff records', 'Centralised employee information in one system.'],
        ['Configurable pay structure', 'Set up around your salary grades, allowances and deductions.'],
        ['Leave tracking', 'Record and track staff leave balances and requests.'],
        ['Payslip generation', 'Generate structured payslips each pay cycle.'],
        ['Role-based access', 'HR, finance and management see what\'s relevant to their role.'],
        ['Reporting', 'Payroll and staffing reports without manual compilation.'],
    ],
    'benefits' => [
        ['Fewer payroll errors', 'A consistent, structured process reduces manual mistakes.'],
        ['Time saved each cycle', 'Less manual work compiling payroll every month.'],
        ['Better record-keeping', 'Staff data stays organised as your team grows.'],
        ['Clearer reporting', 'HR and finance can pull reports without manual spreadsheet work.'],
    ],
    'implementation' => [
        ['Understand your pay structure', 'We review your salary grades, allowances and deductions.'],
        ['Configure the system', 'Set up pay rules, leave policies and user roles to match your organisation.'],
        ['Migrate staff records', 'Move existing employee data into the new system.'],
        ['Run a parallel cycle', 'Test the system alongside your current process before full switch-over.'],
        ['Launch and support', 'Go live with support available as your team adapts.'],
    ],
    'related' => [
        ['Business Automation', '/solutions/business-automation.php'],
        ['Inventory Management', '/solutions/inventory-management.php'],
        ['Custom Business Systems', '/solutions/custom-business-systems.php'],
        ['Contact Us', '/contact.php'],
    ],
    'whatsapp_context' => 'software',
    'cta_label' => 'Discuss Payroll & HR',
];

require __DIR__ . '/../includes/solution-page-template.php';
