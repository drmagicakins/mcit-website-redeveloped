<?php
/**
 * MCIT Client Area — development/demo seeder.
 * ---------------------------------------------------------------------
 * Creates a realistic example account so the whole portal can be
 * reviewed locally:
 *
 *   Email:    mathew@laradayschool.ng
 *   Password: McitPortal#2026
 *
 * It also seeds the service catalogue (categories + plans), knowledge
 * base articles and default settings. Safe to re-run: core rows are
 * looked up by their natural key and skipped when already present.
 *
 * Do NOT run this against a production database with real customers.
 */

declare(strict_types=1);

require_once dirname(__DIR__) . '/app/bootstrap.php';

use App\Core\Database;

$pdo = Database::pdo();
$now = date('Y-m-d H:i:s');

function seed_insert(PDO $pdo, string $table, array $data): int
{
    $cols = array_keys($data);
    $qt   = DB_DRIVER === 'sqlite' ? '"%s"' : '`%s`';
    $sql  = sprintf(
        'INSERT INTO %s (%s) VALUES (%s)',
        sprintf($qt, $table),
        implode(', ', array_map(static fn ($c) => sprintf($qt, $c), $cols)),
        implode(', ', array_map(static fn ($c) => ':' . $c, $cols))
    );
    $stmt = $pdo->prepare($sql);
    foreach ($data as $k => $v) {
        $stmt->bindValue(':' . $k, $v, $v === null ? PDO::PARAM_NULL : (is_int($v) ? PDO::PARAM_INT : PDO::PARAM_STR));
    }
    $stmt->execute();
    return (int) $pdo->lastInsertId();
}

function seed_one(PDO $pdo, string $sql, array $params = []): ?array
{
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return $row === false ? null : $row;
}

echo 'Seeding MCIT Client Area demo data...' . PHP_EOL;

// ---------------------------------------------------------------
// Settings
// ---------------------------------------------------------------
$defaults = [
    'support.delivery_locations' => json_encode(['Lagos', 'Abuja', 'Port Harcourt', 'Ibadan', 'Others']),
    'support.ticket_sla_hours'   => '24',
    'support.ticket_sla_note'    => 'Expected response within 24 business hours.',
    'billing.currency'           => 'NGN',
    'billing.tax_percent'        => '0',
    'branding.tagline'           => 'Technology • Innovation • Growth',
    'security.session_hint'      => 'We never ask for your password by email or phone.',
    'terms.url'                  => '/legal/terms',
    'privacy.url'                => '/legal/privacy',
    'refund.url'                 => '/legal/refund',
    'service_agreement.url'      => '/legal/service-agreement',
];
foreach ($defaults as $key => $value) {
    $exists = seed_one($pdo, 'SELECT id FROM settings WHERE setting_key = ?', [$key]);
    if (!$exists) {
        seed_insert($pdo, 'settings', [
            'setting_key'   => $key,
            'setting_value' => $value,
            'setting_group' => explode('.', $key)[0],
            'updated_at'    => $now,
        ]);
    }
}

// ---------------------------------------------------------------
// Service categories & plans
// ---------------------------------------------------------------
$categories = [
    ['Website Development', 'website-development', 'Websites, landing pages and corporate web presence.', 'globe', 1],
    ['Web Application', 'web-application', 'Custom web applications and business portals.', 'window', 2],
    ['Software', 'software', 'Desktop, enterprise and custom business software.', 'code', 3],
    ['Hosting', 'hosting', 'Managed web hosting and cloud servers.', 'server', 4],
    ['Domain', 'domain', 'Domain registration and management.', 'link', 5],
    ['Email', 'email', 'Business email hosting and mailbox management.', 'mail', 6],
    ['Digital Marketing', 'digital-marketing', 'SEO, social media and paid growth campaigns.', 'chart', 7],
    ['Cyber Security', 'cyber-security', 'Security audits, hardening and monitoring.', 'shield', 8],
    ['IT Training', 'it-training', 'Corporate IT and developer training.', 'book', 9],
    ['Graphics & Media', 'graphics-media', 'Brand identity, graphics and media production.', 'image', 10],
];

