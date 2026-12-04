<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Core\Repository;

final class ActivityRepository extends Repository
{
    public function recentForUser(int $userId, int $limit = 12): array
    {
        return $this->fetchAll(
            'SELECT * FROM activity_feed WHERE user_id = ? ORDER BY created_at DESC LIMIT ' . (int) $limit,
            [$userId]
        );
    }

    public function add(int $userId, string $title, string $category = 'general', ?string $url = null): void
    {
        $this->insert('activity_feed', [
            'user_id'    => $userId,
            'title'      => $title,
            'category'   => $category,
            'url'        => $url,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }
}
