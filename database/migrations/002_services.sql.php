<?php
/**
 * Migration 002: catalogue, customer services, requests, orders.
 * Tables: service_categories, service_plans, customer_services,
 * service_requests, service_request_items, orders, order_items.
 */

declare(strict_types=1);

return static function (PDO $db): array {
    $S = Schema::class;
    $sql = [];

    $sql[] = "CREATE TABLE service_categories (
      " . $S::pk() . ",
      " . $S::string('name', 120) . ",
      " . $S::string('slug', 120) . ",
      " . $S::text('description') . ",
      " . $S::string('icon', 60, true) . ",
      " . $S::int('sort_order', false, 0) . ",
      " . $S::bool('is_active', true) . ",
      " . $S::timestamps() . ",
      " . $S::unique('uq_service_categories_slug', 'slug') . "
    )";

    $sql[] = "CREATE TABLE service_plans (
      " . $S::pk() . ",
      " . $S::int('category_id') . ",
      " . $S::string('name', 160) . ",
      " . $S::string('slug', 160) . ",
      " . $S::text('description') . ",
      " . $S::decimal('price', 14, 2, false) . ",
      " . $S::string('billing_cycle', 30, false, 'one_time') . ",
      " . $S::text('features') . ",
      " . $S::bool('is_active', true) . ",
      " . $S::bool('requires_manual_provisioning', true) . ",
      " . $S::int('sort_order', false, 0) . ",
      " . $S::timestamps() . ",
      " . $S::unique('uq_service_plans_slug', 'slug') . ",
      " . $S::index('idx_service_plans_category', 'category_id', 'is_active') . ",
      " . $S::foreignKey('category_id', 'service_categories') . "
    )";

    $sql[] = "CREATE TABLE customer_services (
      " . $S::pk() . ",
      " . $S::int('user_id') . ",
      " . $S::int('plan_id', true) . ",
      " . $S::string('service_code', 30) . ",
      " . $S::string('name', 190) . ",
      " . $S::string('service_type', 60) . ",
      " . $S::string('reference_label', 190, true) . ",
      " . $S::string('status', 20, false, 'active') . ",
      " . $S::dateTime('started_at') . ",
      " . $S::dateTime('renews_at') . ",
      " . $S::dateTime('expires_at') . ",
      " . $S::decimal('amount', 14, 2, true) . ",
      " . $S::string('billing_cycle', 30, true) . ",
      " . $S::bool('auto_renew') . ",
      " . $S::text('notes') . ",
      " . $S::timestamps(true) . ",
      " . $S::index('idx_customer_services_user', 'user_id', 'status') . ",
      " . $S::index('idx_customer_services_renewal', 'renews_at') . ",
      " . $S::unique('uq_customer_services_code', 'service_code') . ",
      " . $S::foreignKey('user_id', 'users') . ",
      " . $S::foreignKey('plan_id', 'service_plans', 'id', 'SET NULL') . "
    )";

    $sql[] = "CREATE TABLE service_requests (
      " . $S::pk() . ",
      " . $S::int('user_id') . ",
      " . $S::string('request_code', 30) . ",
      " . $S::int('category_id', true) . ",
      " . $S::string('title', 190) . ",
      " . $S::text('description') . ",
      " . $S::decimal('estimated_budget', 14, 2, true) . ",
      " . $S::dateTime('preferred_deadline') . ",
      " . $S::string('status', 30, false, 'submitted') . ",
      " . $S::decimal('quote_amount', 14, 2, true) . ",
      " . $S::text('quote_notes') . ",
      " . $S::dateTime('quoted_at') . ",
      " . $S::dateTime('approved_at') . ",
      " . $S::int('converted_project_id', true) . ",
      " . $S::timestamps() . ",
      " . $S::index('idx_service_requests_user', 'user_id', 'status') . ",
      " . $S::unique('uq_service_requests_code', 'request_code') . ",
      " . $S::foreignKey('user_id', 'users') . ",
      " . $S::foreignKey('category_id', 'service_categories', 'id', 'SET NULL') . "
    )";

    $sql[] = "CREATE TABLE service_request_items (
      " . $S::pk() . ",
      " . $S::int('request_id') . ",
      " . $S::string('description', 255) . ",
      " . $S::int('quantity', false, 1) . ",
      " . $S::decimal('unit_price', 14, 2, true) . ",
      " . $S::timestamps() . ",
      " . $S::foreignKey('request_id', 'service_requests') . "
    )";

    $sql[] = "CREATE TABLE service_request_files (
      " . $S::pk() . ",
      " . $S::int('request_id') . ",
      " . $S::int('user_id') . ",
      " . $S::string('original_name', 255) . ",
      " . $S::string('stored_name', 190) . ",
      " . $S::string('mime_type', 120, true) . ",
      " . $S::bigInt('file_size') . ",
      " . $S::dateTime('created_at', false) . " DEFAULT CURRENT_TIMESTAMP,
      " . $S::index('idx_request_files_request', 'request_id') . ",
      " . $S::foreignKey('request_id', 'service_requests') . "
    )";

    $sql[] = "CREATE TABLE orders (
      " . $S::pk() . ",
      " . $S::int('user_id') . ",
      " . $S::string('order_code', 30) . ",
      " . $S::string('status', 30, false, 'pending') . ",
      " . $S::decimal('subtotal', 14, 2, false) . ",
      " . $S::decimal('discount', 14, 2, false) . ",
      " . $S::decimal('tax', 14, 2, false) . ",
      " . $S::decimal('total', 14, 2, false) . ",
      " . $S::int('service_request_id', true) . ",
      " . $S::int('invoice_id', true) . ",
      " . $S::text('notes') . ",
      " . $S::timestamps() . ",
      " . $S::index('idx_orders_user', 'user_id', 'status') . ",
      " . $S::unique('uq_orders_code', 'order_code') . ",
      " . $S::foreignKey('user_id', 'users') . "
    )";

    $sql[] = "CREATE TABLE order_items (
      " . $S::pk() . ",
      " . $S::int('order_id') . ",
      " . $S::int('plan_id', true) . ",
      " . $S::string('description', 255) . ",
      " . $S::int('quantity', false, 1) . ",
      " . $S::decimal('unit_price', 14, 2, false) . ",
      " . $S::decimal('line_total', 14, 2, false) . ",
      " . $S::string('billing_cycle', 30, true) . ",
      " . $S::timestamps() . ",
      " . $S::index('idx_order_items_order', 'order_id') . ",
      " . $S::foreignKey('order_id', 'orders') . ",
      " . $S::foreignKey('plan_id', 'service_plans', 'id', 'SET NULL') . "
    )";

    return $sql;
};
