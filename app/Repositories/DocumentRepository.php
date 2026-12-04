<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Core\Repository;

final class DocumentRepository extends Repository
{
    public function allForUser(int $userId, ?string $category = null): array
    {
        $sql = 'SELECT * FROM documents WHERE user_id = ? AND deleted_at IS NULL AND is_downloadable = 1';
        $params = [$userId];
        if ($category !== null && $category !== '') {
            $sql .= ' AND category = ?';
            $params[] = $category;
        }
        $sql .= ' ORDER BY created_at DESC';
        return $this->fetchAll($sql, $params);
    }

    public function findForUser(int $id, int $userId): ?array
    {
        return $this->fetch('SELECT * FROM documents WHERE id = ? AND user_id = ? AND deleted_at IS NULL', [$id, $userId]);
    }

    public function categoriesForUser(int $userId): array
    {
        $rows = $this->fetchAll(
            'SELECT category, COUNT(*) AS total FROM documents WHERE user_id = ? AND deleted_at IS NULL GROUP BY category',
            [$userId]
        );
        $out = [];
        foreach ($rows as $row) {
            $out[$row['category']] = (int) $row['total'];
        }
        return $out;
    }
}