$categoryIds = [];
foreach ($categories as [$name, $slug, $desc, $icon, $order]) {
    $row = seed_one($pdo, 'SELECT id FROM service_categories WHERE slug = ?', [$slug]);
    if ($row) {
        $categoryIds[$slug] = (int) $row['id'];
        continue;
    }
    $categoryIds[$slug] = seed_insert($pdo, 'service_categories', [
        'name' => $name, 'slug' => $slug, 'description' => $desc, 'icon' => $icon,
        'sort_order' => $order, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now,
    ]);
}

$plans = [
    ['website-development', 'Corporate Website', 'corporate-website', '5–8 page corporate website with CMS, responsive design and basic SEO.', 875000, 'one_time', 0],
    ['website-development', 'School Website', 'school-website', 'School website with admissions, gallery, news and contact management.', 650000, 'one_time', 0],
    ['web-application', 'Custom Web Application', 'custom-web-application', 'Requirement-specific web application developed to your workflow.', 1850000, 'one_time', 0],
    ['software', 'Custom Business Software', 'custom-business-software', 'Tailored business software, integrations and automation.', 2750000, 'one_time', 0],
    ['hosting', 'Corporate Hosting', 'corporate-hosting', '15GB SSD storage, 80 email accounts, free SSL, daily backups.', 135000, 'yearly', 1],
    ['hosting', 'Starter Hosting', 'starter-hosting', '5GB SSD storage, 10 email accounts, free SSL.', 65000, 'yearly', 1],
    ['domain', '.com Domain Registration', 'com-domain', 'One-year registration or renewal of a .com domain.', 18000, 'yearly', 1],
    ['domain', 'SSL Certificate', 'ssl-certificate', 'Annual SSL certificate, installed and monitored.', 45000, 'yearly', 1],
    ['email', 'Business Email', 'business-email', 'Business email accounts on your domain, 5GB per mailbox.', 24000, 'yearly', 1],
    ['digital-marketing', 'Social Media Management', 'social-media-management', 'Monthly social media content, scheduling and reporting.', 85000, 'monthly', 0],
    ['cyber-security', 'Security Audit', 'security-audit', 'Vulnerability assessment and security hardening report.', 350000, 'one_time', 0],
    ['graphics-media', 'Brand Identity', 'brand-identity', 'Logo, colour system, typography and brand guidelines.', 250000, 'one_time', 0],
];

$planIds = [];
foreach ($plans as [$cat, $name, $slug, $desc, $price, $cycle, $manual]) {
    $row = seed_one($pdo, 'SELECT id FROM service_plans WHERE slug = ?', [$slug]);
    if ($row) {
        $planIds[$slug] = (int) $row['id'];
        continue;
    }
    $planIds[$slug] = seed_insert($pdo, 'service_plans', [
        'category_id' => $categoryIds[$cat],
        'name'        => $name,
        'slug'        => $slug,
        'description' => $desc,
        'price'       => $price,
        'billing_cycle' => $cycle,
        'features'    => json_encode([]),
        'is_active'   => 1,
        'requires_manual_provisioning' => $manual,
        'sort_order'  => 0,
        'created_at'  => $now,
        'updated_at'  => $now,
    ]);
}

