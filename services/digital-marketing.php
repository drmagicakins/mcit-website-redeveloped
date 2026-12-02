<?php
require_once __DIR__ . '/../includes/functions.php';

$service = [
    'slug' => 'digital-marketing',
    'title' => 'Digital Marketing Lagos — Mart Code I.T Limited',
    'meta_description' => 'Digital marketing services for Nigerian businesses looking to build visibility and reach customers online. By Mart Code I.T Limited (RC 1333471).',
    'breadcrumb_label' => 'Digital Marketing',
    'badge' => 'Digital Marketing',
    'h1' => 'Get found by the customers already searching for you.',
    'lede' => 'A well-built website only works if people can find it — our digital marketing support helps put it in front of the right audience.',
    'problem_heading' => 'A great website with no visitors doesn\'t generate business.',
    'problem_text' => 'Many businesses invest in a website and stop there, assuming customers will simply find it. Without a plan to build visibility, even a well-designed site can sit unseen.',
    'explanation_heading' => 'What our digital marketing service covers',
    'explanation' => [
        'We help businesses build online visibility through a combination of search engine optimisation, online advertising and structured content — matched to what makes sense for your budget and goals.',
        'This is scoped per business rather than sold as one fixed package, since a school\'s marketing needs differ from a retail business\'s.',
    ],
    'features' => [
        ['Search engine optimisation', 'Structuring your site and content to rank for relevant searches.'],
        ['Online advertising support', 'Setting up and managing ad campaigns where appropriate.'],
        ['Content planning', 'Helping shape website and blog content around what customers search for.'],
        ['Performance tracking', 'Monitoring what\'s working so budget goes where it performs.'],
        ['Social media coordination', 'Working alongside our social media management service where needed.'],
        ['Ongoing optimisation', 'Adjusting strategy based on real results, not guesswork.'],
    ],
    'benefits' => [
        ['More qualified visitors', 'Reach people already searching for what you offer.'],
        ['Better return on your website', 'Marketing turns a built website into an active source of enquiries.'],
        ['Data-informed decisions', 'Track what\'s actually working rather than assuming.'],
        ['Scoped to your budget', 'A plan matched to what your business can realistically commit.'],
    ],
    'faqs' => [
        ['Do I need a new website before starting digital marketing?', 'Not necessarily, but marketing works best when it points to a site that\'s ready to convert visitors — we\'ll assess your current site as part of planning.'],
        ['How long before I see results?', 'SEO typically takes longer to show results than paid advertising. We\'ll set realistic expectations based on your specific goals and starting point.'],
        ['Do you manage social media as part of this service?', 'Social media management is offered as a related service — we can coordinate both together if needed.'],
        ['How is pricing determined for digital marketing?', 'It\'s scoped per business based on goals, channels and effort required — request a quote and we\'ll discuss what fits your budget.'],
    ],
    'related' => [
        ['Social Media Management', '/services/social-media-management.php'],
        ['Media & Creative', '/services/media-and-creative.php'],
        ['Website Development', '/services/website-development.php'],
        ['Contact Us', '/contact.php'],
    ],
    'whatsapp_context' => 'general',
    'cta_label' => 'Discuss Digital Marketing',
];

require __DIR__ . '/../includes/service-page-template.php';
