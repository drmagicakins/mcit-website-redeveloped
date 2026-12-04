<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Core\Repository;

/**
 * customer_services — the services a customer owns.
 * Every read method takes the owning user id and filters by it, so a
 * customer can never load another customer's service by guessing an id
 * (the IDOR protection lives at the data layer, not just the controller).
 */
final class ServiceRepository extends Repository
{
    public function allForUser(int $userId): array
    {
        return $this->fetchAll(
            'SELECT * FROM customer_services WHERE user_id = ? AND deleted_at IS NULL ORDER BY created_at DESC',
            [$userId]
        );
    }

    public function findForUser(int $id, int $userId): ?array
    {
        return $this->fetch(
            'SELECT * FROM customer_services WHERE id = ? AND user_id = ? AND deleted_at IS NULL',
            [$id, $userId]
        );
    }

    public function findForUserByType(int $userId, string $type): ?array
    {
        return $this->fetch(
            'SELECT * FROM customer_services WHERE user_id = ? AND service_type = ? AND deleted_at IS NULL ORDER BY created_at DESC',
            [$userId, $type]
        );
    }

    public function countsByStatus(int $userId): array
    {
        $rows = $this->fetchAll(
            'SELECT status, COUNT(*) AS total FROM customer_services WHERE user_id = ? AND deleted_at IS NULL GROUP BY status',
            [$userId]
        );
        $out = [];
        foreach ($rows as $row) {
            $out[$row['status']] = (int) $row['total'];
        }
        return $out;
    }

    public function activeCount(int $userId): int
    {
        return (int) $this->fetchValue(
            "SELECT COUNT(*) FROM customer_services WHERE user_id = ? AND status = 'active' AND deleted_at IS NULL",
            [$userId]
        );
    }

    public function recentForUser(int $userId, int $limit = 6): array
    {
        return $this->fetchAll(
            'SELECT * FROM customer_services WHERE user_id = ? AND deleted_at IS NULL ORDER BY created_at DESC LIMIT ' . (int) $limit,
            [$userId]
        );
    }
}