// ---------------------------------------------------------------
// Knowledge base
// ---------------------------------------------------------------
$articles = [
    ['How do I open a support ticket?', 'how-to-open-support-ticket', 'support', 'Step by step guidance on creating a support ticket for your services.'],
    ['What is a hosting renewal?', 'what-is-hosting-renewal', 'hosting', 'A hosting renewal extends your website hosting for another billing period.'],
    ['How do I renew my domain?', 'how-to-renew-domain', 'domains', 'Your domain must be renewed before its expiry date to avoid downtime.'],
    ['How does invoice payment work?', 'how-invoice-payment-works', 'billing', 'Understand invoices, payment methods, and receipts.'],
    ['How do I change my password?', 'how-to-change-password', 'account', 'Update your password and secure your account.'],
    ['Uploading project files', 'uploading-project-files', 'projects', 'Which files you can share on a project and their limits.'],
    ['Protecting your account with 2FA', 'protecting-account-2fa', 'account', 'Enable two-factor authentication with an authenticator app.'],
    ['Understanding project statuses', 'understanding-project-statuses', 'projects', 'What each project stage and status means for delivery.'],
];
foreach ($articles as [$title, $slug, $cat, $excerpt]) {
    $exists = seed_one($pdo, 'SELECT id FROM knowledge_articles WHERE slug = ?', [$slug]);
    if ($exists) {
        continue;
    }
    seed_insert($pdo, 'knowledge_articles', [
        'title' => $title, 'slug' => $slug, 'category' => $cat,
        'excerpt' => $excerpt,
        'body' => '<p>' . htmlspecialchars($excerpt, ENT_QUOTES, 'UTF-8') . '</p><p>Detailed guidance will be maintained by the MCIT support team. If you need more help, contact support from your dashboard.</p>',
        'is_published' => 1, 'view_count' => 0, 'created_at' => $now, 'updated_at' => $now,
    ]);
}

// ---------------------------------------------------------------
// Demo customer
// ---------------------------------------------------------------
$email = 'mathew@laradayschool.ng';
$user  = seed_one($pdo, 'SELECT * FROM users WHERE email = ?', [$email]);

if (!$user) {
    $userId = seed_insert($pdo, 'users', [
        'first_name'        => 'Mathew',
        'last_name'         => 'Akinyemi',
        'email'             => $email,
        'phone'             => '08099554484',
        'password_hash'     => password_hash('McitPortal#2026', PASSWORD_DEFAULT),
        'status'            => 'active',
        'email_verified_at' => $now,
        'last_login_at'     => date('Y-m-d H:i:s', time() - 7200),
        'last_login_ip'     => '105.112.10.24',
        'failed_login_count' => 0,
        'must_change_password' => 0,
        'locale'            => 'en',
        'timezone'          => 'Africa/Lagos',
        'created_at'        => date('Y-m-d H:i:s', strtotime('-8 months')),
        'updated_at'        => $now,
    ]);
} else {
    $userId = (int) $user['id'];
}

$profile = seed_one($pdo, 'SELECT id FROM customer_profiles WHERE user_id = ?', [$userId]);
if (!$profile) {
    seed_insert($pdo, 'customer_profiles', [
        'user_id'        => $userId,
        'customer_code'  => 'CUS-1001',
        'company_name'   => 'Lara Day School',
        'company_website' => 'https://laradayschool.ng',
        'business_address' => '12 Ogudu Road, Ikeja, Lagos',
        'industry'       => 'Education',
        'country'        => 'Nigeria',
        'state'          => 'Lagos',
        'city'           => 'Lagos',
        'onboarding_step' => 4,
        'onboarding_completed_at' => $now,
        'tour_completed' => 0,
        'created_at'     => $now,
        'updated_at'     => $now,
    ]);
}

// Notification preferences & roles
if (!seed_one($pdo, 'SELECT id FROM notification_preferences WHERE user_id = ?', [$userId])) {
    seed_insert($pdo, 'notification_preferences', [
        'user_id' => $userId,
        'email_invoices' => 1, 'email_payments' => 1, 'email_projects' => 1,
        'email_support' => 1, 'email_domain_renewals' => 1, 'email_hosting_renewals' => 1,
        'email_security_alerts' => 1, 'created_at' => $now, 'updated_at' => $now,
    ]);
}

foreach ([['Customer', 'customer', 'Portal customer'], ['Administrator', 'administrator', 'MCIT staff (admin app)']] as [$rn, $rs, $rd]) {
    if (!seed_one($pdo, 'SELECT id FROM roles WHERE slug = ?', [$rs])) {
        seed_insert($pdo, 'roles', ['name' => $rn, 'slug' => $rs, 'description' => $rd, 'created_at' => $now, 'updated_at' => $now]);
    }
}
$customerRole = seed_one($pdo, 'SELECT id FROM roles WHERE slug = ?', ['customer']);
if ($customerRole && !seed_one($pdo, 'SELECT id FROM user_roles WHERE user_id = ? AND role_id = ?', [$userId, $customerRole['id']])) {
    seed_insert($pdo, 'user_roles', ['user_id' => $userId, 'role_id' => (int) $customerRole['id'], 'created_at' => $now]);
}

