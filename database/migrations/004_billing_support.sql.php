<?php
/**
 * Migration 004: billing, support, documents, notifications.
 * Tables: invoices, invoice_items, payments, payment_transactions,
 * payment_webhooks, subscriptions, support_tickets, ticket_messages,
 * ticket_attachments, documents, notifications, notification_preferences,
 * activity_feed, knowledge_articles.
 */

declare(strict_types=1);

return static function (PDO $db): array {
    $S = Schema::class;
    $sql = [];

    $sql[] = "CREATE TABLE invoices (
      " . $S::pk() . ",
      " . $S::int('user_id') . ",
      " . $S::string('invoice_number', 40) . ",
      " . $S::string('description', 255, true) . ",
      " . $S::string('status', 20, false, 'pending') . ",
      " . $S::decimal('subtotal', 14, 2, false) . ",
      " . $S::decimal('discount', 14, 2, false) . ",
      " . $S::decimal('tax', 14, 2, false) . ",
      " . $S::decimal('total', 14, 2, false) . ",
      " . $S::decimal('amount_paid', 14, 2, false) . ",
      " . $S::dateTime('issued_at') . ",
      " . $S::dateTime('due_at') . ",
      " . $S::dateTime('paid_at') . ",
      " . $S::int('order_id', true) . ",
      " . $S::int('project_id', true) . ",
      " . $S::string('customer_name', 190, true) . ",
      " . $S::string('customer_email', 190, true) . ",
      " . $S::text('customer_address') . ",
      " . $S::text('notes') . ",
      " . $S::timestamps() . ",
      " . $S::unique('uq_invoices_number', 'invoice_number') . ",
      " . $S::index('idx_invoices_user', 'user_id', 'status') . ",
      " . $S::index('idx_invoices_due', 'due_at', 'status') . ",
      " . $S::foreignKey('user_id', 'users') . "
    )";

    $sql[] = "CREATE TABLE invoice_items (
      " . $S::pk() . ",
      " . $S::int('invoice_id') . ",
      " . $S::string('description', 255) . ",
      " . $S::decimal('quantity', 10, 2, false) . ",
      " . $S::decimal('unit_price', 14, 2, false) . ",
      " . $S::decimal('line_total', 14, 2, false) . ",
      " . $S::int('sort_order', false, 0) . ",
      " . $S::index('idx_invoice_items_invoice', 'invoice_id') . ",
      " . $S::foreignKey('invoice_id', 'invoices') . "
    )";

    $sql[] = "CREATE TABLE payments (
      " . $S::pk() . ",
      " . $S::int('user_id') . ",
      " . $S::int('invoice_id', true) . ",
      " . $S::string('reference', 100) . ",
      " . $S::string('gateway', 40, false, 'manual') . ",
      " . $S::string('gateway_reference', 190, true) . ",
      " . $S::string('method', 60, true) . ",
      " . $S::decimal('amount', 14, 2, false) . ",
      " . $S::string('currency', 10, false, 'NGN') . ",
      " . $S::string('status', 20, false, 'pending') . ",
      " . $S::dateTime('paid_at') . ",
      " . $S::text('failure_reason') . ",
      " . $S::timestamps() . ",
      " . $S::unique('uq_payments_reference', 'reference') . ",
      " . $S::index('idx_payments_user', 'user_id', 'status') . ",
      " . $S::index('idx_payments_invoice', 'invoice_id') . ",
      " . $S::index('idx_payments_gateway_ref', 'gateway_reference') . ",
      " . $S::foreignKey('user_id', 'users') . ",
      " . $S::foreignKey('invoice_id', 'invoices', 'id', 'SET NULL') . "
    )";

    $sql[] = "CREATE TABLE payment_transactions (
      " . $S::pk() . ",
      " . $S::int('payment_id') . ",
      " . $S::string('event', 60) . ",
      " . $S::text('payload') . ",
      " . $S::string('ip_address', 45, true) . ",
      " . $S::dateTime('created_at', false) . " DEFAULT CURRENT_TIMESTAMP,
      " . $S::index('idx_payment_tx_payment', 'payment_id') . ",
      " . $S::foreignKey('payment_id', 'payments') . "
    )";

    $sql[] = "CREATE TABLE payment_webhooks (
      " . $S::pk() . ",
      " . $S::string('gateway', 40) . ",
      " . $S::string('event_id', 190) . ",
      " . $S::string('event_type', 80, true) . ",
      " . $S::string('status', 20, false, 'received') . ",
      " . $S::text('payload') . ",
      " . $S::dateTime('processed_at') . ",
      " . $S::dateTime('created_at', false) . " DEFAULT CURRENT_TIMESTAMP,
      " . $S::unique('uq_webhooks_event', 'gateway', 'event_id') . ",
      " . $S::index('idx_webhooks_status', 'status', 'created_at') . "
    )";

    $sql[] = "CREATE TABLE subscriptions (
      " . $S::pk() . ",
      " . $S::int('user_id') . ",
      " . $S::int('customer_service_id', true) . ",
      " . $S::int('hosting_account_id', true) . ",
      " . $S::int('domain_id', true) . ",
      " . $S::string('subscription_type', 60) . ",
      " . $S::string('label', 190) . ",
      " . $S::decimal('amount', 14, 2, false) . ",
      " . $S::string('billing_cycle', 30, false, 'yearly') . ",
      " . $S::string('status', 20, false, 'active') . ",
      " . $S::dateTime('next_renewal_at') . ",
      " . $S::bool('auto_renew') . ",
      " . $S::timestamps() . ",
      " . $S::index('idx_subscriptions_user', 'user_id', 'status') . ",
      " . $S::index('idx_subscriptions_renewal', 'next_renewal_at') . ",
      " . $S::foreignKey('user_id', 'users') . "
    )";

    $sql[] = "CREATE TABLE support_tickets (
      " . $S::pk() . ",
      " . $S::int('user_id') . ",
      " . $S::string('ticket_code', 30) . ",
      " . $S::string('subject', 190) . ",
      " . $S::int('service_id', true) . ",
      " . $S::string('priority', 20, false, 'normal') . ",
      " . $S::string('status', 20, false, 'open') . ",
      " . $S::dateTime('last_reply_at') . ",
      " . $S::dateTime('first_response_at') . ",
      " . $S::dateTime('resolved_at') . ",
      " . $S::dateTime('closed_at') . ",
      " . $S::int('sla_hours', true) . ",
      " . $S::timestamps(true) . ",
      " . $S::unique('uq_support_tickets_code', 'ticket_code') . ",
      " . $S::index('idx_support_tickets_user', 'user_id', 'status') . ",
      " . $S::index('idx_support_tickets_updated', 'updated_at') . ",
      " . $S::foreignKey('user_id', 'users') . ",
      " . $S::foreignKey('service_id', 'customer_services', 'id', 'SET NULL') . "
    )";

    $sql[] = "CREATE TABLE ticket_messages (
      " . $S::pk() . ",
      " . $S::int('ticket_id') . ",
      " . $S::int('user_id', true) . ",
      " . $S::string('author_role', 20, false, 'customer') . ",
      " . $S::string('author_name', 120, true) . ",
      " . $S::text('body') . ",
      " . $S::dateTime('created_at', false) . " DEFAULT CURRENT_TIMESTAMP,
      " . $S::index('idx_ticket_messages_ticket', 'ticket_id', 'created_at') . ",
      " . $S::foreignKey('ticket_id', 'support_tickets') . "
    )";

    $sql[] = "CREATE TABLE ticket_attachments (
      " . $S::pk() . ",
      " . $S::int('ticket_id') . ",
      " . $S::int('ticket_message_id', true) . ",
      " . $S::int('user_id') . ",
      " . $S::string('original_name', 255) . ",
      " . $S::string('stored_name', 190) . ",
      " . $S::string('mime_type', 120, true) . ",
      " . $S::bigInt('file_size') . ",
      " . $S::dateTime('created_at', false) . " DEFAULT CURRENT_TIMESTAMP,
      " . $S::index('idx_ticket_attachments_ticket', 'ticket_id') . ",
      " . $S::foreignKey('ticket_id', 'support_tickets') . "
    )";

    $sql[] = "CREATE TABLE documents (
      " . $S::pk() . ",
      " . $S::int('user_id') . ",
      " . $S::string('title', 190) . ",
      " . $S::string('category', 60, false, 'other') . ",
      " . $S::string('original_name', 255) . ",
      " . $S::string('stored_name', 190) . ",
      " . $S::string('mime_type', 120, true) . ",
      " . $S::bigInt('file_size', true) . ",
      " . $S::string('source_type', 40, true) . ",
      " . $S::int('source_id', true) . ",
      " . $S::bool('is_downloadable', true) . ",
      " . $S::timestamps(true) . ",
      " . $S::index('idx_documents_user', 'user_id', 'category') . ",
      " . $S::foreignKey('user_id', 'users') . "
    )";

    $sql[] = "CREATE TABLE notifications (
      " . $S::pk() . ",
      " . $S::int('user_id') . ",
      " . $S::string('type', 30, false, 'system') . ",
      " . $S::string('title', 190) . ",
      " . $S::text('body') . ",
      " . $S::string('url', 255, true) . ",
      " . $S::string('icon', 40, true) . ",
      " . $S::dateTime('read_at') . ",
      " . $S::dateTime('created_at', false) . " DEFAULT CURRENT_TIMESTAMP,
      " . $S::index('idx_notifications_user', 'user_id', 'read_at', 'created_at') . ",
      " . $S::foreignKey('user_id', 'users') . "
    )";

    $sql[] = "CREATE TABLE notification_preferences (
      " . $S::pk() . ",
      " . $S::int('user_id') . ",
      " . $S::bool('email_invoices', true) . ",
      " . $S::bool('email_payments', true) . ",
      " . $S::bool('email_projects', true) . ",
      " . $S::bool('email_support', true) . ",
      " . $S::bool('email_domain_renewals', true) . ",
      " . $S::bool('email_hosting_renewals', true) . ",
      " . $S::bool('email_security_alerts', true) . ",
      " . $S::timestamps() . ",
      " . $S::unique('uq_notification_preferences_user', 'user_id') . ",
      " . $S::foreignKey('user_id', 'users') . "
    )";

    $sql[] = "CREATE TABLE activity_feed (
      " . $S::pk() . ",
      " . $S::int('user_id') . ",
      " . $S::string('title', 190) . ",
      " . $S::string('category', 40, false, 'general') . ",
      " . $S::string('url', 255, true) . ",
      " . $S::dateTime('created_at', false) . " DEFAULT CURRENT_TIMESTAMP,
      " . $S::index('idx_activity_feed_user', 'user_id', 'created_at') . ",
      " . $S::foreignKey('user_id', 'users') . "
    )";

    $sql[] = "CREATE TABLE knowledge_articles (
      " . $S::pk() . ",
      " . $S::string('title', 190) . ",
      " . $S::string('slug', 190) . ",
      " . $S::string('category', 60, false, 'general') . ",
      " . $S::text('excerpt') . ",
      " . $S::text('body') . ",
      " . $S::bool('is_published', true) . ",
      " . $S::int('view_count', false, 0) . ",
      " . $S::timestamps() . ",
      " . $S::unique('uq_knowledge_articles_slug', 'slug') . "
    )";

    return $sql;
};
