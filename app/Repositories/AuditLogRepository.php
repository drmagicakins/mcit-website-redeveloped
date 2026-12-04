<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Core\Repository;

final class AuditLogRepository extends Repository
{
    public function record(array $data): int
    {
        return $this->insert('audit_logs', $data);
    }

    public function recentForUser(int $userId, int $limit = 15): array
    {
        return $this->fetchAll(
            'SELECT * FROM audit_logs WHERE user_id = ? ORDER BY created_at DESC LIMIT ' . (int) $limit,
            [$userId]
        );
    }
}