// Only seed the customer's business data once.
$already = seed_one($pdo, 'SELECT id FROM customer_services WHERE user_id = ? LIMIT 1', [$userId]);
if ($already) {
    echo 'Demo customer already seeded — skipping business data.' . PHP_EOL;
    echo 'Done.' . PHP_EOL;
    return;
}

// ---------------------------------------------------------------
// Customer services
// ---------------------------------------------------------------
$services = [
    ['Website Development', 'website_development', $planIds['school-website'], 'active', $now, null, null, 'one_time'],
    ['Hosting Renewal', 'hosting', $planIds['corporate-hosting'], 'active', $now, null, null, 'yearly'],
    ['SSL Certificate', 'cyber_security', $planIds['ssl-certificate'], 'active', $now, null, null, 'yearly'],
    ['Domain', 'domain', $planIds['com-domain'], 'active', $now, null, null, 'yearly'],
    ['Business Email', 'email', $planIds['business-email'], 'active', $now, null, null, 'yearly'],
];
$serviceIds = [];
foreach ($services as $i => [$name, $type, $planId, $status, $started, $expires, $renews, $cycle]) {
    $serviceIds[$type] = seed_insert($pdo, 'customer_services', [
        'user_id' => $userId, 'plan_id' => $planId,
        'service_code' => 'SVC-' . (2001 + $i),
        'name' => $name, 'service_type' => $type,
        'status' => $status,
        'started_at' => date('Y-m-d H:i:s', strtotime('-6 months')),
        'renews_at' => date('Y-m-d H:i:s', strtotime($type === 'hosting' ? '+18 days' : '+6 months')),
        'expires_at' => null,
        'amount' => 135000,
        'billing_cycle' => $cycle,
        'auto_renew' => 1,
        'created_at' => $now, 'updated_at' => $now,
    ]);
}

// ---------------------------------------------------------------
// Projects
// ---------------------------------------------------------------
$projectId = seed_insert($pdo, 'projects', [
    'user_id' => $userId, 'project_code' => 'PRJ-2026-0045',
    'name' => 'Lara Day School Website', 'service_type' => 'Website Development',
    'status' => 'testing', 'progress' => 85,
    'description' => 'A modern, mobile-first school website with admissions, gallery and news.',
    'started_at' => date('Y-m-d H:i:s', strtotime('-6 weeks')),
    'deadline_at' => date('Y-m-d H:i:s', strtotime('+12 days')),
    'last_update_at' => date('Y-m-d H:i:s', strtotime('-2 hours')),
    'created_at' => $now, 'updated_at' => $now,
]);

$stages = [
    ['Project Request', 'completed'], ['Requirements', 'completed'], ['Design', 'completed'],
    ['Development', 'completed'], ['Testing', 'in_progress'], ['Client Approval', 'pending'],
    ['Deployment', 'pending'], ['Completed', 'pending'],
];
foreach ($stages as $i => [$sname, $sstatus]) {
    seed_insert($pdo, 'project_stages', [
        'project_id' => $projectId, 'name' => $sname, 'status' => $sstatus,
        'sort_order' => $i,
        'started_at' => $sstatus !== 'pending' ? date('Y-m-d H:i:s', strtotime('-' . (6 - $i) . ' weeks')) : null,
        'completed_at' => $sstatus === 'completed' ? date('Y-m-d H:i:s', strtotime('-' . (5 - $i) . ' weeks')) : null,
        'created_at' => $now, 'updated_at' => $now,
    ]);
}

