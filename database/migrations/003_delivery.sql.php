<?php
/**
 * Migration 003: projects, domains, hosting, email services.
 */

declare(strict_types=1);

return static function (PDO $db): array {
    $S = Schema::class;
    $sql = [];

    $sql[] = "CREATE TABLE projects (
      " . $S::pk() . ",
      " . $S::int('user_id') . ",
      " . $S::string('project_code', 30) . ",
      " . $S::string('name', 190) . ",
      " . $S::string('service_type', 60) . ",
      " . $S::string('status', 30, false, 'planning') . ",
      " . $S::int('progress', false, 0) . ",
      " . $S::text('description') . ",
      " . $S::dateTime('started_at') . ",
      " . $S::dateTime('deadline_at') . ",
      " . $S::dateTime('completed_at') . ",
      " . $S::dateTime('last_update_at') . ",
      " . $S::int('current_stage_id', true) . ",
      " . $S::timestamps(true) . ",
      " . $S::index('idx_projects_user', 'user_id', 'status') . ",
      " . $S::unique('uq_projects_code', 'project_code') . ",
      " . $S::foreignKey('user_id', 'users') . "
    )";

    $sql[] = "CREATE TABLE project_stages (
      " . $S::pk() . ",
      " . $S::int('project_id') . ",
      " . $S::string('name', 120) . ",
      " . $S::string('status', 20, false, 'pending') . ",
      " . $S::int('sort_order', false, 0) . ",
      " . $S::dateTime('started_at') . ",
      " . $S::dateTime('completed_at') . ",
      " . $S::timestamps() . ",
      " . $S::index('idx_project_stages_project', 'project_id', 'sort_order') . ",
      " . $S::foreignKey('project_id', 'projects') . "
    )";

    $sql[] = "CREATE TABLE project_tasks (
      " . $S::pk() . ",
      " . $S::int('project_id') . ",
      " . $S::string('title', 190) . ",
      " . $S::text('description') . ",
      " . $S::string('status', 20, false, 'pending') . ",
      " . $S::string('priority', 20, false, 'normal') . ",
      " . $S::dateTime('due_at') . ",
      " . $S::timestamps() . ",
      " . $S::index('idx_project_tasks_project', 'project_id', 'status') . ",
      " . $S::foreignKey('project_id', 'projects') . "
    )";

    $sql[] = "CREATE TABLE project_updates (
      " . $S::pk() . ",
      " . $S::int('project_id') . ",
      " . $S::int('user_id', true) . ",
      " . $S::string('title', 190) . ",
      " . $S::text('body') . ",
      " . $S::string('type', 30, false, 'update') . ",
      " . $S::bool('is_customer_visible', true) . ",
      " . $S::timestamps() . ",
      " . $S::index('idx_project_updates_project', 'project_id', 'created_at') . ",
      " . $S::foreignKey('project_id', 'projects') . "
    )";

    $sql[] = "CREATE TABLE project_messages (
      " . $S::pk() . ",
      " . $S::int('project_id') . ",
      " . $S::int('user_id', true) . ",
      " . $S::string('author_role', 20, false, 'customer') . ",
      " . $S::text('body') . ",
      " . $S::dateTime('created_at', false) . " DEFAULT CURRENT_TIMESTAMP,
      " . $S::index('idx_project_messages_project', 'project_id', 'created_at') . ",
      " . $S::foreignKey('project_id', 'projects') . "
    )";

    $sql[] = "CREATE TABLE project_files (
      " . $S::pk() . ",
      " . $S::int('project_id') . ",
      " . $S::int('user_id') . ",
      " . $S::string('original_name', 255) . ",
      " . $S::string('stored_name', 190) . ",
      " . $S::string('mime_type', 120, true) . ",
      " . $S::bigInt('file_size') . ",
      " . $S::string('uploaded_by_role', 20, false, 'customer') . ",
      " . $S::timestamps(true) . ",
      " . $S::index('idx_project_files_project', 'project_id') . ",
      " . $S::foreignKey('project_id', 'projects') . "
    )";

    $sql[] = "CREATE TABLE domains (
      " . $S::pk() . ",
      " . $S::int('user_id') . ",
      " . $S::string('domain_name', 190) . ",
      " . $S::string('status', 20, false, 'active') . ",
      " . $S::bool('auto_renew') . ",
      " . $S::dateTime('registered_at') . ",
      " . $S::dateTime('expires_at') . ",
      " . $S::string('registrar', 120, true) . ",
      " . $S::text('nameservers') . ",
      " . $S::string('ssl_status', 20, false, 'pending') . ",
      " . $S::dateTime('ssl_expires_at') . ",
      " . $S::int('hosting_account_id', true) . ",
      " . $S::string('provider_ref', 190, true) . ",
      " . $S::timestamps(true) . ",
      " . $S::index('idx_domains_user', 'user_id', 'status') . ",
      " . $S::index('idx_domains_expiry', 'expires_at') . ",
      " . $S::unique('uq_domains_name', 'domain_name') . ",
      " . $S::foreignKey('user_id', 'users') . "
    )";

    $sql[] = "CREATE TABLE domain_contacts (
      " . $S::pk() . ",
      " . $S::int('domain_id') . ",
      " . $S::string('contact_type', 20, false, 'registrant') . ",
      " . $S::string('name', 190, true) . ",
      " . $S::string('email', 190, true) . ",
      " . $S::string('phone', 40, true) . ",
      " . $S::timestamps() . ",
      " . $S::index('idx_domain_contacts_domain', 'domain_id') . ",
      " . $S::foreignKey('domain_id', 'domains') . "
    )";

    $sql[] = "CREATE TABLE domain_services (
      " . $S::pk() . ",
      " . $S::int('domain_id') . ",
      " . $S::string('service_type', 60) . ",
      " . $S::string('status', 20, false, 'active') . ",
      " . $S::dateTime('expires_at') . ",
      " . $S::decimal('amount', 14, 2, true) . ",
      " . $S::timestamps() . ",
      " . $S::index('idx_domain_services_domain', 'domain_id') . ",
      " . $S::foreignKey('domain_id', 'domains') . "
    )";

    $sql[] = "CREATE TABLE hosting_plans (
      " . $S::pk() . ",
      " . $S::string('name', 160) . ",
      " . $S::string('slug', 160) . ",
      " . $S::string('description', 255, true) . ",
      " . $S::int('disk_mb', false, 0) . ",
      " . $S::int('bandwidth_mb', false, 0) . ",
      " . $S::int('email_limit', false, 0) . ",
      " . $S::decimal('price', 14, 2, true) . ",
      " . $S::string('billing_cycle', 30, true) . ",
      " . $S::timestamps() . ",
      " . $S::unique('uq_hosting_plans_slug', 'slug') . "
    )";

    $sql[] = "CREATE TABLE hosting_accounts (
      " . $S::pk() . ",
      " . $S::int('user_id') . ",
      " . $S::int('plan_id', true) . ",
      " . $S::string('account_code', 30) . ",
      " . $S::string('primary_domain', 190, true) . ",
      " . $S::string('server_host', 190, true) . ",
      " . $S::string('status', 20, false, 'active') . ",
      " . $S::int('disk_used_mb', false, 0) . ",
      " . $S::int('disk_limit_mb', false, 0) . ",
      " . $S::int('bandwidth_used_mb', false, 0) . ",
      " . $S::int('bandwidth_limit_mb', false, 0) . ",
      " . $S::int('email_used', false, 0) . ",
      " . $S::int('email_limit', false, 0) . ",
      " . $S::string('ssl_status', 20, false, 'pending') . ",
      " . $S::dateTime('renews_at') . ",
      " . $S::string('provider', 60, true) . ",
      " . $S::string('provider_ref', 190, true) . ",
      " . $S::string('data_source', 20, false, 'manual') . ",
      " . $S::dateTime('usage_synced_at') . ",
      " . $S::timestamps(true) . ",
      " . $S::index('idx_hosting_accounts_user', 'user_id', 'status') . ",
      " . $S::unique('uq_hosting_accounts_code', 'account_code') . ",
      " . $S::foreignKey('user_id', 'users') . ",
      " . $S::foreignKey('plan_id', 'hosting_plans', 'id', 'SET NULL') . "
    )";

    $sql[] = "CREATE TABLE hosting_usage (
      " . $S::pk() . ",
      " . $S::int('account_id') . ",
      " . $S::int('disk_used_mb', false, 0) . ",
      " . $S::int('bandwidth_used_mb', false, 0) . ",
      " . $S::dateTime('recorded_at', false) . ",
      " . $S::index('idx_hosting_usage_account', 'account_id', 'recorded_at') . ",
      " . $S::foreignKey('account_id', 'hosting_accounts') . "
    )";

    $sql[] = "CREATE TABLE email_services (
      " . $S::pk() . ",
      " . $S::int('user_id') . ",
      " . $S::int('hosting_account_id', true) . ",
      " . $S::string('service_name', 160) . ",
      " . $S::string('domain_name', 190) . ",
      " . $S::string('status', 20, false, 'active') . ",
      " . $S::int('mailbox_limit', false, 0) . ",
      " . $S::dateTime('renews_at') . ",
      " . $S::timestamps(true) . ",
      " . $S::index('idx_email_services_user', 'user_id') . ",
      " . $S::foreignKey('user_id', 'users') . ",
      " . $S::foreignKey('hosting_account_id', 'hosting_accounts', 'id', 'SET NULL') . "
    )";

    $sql[] = "CREATE TABLE email_accounts (
      " . $S::pk() . ",
      " . $S::int('email_service_id') . ",
      " . $S::string('email_address', 190) . ",
      " . $S::string('display_name', 120, true) . ",
      " . $S::string('status', 20, false, 'active') . ",
      " . $S::int('quota_mb', false, 0) . ",
      " . $S::int('used_mb', false, 0) . ",
      " . $S::timestamps(true) . ",
      " . $S::index('idx_email_accounts_service', 'email_service_id') . ",
      " . $S::unique('uq_email_accounts_address', 'email_address') . ",
      " . $S::foreignKey('email_service_id', 'email_services') . "
    )";

    return $sql;
};
