<?php
require_once __DIR__ . '/../includes/functions.php';

$solution = [
    'slug' => 'inventory-management',
    'title' => 'Inventory Management System Nigeria — Mart Code I.T Limited',
    'meta_description' => 'A configurable inventory management system to track stock, sales and operations across one or multiple locations. By Mart Code I.T Limited (RC 1333471).',
    'breadcrumb_label' => 'Inventory Management',
    'badge' => 'Inventory Management',
    'h1' => 'Know exactly what stock you have, and where.',
    'lede' => 'A configurable inventory system that tracks stock levels, sales and movement across one or several locations.',
    'problem_heading' => 'Manual stock tracking leads to shortages and losses.',
    'problem_text' => 'Tracking inventory through paper records or disconnected spreadsheets makes it hard to know what\'s actually in stock, easy to lose track of stock movement between locations, and difficult to spot shrinkage or errors early.',
    'solution_heading' => 'A system configured around your stock and locations',
    'solution' => [
        'We build inventory systems configured around how your business actually manages stock — whether that\'s a single store, a warehouse feeding multiple outlets, or stock tied to specific projects.',
        'The system tracks stock levels, records movement in and out, and gives you visibility into your inventory without relying on manual counts and spreadsheets.',
    ],
    'features' => [
        ['Stock tracking', 'Real-time visibility into current stock levels.'],
        ['Multi-location support', 'Track inventory across more than one site where needed.'],
        ['Stock movement records', 'A clear record of stock in, stock out and transfers.'],
        ['Low-stock alerts', 'Get notified before items run out.'],
        ['Sales integration', 'Connect stock levels to your sales activity where relevant.'],
        ['Reporting', 'Stock and movement reports without manual compilation.'],
    ],
    'benefits' => [
        ['Fewer stockouts', 'Better visibility helps you reorder before you run out.'],
        ['Reduced shrinkage', 'Clearer tracking makes discrepancies easier to spot.'],
        ['Time saved', 'Less manual counting and spreadsheet reconciliation.'],
        ['Better decisions', 'Accurate stock data supports better purchasing decisions.'],
    ],
    'implementation' => [
        ['Understand your stock flow', 'We review how stock currently moves through your business.'],
        ['Configure the system', 'Set up locations, categories and stock rules to match your operation.'],
        ['Load your current inventory', 'Enter or migrate existing stock data into the system.'],
        ['Train your team', 'Walk staff through daily stock recording and reporting.'],
        ['Launch and support', 'Go live with support as your team settles into the new process.'],
    ],
    'related' => [
        ['Payroll & HR', '/solutions/payroll-hr.php'],
        ['Business Automation', '/solutions/business-automation.php'],
        ['Custom Business Systems', '/solutions/custom-business-systems.php'],
        ['Contact Us', '/contact.php'],
    ],
    'whatsapp_context' => 'software',
    'cta_label' => 'Discuss Inventory Management',
];

require __DIR__ . '/../includes/solution-page-template.php';