seed_insert($pdo, 'project_updates', [
    'project_id' => $projectId, 'user_id' => null, 'title' => 'Testing phase has started',
    'body' => 'We are now testing the admissions workflow and mobile navigation. No action required from you at this stage.',
    'type' => 'status_change', 'is_customer_visible' => 1, 'created_at' => $now, 'updated_at' => $now,
]);
seed_insert($pdo, 'project_updates', [
    'project_id' => $projectId, 'user_id' => null, 'title' => 'Homepage approved',
    'body' => 'The homepage design you approved is now implemented.',
    'type' => 'update', 'is_customer_visible' => 1,
    'created_at' => date('Y-m-d H:i:s', strtotime('-10 days')), 'updated_at' => date('Y-m-d H:i:s', strtotime('-10 days')),
]);
seed_insert($pdo, 'project_messages', [
    'project_id' => $projectId, 'user_id' => null, 'author_role' => 'admin',
    'body' => 'Good afternoon Mathew. Testing is in progress and we expect to share a preview link before Friday.',
    'created_at' => date('Y-m-d H:i:s', strtotime('-2 days')),
]);
seed_insert($pdo, 'project_messages', [
    'project_id' => $projectId, 'user_id' => $userId, 'author_role' => 'customer',
    'body' => 'Thank you, we are looking forward to it.',
    'created_at' => date('Y-m-d H:i:s', strtotime('-1 day')),
]);

$project2 = seed_insert($pdo, 'projects', [
    'user_id' => $userId, 'project_code' => 'PRJ-2026-0052',
    'name' => 'School Management Portal Phase 2', 'service_type' => 'Web Application',
    'status' => 'planning', 'progress' => 20,
    'description' => 'Parent portal with results, fees and attendance.',
    'started_at' => date('Y-m-d H:i:s', strtotime('-1 week')),
    'deadline_at' => date('Y-m-d H:i:s', strtotime('+3 months')),
    'last_update_at' => date('Y-m-d H:i:s', strtotime('-3 days')),
    'created_at' => $now, 'updated_at' => $now,
]);
seed_insert($pdo, 'project_stages', ['project_id' => $project2, 'name' => 'Requirements', 'status' => 'in_progress', 'sort_order' => 0, 'created_at' => $now, 'updated_at' => $now]);
seed_insert($pdo, 'project_stages', ['project_id' => $project2, 'name' => 'Design', 'status' => 'pending', 'sort_order' => 1, 'created_at' => $now, 'updated_at' => $now]);

// ---------------------------------------------------------------
// Invoices & payments
// ---------------------------------------------------------------
$invoices = [
    ['INV-2026-00125', 'Website Development', 'paid', 285000, 285000, '-90 days', '-80 days', '+2 days'],
    ['INV-2026-00141', 'Hosting Renewal', 'pending', 135000, 0, '-5 days', null, '+7 days'],
    ['INV-2026-00152', 'SSL Certificate', 'overdue', 45000, 0, '-25 days', null, '-10 days'],
];
$invoiceIds = [];
foreach ($invoices as [$num, $desc, $status, $total, $paid, $issued, $paidAt, $due]) {
    $invoiceIds[$num] = seed_insert($pdo, 'invoices', [
        'user_id' => $userId, 'invoice_number' => $num, 'description' => $desc, 'status' => $status,
        'subtotal' => $total, 'discount' => 0, 'tax' => 0, 'total' => $total, 'amount_paid' => $paid,
        'issued_at' => date('Y-m-d H:i:s', strtotime($issued)),
        'due_at' => date('Y-m-d H:i:s', strtotime($due)),
        'paid_at' => $paidAt ? date('Y-m-d H:i:s', strtotime($paidAt)) : null,
        'customer_name' => 'Lara Day School',
        'customer_email' => $email,
        'customer_address' => '12 Ogudu Road, Ikeja, Lagos',
        'created_at' => date('Y-m-d H:i:s', strtotime($issued)), 'updated_at' => $now,
    ]);
    seed_insert($pdo, 'invoice_items', [
        'invoice_id' => $invoiceIds[$num], 'description' => $desc, 'quantity' => 1,
        'unit_price' => $total, 'line_total' => $total, 'sort_order' => 0,
    ]);
}

