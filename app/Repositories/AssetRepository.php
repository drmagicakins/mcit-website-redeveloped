<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Core\Repository;

/**
 * Domains, hosting accounts, email services — all scoped by user id.
 */
final class AssetRepository extends Repository
{
    // ---- Domains -------------------------------------------------
    public function domainsForUser(int $userId): array
    {
        return $this->fetchAll(
            'SELECT * FROM domains WHERE user_id = ? AND deleted_at IS NULL ORDER BY domain_name',
            [$userId]
        );
    }

    public function domainForUser(int $id, int $userId): ?array
    {
        return $this->fetch('SELECT * FROM domains WHERE id = ? AND user_id = ? AND deleted_at IS NULL', [$id, $userId]);
    }

    public function domainContacts(int $domainId): array
    {
        return $this->fetchAll('SELECT * FROM domain_contacts WHERE domain_id = ?', [$domainId]);
    }

    public function domainCount(int $userId): int
    {
        return (int) $this->fetchValue('SELECT COUNT(*) FROM domains WHERE user_id = ? AND deleted_at IS NULL', [$userId]);
    }

    // ---- Hosting -------------------------------------------------
    public function hostingForUser(int $userId): array
    {
        return $this->fetchAll(
            'SELECT h.*, p.name AS plan_name FROM hosting_accounts h
             LEFT JOIN hosting_plans p ON p.id = h.plan_id
             WHERE h.user_id = ? AND h.deleted_at IS NULL ORDER BY h.created_at DESC',
            [$userId]
        );
    }

    public function hostingForUserById(int $id, int $userId): ?array
    {
        return $this->fetch(
            'SELECT h.*, p.name AS plan_name, p.disk_mb AS plan_disk, p.bandwidth_mb AS plan_bandwidth
             FROM hosting_accounts h LEFT JOIN hosting_plans p ON p.id = h.plan_id
             WHERE h.id = ? AND h.user_id = ? AND h.deleted_at IS NULL',
            [$id, $userId]
        );
    }

    public function hostingDomains(int $accountId, int $userId): array
    {
        return $this->fetchAll(
            'SELECT * FROM domains WHERE hosting_account_id = ? AND user_id = ? AND deleted_at IS NULL',
            [$accountId, $userId]
        );
    }

    public function hostingUsageHistory(int $accountId): array
    {
        return $this->fetchAll(
            'SELECT * FROM hosting_usage WHERE account_id = ? ORDER BY recorded_at DESC LIMIT 12',
            [$accountId]
        );
    }

    public function hostingCount(int $userId): int
    {
        return (int) $this->fetchValue('SELECT COUNT(*) FROM hosting_accounts WHERE user_id = ? AND deleted_at IS NULL', [$userId]);
    }

    // ---- Email ---------------------------------------------------
    public function emailServicesForUser(int $userId): array
    {
        return $this->fetchAll(
            'SELECT * FROM email_services WHERE user_id = ? AND deleted_at IS NULL ORDER BY created_at DESC',
            [$userId]
        );
    }

    public function emailServiceForUser(int $id, int $userId): ?array
    {
        return $this->fetch('SELECT * FROM email_services WHERE id = ? AND user_id = ? AND deleted_at IS NULL', [$id, $userId]);
    }

    public function emailAccounts(int $serviceId): array
    {
        return $this->fetchAll('SELECT * FROM email_accounts WHERE email_service_id = ? AND deleted_at IS NULL ORDER BY email_address', [$serviceId]);
    }

    public function emailAccountCount(int $userId): int
    {
        return (int) $this->fetchValue(
            'SELECT COUNT(*) FROM email_accounts ea
             JOIN email_services es ON es.id = ea.email_service_id
             WHERE es.user_id = ? AND ea.deleted_at IS NULL AND es.deleted_at IS NULL',
            [$userId]
        );
    }

    // ---- Subscriptions / renewals --------------------------------
    public function subscriptionsForUser(int $userId): array
    {
        return $this->fetchAll(
            'SELECT * FROM subscriptions WHERE user_id = ? ORDER BY next_renewal_at ASC',
            [$userId]
        );
    }

    public function upcomingRenewals(int $userId, int $days = 60): array
    {
        return $this->fetchAll(
            "SELECT * FROM subscriptions WHERE user_id = ? AND status = 'active' AND next_renewal_at IS NOT NULL AND next_renewal_at <= ? ORDER BY next_renewal_at ASC",
            [$userId, date('Y-m-d H:i:s', time() + ($days * 86400))]
        );
    }
}
