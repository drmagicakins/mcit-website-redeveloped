<?php
/**
 * MCIT Client Area — migration 001: identity, access & security.
 * Tables: users, customer_profiles, companies, roles, permissions,
 * role_permissions, user_roles, two_factor_auth, user_sessions,
 * login_attempts, login_history, password_resets, email_verifications,
 * rate_limits, audit_logs, settings.
 */

declare(strict_types=1);

return static function (PDO $db): array {
    $S = Schema::class;
    $sql = [];

    $sql[] = "CREATE TABLE users (
      " . $S::pk() . ",
      " . $S::string('first_name', 100) . ",
      " . $S::string('last_name', 100) . ",
      " . $S::string('email', 190) . ",
      " . $S::string('phone', 40, true) . ",
      " . $S::string('password_hash', 255) . ",
      " . $S::string('status', 20, false, 'active') . ",
      " . $S::dateTime('email_verified_at') . ",
      " . $S::dateTime('last_login_at') . ",
      " . $S::string('last_login_ip', 45, true) . ",
      " . $S::dateTime('two_factor_enabled_at') . ",
      " . $S::int('failed_login_count', false, 0) . ",
      " . $S::dateTime('locked_until') . ",
      " . $S::bool('must_change_password') . ",
      " . $S::string('locale', 10, false, 'en') . ",
      " . $S::string('timezone', 64, false, 'Africa/Lagos') . ",
      " . $S::timestamps(true) . ",
      " . $S::unique('uq_users_email', 'email') . ",
      " . $S::index('idx_users_status', 'status') . ",
      " . $S::index('idx_users_created', 'created_at') . "
    )";

    $sql[] = "CREATE TABLE customer_profiles (
      " . $S::pk() . ",
      " . $S::int('user_id') . ",
      " . $S::string('customer_code', 30, true) . ",
      " . $S::string('company_name', 190, true) . ",
      " . $S::string('company_website', 190, true) . ",
      " . $S::string('business_address', 255, true) . ",
      " . $S::string('industry', 100, true) . ",
      " . $S::string('photo_path', 255, true) . ",
      " . $S::string('country', 80, false, 'Nigeria') . ",
      " . $S::string('state', 80, true) . ",
      " . $S::string('city', 80, true) . ",
      " . $S::int('onboarding_step', false, 0) . ",
      " . $S::dateTime('onboarding_completed_at') . ",
      " . $S::bool('tour_completed') . ",
      " . $S::timestamps() . ",
      " . $S::unique('uq_customer_profiles_user', 'user_id') . ",
      " . $S::unique('uq_customer_profiles_code', 'customer_code') . ",
      " . $S::foreignKey('user_id', 'users') . "
    )";

    $sql[] = "CREATE TABLE companies (
      " . $S::pk() . ",
      " . $S::string('name', 190) . ",
      " . $S::string('registration_number', 60, true) . ",
      " . $S::string('website', 190, true) . ",
      " . $S::string('address', 255, true) . ",
      " . $S::string('industry', 100, true) . ",
      " . $S::timestamps() . "
    )";

    $sql[] = "CREATE TABLE roles (
      " . $S::pk() . ",
      " . $S::string('name', 80) . ",
      " . $S::string('slug', 80) . ",
      " . $S::text('description') . ",
      " . $S::timestamps() . ",
      " . $S::unique('uq_roles_slug', 'slug') . "
    )";

    $sql[] = "CREATE TABLE permissions (
      " . $S::pk() . ",
      " . $S::string('name', 100) . ",
      " . $S::string('slug', 100) . ",
      " . $S::timestamps() . ",
      " . $S::unique('uq_permissions_slug', 'slug') . "
    )";

    $sql[] = "CREATE TABLE role_permissions (
      " . $S::pk() . ",
      " . $S::int('role_id') . ",
      " . $S::int('permission_id') . ",
      " . $S::foreignKey('role_id', 'roles') . ",
      " . $S::foreignKey('permission_id', 'permissions', 'id', 'CASCADE') . ",
      " . $S::unique('uq_role_permissions', 'role_id', 'permission_id') . "
    )";

    $sql[] = "CREATE TABLE user_roles (
      " . $S::pk() . ",
      " . $S::int('user_id') . ",
      " . $S::int('role_id') . ",
      " . $S::dateTime('created_at', false) . " DEFAULT CURRENT_TIMESTAMP,
      " . $S::foreignKey('user_id', 'users') . ",
      " . $S::foreignKey('role_id', 'roles') . ",
      " . $S::unique('uq_user_roles', 'user_id', 'role_id') . "
    )";

    $sql[] = "CREATE TABLE two_factor_auth (
      " . $S::pk() . ",
      " . $S::int('user_id') . ",
      " . $S::string('secret', 255) . ",
      " . $S::text('recovery_codes') . ",
      " . $S::dateTime('confirmed_at') . ",
      " . $S::dateTime('last_used_at') . ",
      " . $S::timestamps() . ",
      " . $S::unique('uq_2fa_user', 'user_id') . ",
      " . $S::foreignKey('user_id', 'users') . "
    )";

    $sql[] = "CREATE TABLE user_sessions (
      " . $S::pk() . ",
      " . $S::int('user_id') . ",
      " . $S::string('session_token', 190) . ",
      " . $S::string('device_label', 120, true) . ",
      " . $S::string('browser', 80, true) . ",
      " . $S::string('platform', 80, true) . ",
      " . $S::string('ip_address', 45, true) . ",
      " . $S::string('location', 120, true) . ",
      " . $S::string('user_agent', 500, true) . ",
      " . $S::dateTime('last_seen_at') . ",
      " . $S::dateTime('revoked_at') . ",
      " . $S::timestamps() . ",
      " . $S::index('idx_sessions_user', 'user_id', 'revoked_at') . ",
      " . $S::unique('uq_sessions_token', 'session_token') . ",
      " . $S::foreignKey('user_id', 'users') . "
    )";

    $sql[] = "CREATE TABLE login_attempts (
      " . $S::pk() . ",
      " . $S::string('email', 190) . ",
      " . $S::string('ip_address', 45) . ",
      " . $S::bool('successful') . ",
      " . $S::string('reason', 60, true) . ",
      " . $S::dateTime('created_at', false) . " DEFAULT CURRENT_TIMESTAMP,
      " . $S::index('idx_login_attempts_email', 'email', 'created_at') . ",
      " . $S::index('idx_login_attempts_ip', 'ip_address', 'created_at') . "
    )";

    $sql[] = "CREATE TABLE login_history (
      " . $S::pk() . ",
      " . $S::int('user_id') . ",
      " . $S::string('ip_address', 45, true) . ",
      " . $S::string('user_agent', 500, true) . ",
      " . $S::string('browser', 80, true) . ",
      " . $S::string('platform', 80, true) . ",
      " . $S::string('location', 120, true) . ",
      " . $S::bool('successful') . ",
      " . $S::dateTime('created_at', false) . " DEFAULT CURRENT_TIMESTAMP,
      " . $S::index('idx_login_history_user', 'user_id', 'created_at') . ",
      " . $S::foreignKey('user_id', 'users') . "
    )";

    $sql[] = "CREATE TABLE password_resets (
      " . $S::pk() . ",
      " . $S::int('user_id') . ",
      " . $S::string('token_hash', 64) . ",
      " . $S::dateTime('expires_at', false) . ",
      " . $S::dateTime('used_at') . ",
      " . $S::string('ip_address', 45, true) . ",
      " . $S::dateTime('created_at', false) . " DEFAULT CURRENT_TIMESTAMP,
      " . $S::unique('uq_password_resets_token', 'token_hash') . ",
      " . $S::index('idx_password_resets_user', 'user_id') . ",
      " . $S::foreignKey('user_id', 'users') . "
    )";

    $sql[] = "CREATE TABLE email_verifications (
      " . $S::pk() . ",
      " . $S::int('user_id') . ",
      " . $S::string('token_hash', 64) . ",
      " . $S::dateTime('expires_at', false) . ",
      " . $S::dateTime('used_at') . ",
      " . $S::dateTime('created_at', false) . " DEFAULT CURRENT_TIMESTAMP,
      " . $S::unique('uq_email_verifications_token', 'token_hash') . ",
      " . $S::index('idx_email_verifications_user', 'user_id') . ",
      " . $S::foreignKey('user_id', 'users') . "
    )";

    $sql[] = "CREATE TABLE rate_limits (
      " . $S::pk() . ",
      " . $S::string('key_hash', 64) . ",
      " . $S::int('attempted_at') . ",
      " . $S::index('idx_rate_limits_key', 'key_hash', 'attempted_at') . "
    )";

    $sql[] = "CREATE TABLE audit_logs (
      " . $S::pk() . ",
      " . $S::int('user_id', true) . ",
      " . $S::string('event', 120) . ",
      " . $S::text('context') . ",
      " . $S::string('ip_address', 45, true) . ",
      " . $S::string('user_agent', 500, true) . ",
      " . $S::dateTime('created_at', false) . " DEFAULT CURRENT_TIMESTAMP,
      " . $S::index('idx_audit_user', 'user_id', 'created_at') . ",
      " . $S::index('idx_audit_event', 'event', 'created_at') . "
    )";

    $sql[] = "CREATE TABLE security_logs (
      " . $S::pk() . ",
      " . $S::int('user_id', true) . ",
      " . $S::string('event', 120) . ",
      " . $S::string('severity', 20, false, 'info') . ",
      " . $S::text('details') . ",
      " . $S::string('ip_address', 45, true) . ",
      " . $S::dateTime('created_at', false) . " DEFAULT CURRENT_TIMESTAMP,
      " . $S::index('idx_security_logs_user', 'user_id', 'created_at') . "
    )";

    $sql[] = "CREATE TABLE settings (
      " . $S::pk() . ",
      " . $S::string('setting_key', 100) . ",
      " . $S::text('setting_value') . ",
      " . $S::string('setting_group', 60, false, 'general') . ",
      " . $S::dateTime('updated_at') . ",
      " . $S::unique('uq_settings_key', 'setting_key') . "
    )";

    return $sql;
};