seed_insert($pdo, 'payments', [
    'user_id' => $userId, 'invoice_id' => $invoiceIds['INV-2026-00125'],
    'reference' => 'MCIT-PAY-20260101', 'gateway' => 'paystack', 'gateway_reference' => 'PSK_18450',
    'method' => 'Card', 'amount' => 285000, 'currency' => 'NGN', 'status' => 'successful',
    'paid_at' => date('Y-m-d H:i:s', strtotime('-80 days')), 'created_at' => $now, 'updated_at' => $now,
]);
seed_insert($pdo, 'payments', [
    'user_id' => $userId, 'invoice_id' => null,
    'reference' => 'MCIT-PAY-20260214', 'gateway' => 'paystack', 'gateway_reference' => 'PSK_19002',
    'method' => 'Bank Transfer', 'amount' => 18000, 'currency' => 'NGN', 'status' => 'successful',
    'paid_at' => date('Y-m-d H:i:s', strtotime('-20 days')), 'created_at' => $now, 'updated_at' => $now,
]);

// ---------------------------------------------------------------
// Domains, hosting, email
// ---------------------------------------------------------------
$domainId = seed_insert($pdo, 'domains', [
    'user_id' => $userId, 'domain_name' => 'laradayschool.ng', 'status' => 'active', 'auto_renew' => 1,
    'registered_at' => date('Y-m-d H:i:s', strtotime('-8 months')),
    'expires_at' => date('Y-m-d H:i:s', strtotime('+4 months')),
    'registrar' => 'MCIT Registrar', 'nameservers' => json_encode(['ns1.mcitdns.com', 'ns2.mcitdns.com']),
    'ssl_status' => 'active', 'ssl_expires_at' => date('Y-m-d H:i:s', strtotime('+8 months')),
    'provider_ref' => 'dom_101', 'created_at' => $now, 'updated_at' => $now,
]);
seed_insert($pdo, 'domains', [
    'user_id' => $userId, 'domain_name' => 'thisismee.net', 'status' => 'active', 'auto_renew' => 1,
    'registered_at' => date('Y-m-d H:i:s', strtotime('-2 months')),
    'expires_at' => date('Y-m-d H:i:s', strtotime('+10 months')),
    'registrar' => 'MCIT Registrar', 'nameservers' => json_encode(['ns1.mcitdns.com', 'ns2.mcitdns.com']),
    'ssl_status' => 'active', 'ssl_expires_at' => date('Y-m-d H:i:s', strtotime('+10 months')),
    'provider_ref' => 'dom_102', 'created_at' => $now, 'updated_at' => $now,
]);
seed_insert($pdo, 'domain_contacts', [
    'domain_id' => $domainId, 'contact_type' => 'registrant', 'name' => 'Lara Day School',
    'email' => $email, 'phone' => '08099554484', 'created_at' => $now, 'updated_at' => $now,
]);

$hostPlan = seed_one($pdo, 'SELECT id FROM hosting_plans WHERE slug = ?', ['corporate-hosting']);
if (!$hostPlan) {
    $hostPlanId = seed_insert($pdo, 'hosting_plans', [
        'name' => 'Corporate Hosting', 'slug' => 'corporate-hosting', 'description' => '15GB SSD, 10GB bandwidth',
        'disk_mb' => 15360, 'bandwidth_mb' => 10240, 'email_limit' => 80, 'price' => 135000,
        'billing_cycle' => 'yearly', 'created_at' => $now, 'updated_at' => $now,
    ]);
} else {
    $hostPlanId = (int) $hostPlan['id'];
}

$hostingId = seed_insert($pdo, 'hosting_accounts', [
    'user_id' => $userId, 'plan_id' => $hostPlanId, 'account_code' => 'HST-3001',
    'primary_domain' => 'laradayschool.ng', 'server_host' => 'server-lag-01.mcitng.com',
    'status' => 'active',
    'disk_used_mb' => 1843, 'disk_limit_mb' => 15360,
    'bandwidth_used_mb' => 3481, 'bandwidth_limit_mb' => 10240,
    'email_used' => 7, 'email_limit' => 80,
    'ssl_status' => 'active', 'renews_at' => date('Y-m-d H:i:s', strtotime('+18 days')),
    'provider' => 'manual', 'provider_ref' => null, 'data_source' => 'manual',
    'usage_synced_at' => date('Y-m-d H:i:s', strtotime('-1 day')),
    'created_at' => $now, 'updated_at' => $now,
]);
seed_insert($pdo, 'hosting_usage', [
    'account_id' => $hostingId, 'disk_used_mb' => 1843, 'bandwidth_used_mb' => 3481,
    'recorded_at' => date('Y-m-d H:i:s', strtotime('-1 day')),
]);

