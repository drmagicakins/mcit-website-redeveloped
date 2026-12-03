<?php
require_once __DIR__ . '/../includes/functions.php';

$solution = [
    'slug' => 'school-management',
    'title' => 'School Management System Nigeria — Mart Code I.T Limited',
    'meta_description' => 'A configurable school management system for Nigerian schools — admissions, results and administration in one place. By Mart Code I.T Limited (RC 1333471).',
    'breadcrumb_label' => 'School Management',
    'badge' => 'School Management',
    'h1' => 'Run admissions, results and administration from one system.',
    'lede' => 'A configurable school management platform built around how your school actually operates — from admissions to results processing.',
    'problem_heading' => 'School administration scattered across paper and spreadsheets slows everyone down.',
    'problem_text' => 'Many schools manage admissions, student records, results and communication with parents through a mix of paper files, spreadsheets and manual processes — which makes it harder to track information and easy for records to go missing or fall out of date.',
    'solution_heading' => 'A system configured around your school',
    'solution' => [
        'We build school management systems configured around your school\'s specific structure — classes, terms, subjects, and how you currently handle admissions and results — rather than forcing your school into a rigid, one-size-fits-all system.',
        'Depending on your school\'s needs, this can include an admissions portal, student record management, results processing, and communication tools for parents and staff.',
    ],
    'features' => [
        ['Admissions portal', 'Manage enrolment enquiries and applications online.'],
        ['Student records', 'Centralised records instead of scattered paper files.'],
        ['Results processing', 'Structured entry and processing of student results by term.'],
        ['Staff accounts', 'Role-based access for administrators, teachers and staff.'],
        ['Parent communication', 'A more organised way to share updates with parents.'],
        ['Configurable structure', 'Set up around your school\'s classes, terms and subjects.'],
    ],
    'benefits' => [
        ['Less administrative work', 'Reduce time spent on manual, repetitive record-keeping.'],
        ['Fewer lost records', 'Centralised data instead of files scattered across departments.'],
        ['Faster results turnaround', 'Structured processing speeds up releasing results to parents.'],
        ['Professional parent experience', 'A more organised admissions and communication process.'],
    ],
    'implementation' => [
        ['Understand your school', 'We review your current admissions, records and results process.'],
        ['Configure the system', 'Classes, terms, subjects and user roles set up to match your school.'],
        ['Migrate existing records', 'Move relevant existing data into the new system where practical.'],
        ['Train your staff', 'Walk your administrators and teachers through daily use.'],
        ['Launch and support', 'Go live with ongoing support as your school settles into the system.'],
    ],
    'related' => [
        ['Business Automation', '/solutions/business-automation.php'],
        ['Custom Business Systems', '/solutions/custom-business-systems.php'],
        ['Website Development', '/services/website-development.php'],
        ['Contact Us', '/contact.php'],
    ],
    'whatsapp_context' => 'software',
    'cta_label' => 'Discuss a School System',
];

require __DIR__ . '/../includes/solution-page-template.php';

// This is a solution page, not a service page — clear any service data so
// the directory-aware header always picks the Solutions trail.
unset($service);
