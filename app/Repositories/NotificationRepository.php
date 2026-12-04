<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Core\Repository;

final class NotificationRepository extends Repository
{
    public function allForUser(int $userId, int $limit = 50, ?string $type = null): array
    {
        $sql = 'SELECT * FROM notifications WHERE user_id = ?';
        $params = [$userId];
        if ($type !== null && $type !== '') {
            $sql .= ' AND type = ?';
            $params[] = $type;
        }
        $sql .= ' ORDER BY created_at DESC LIMIT ' . (int) $limit;
        return $this->fetchAll($sql, $params);
    }

    public function recentForUser(int $userId, int $limit = 6): array
    {
        return $this->fetchAll(
            'SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT ' . (int) $limit,
            [$userId]
        );
    }

    public function unreadCount(int $userId): int
    {
        return (int) $this->fetchValue('SELECT COUNT(*) FROM notifications WHERE user_id = ? AND read_at IS NULL', [$userId]);
    }

    public function findForUser(int $id, int $userId): ?array
    {
        return $this->fetch('SELECT * FROM notifications WHERE id = ? AND user_id = ?', [$id, $userId]);
    }

    public function markRead(int $id, int $userId): void
    {
        $this->execute(
            'UPDATE notifications SET read_at = ? WHERE id = ? AND user_id = ? AND read_at IS NULL',
            [date('Y-m-d H:i:s'), $id, $userId]
        );
    }

    public function markAllRead(int $userId): int
    {
        return $this->execute(
            'UPDATE notifications SET read_at = ? WHERE user_id = ? AND read_at IS NULL',
            [date('Y-m-d H:i:s'), $userId]
        );
    }

    public function create(int $userId, string $type, string $title, string $body, ?string $url = null, ?string $icon = null): int
    {
        return $this->insert('notifications', [
            'user_id'    => $userId,
            'type'       => $type,
            'title'      => $title,
            'body'       => $body,
            'url'        => $url,
            'icon'       => $icon,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }
}