$emailServiceId = seed_insert($pdo, 'email_services', [
    'user_id' => $userId, 'hosting_account_id' => $hostingId, 'service_name' => 'Business Email',
    'domain_name' => 'laradayschool.ng', 'status' => 'active', 'mailbox_limit' => 80,
    'renews_at' => date('Y-m-d H:i:s', strtotime('+18 days')), 'created_at' => $now, 'updated_at' => $now,
]);
foreach ([['info@laradayschool.ng', 'Main Inbox'], ['support@laradayschool.ng', 'Support'], ['admin@laradayschool.ng', 'Administration']] as $i => [$addr, $dn]) {
    seed_insert($pdo, 'email_accounts', [
        'email_service_id' => $emailServiceId, 'email_address' => $addr, 'display_name' => $dn,
        'status' => 'active', 'quota_mb' => 5120, 'used_mb' => 340 + ($i * 120),
        'created_at' => $now, 'updated_at' => $now,
    ]);
}

// ---------------------------------------------------------------
// Subscriptions
// ---------------------------------------------------------------
foreach ([
    ['Domain', 'laradayschool.ng domain', 18000, 'yearly', '+4 months'],
    ['Hosting', 'Corporate Hosting – laradayschool.ng', 135000, 'yearly', '+18 days'],
    ['SSL', 'SSL Certificate – laradayschool.ng', 45000, 'yearly', '+18 days'],
] as [$type, $label, $amount, $cycle, $next]) {
    seed_insert($pdo, 'subscriptions', [
        'user_id' => $userId, 'subscription_type' => $type, 'label' => $label, 'amount' => $amount,
        'billing_cycle' => $cycle, 'status' => 'active', 'next_renewal_at' => date('Y-m-d H:i:s', strtotime($next)),
        'auto_renew' => 1, 'created_at' => $now, 'updated_at' => $now,
    ]);
}

// ---------------------------------------------------------------
// Support tickets
// ---------------------------------------------------------------
$ticket1 = seed_insert($pdo, 'support_tickets', [
    'user_id' => $userId, 'ticket_code' => 'MC-1045', 'subject' => 'Website email not receiving Gmail messages',
    'priority' => 'high', 'status' => 'open', 'sla_hours' => 4,
    'last_reply_at' => date('Y-m-d H:i:s', strtotime('-3 hours')),
    'created_at' => date('Y-m-d H:i:s', strtotime('-1 day')), 'updated_at' => $now,
]);
seed_insert($pdo, 'ticket_messages', [
    'ticket_id' => $ticket1, 'user_id' => $userId, 'author_role' => 'customer', 'author_name' => 'Mathew Akinyemi',
    'body' => 'I am currently having an issue receiving messages sent from Gmail addresses to info@laradayschool.ng. Other senders work fine.',
    'created_at' => date('Y-m-d H:i:s', strtotime('-1 day')),
]);
seed_insert($pdo, 'ticket_messages', [
    'ticket_id' => $ticket1, 'user_id' => null, 'author_role' => 'admin', 'author_name' => 'MCIT Support',
    'body' => 'Our technical team is investigating this. We have asked our mail provider to check the SPF/DKIM records for the domain.',
    'created_at' => date('Y-m-d H:i:s', strtotime('-3 hours')),
]);

$ticket2 = seed_insert($pdo, 'support_tickets', [
    'user_id' => $userId, 'ticket_code' => 'MC-1042', 'subject' => 'Website update request',
    'priority' => 'normal', 'status' => 'resolved', 'sla_hours' => 24,
    'last_reply_at' => date('Y-m-d H:i:s', strtotime('-5 days')),
    'resolved_at' => date('Y-m-d H:i:s', strtotime('-5 days')),
    'created_at' => date('Y-m-d H:i:s', strtotime('-7 days')), 'updated_at' => $now,
]);
seed_insert($pdo, 'ticket_messages', [
    'ticket_id' => $ticket2, 'user_id' => $userId, 'author_role' => 'customer', 'author_name' => 'Mathew Akinyemi',
    'body' => 'Please update the school calendar for next term.',
    'created_at' => date('Y-m-d H:i:s', strtotime('-7 days')),
]);
seed_insert($pdo, 'ticket_messages', [
    'ticket_id' => $ticket2, 'user_id' => null, 'author_role' => 'admin', 'author_name' => 'MCIT Support',
    'body' => 'The calendar has been updated. Kindly confirm on the website.',
    'created_at' => date('Y-m-d H:i:s', strtotime('-5 days')),
]);

// ---------------------------------------------------------------
// Notifications, activity, requests
// ---------------------------------------------------------------
foreach ([
    ['billing', 'Invoice INV-2026-00141 generated', 'Your hosting renewal invoice is ready to pay.', '/invoices/' . $invoiceIds['INV-2026-00141'], 'billing'],
    ['project', 'Project updated', 'Lara Day School Website is now in testing.', '/projects/' . $projectId, 'project'],
    ['security', 'New sign-in to your account', 'A new sign-in was detected from Chrome on Windows.', '/settings/security', 'shield'],
    ['support', 'Support replied to MC-1045', 'Our technical team replied to your ticket.', '/support/tickets/' . $ticket1, 'support'],
    ['service', 'Domain expires in 120 days', 'thisismee.net is set to renew automatically.', '/domains', 'service'],
] as $i => [$type, $title, $body, $url, $icon]) {
    seed_insert($pdo, 'notifications', [
        'user_id' => $userId, 'type' => $type, 'title' => $title, 'body' => $body, 'url' => $url, 'icon' => $icon,
        'read_at' => $i >= 4 ? date('Y-m-d H:i:s', strtotime('-3 days')) : null,
        'created_at' => date('Y-m-d H:i:s', strtotime('-' . ($i + 1) . ' days')),
    ]);
}

foreach ([
    ['Project updated', 'projects'], ['Invoice paid', 'billing'], ['Support ticket created', 'support'], ['Hosting activated', 'service'],
] as $i => [$title, $cat]) {
    seed_insert($pdo, 'activity_feed', [
        'user_id' => $userId, 'title' => $title, 'category' => $cat,
        'created_at' => date('Y-m-d H:i:s', strtotime('-' . ($i * 2 + 1) . ' days')),
    ]);
}

seed_insert($pdo, 'service_requests', [
    'user_id' => $userId, 'request_code' => 'REQ-1025', 'category_id' => $categoryIds['web-application'],
    'title' => 'Parent portal integration', 'description' => 'Integrate a parent login portal with the school website.',
    'estimated_budget' => 750000, 'preferred_deadline' => date('Y-m-d H:i:s', strtotime('+45 days')),
    'status' => 'quoted', 'quote_amount' => 820000,
    'quote_notes' => 'Includes parent dashboard, results and fees module.',
    'quoted_at' => date('Y-m-d H:i:s', strtotime('-2 days')),
    'created_at' => date('Y-m-d H:i:s', strtotime('-6 days')), 'updated_at' => $now,
]);

// Session + login history for the security screen
seed_insert($pdo, 'user_sessions', [
    'user_id' => $userId, 'session_token' => bin2hex(random_bytes(20)),
    'device_label' => 'Chrome on Windows', 'browser' => 'Chrome', 'platform' => 'Windows',
    'ip_address' => '105.112.10.24', 'location' => 'Lagos, Nigeria',
    'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/126',
    'last_seen_at' => $now, 'created_at' => $now, 'updated_at' => $now,
]);
seed_insert($pdo, 'login_history', [
    'user_id' => $userId, 'ip_address' => '105.112.10.24', 'user_agent' => 'Chrome/126 Windows',
    'browser' => 'Chrome', 'platform' => 'Windows', 'location' => 'Lagos, Nigeria', 'successful' => 1,
    'created_at' => $now,
]);

echo 'Demo account ready:' . PHP_EOL;
echo '  Email:    ' . $email . PHP_EOL;
echo '  Password: McitPortal#2026' . PHP_EOL;
echo 'Done.' . PHP_EOL;
