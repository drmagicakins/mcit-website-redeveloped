<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Core\Repository;
use App\Support\DeviceInfo;

/**
 * Device/session rows for the "Active sessions" screen. The session
 * token stored here is a random identifier (never the PHP session id).
 */
final class SessionRepository extends Repository
{
    public function create(int $userId, string $fingerprint, string $ip, string $ua): int
    {
        return $this->insert('user_sessions', [
            'user_id'       => $userId,
            'session_token' => bin2hex(random_bytes(20)),
            'device_label'  => DeviceInfo::label($ua),
            'browser'       => DeviceInfo::browser($ua),
            'platform'      => DeviceInfo::platform($ua),
            'ip_address'    => substr($ip, 0, 45),
            'location'      => null,
            'user_agent'    => substr($ua, 0, 500),
            'last_seen_at'  => date('Y-m-d H:i:s'),
            'created_at'    => date('Y-m-d H:i:s'),
            'updated_at'    => date('Y-m-d H:i:s'),
        ]);
    }

    public function find(int $id): ?array
    {
        return $this->fetch('SELECT * FROM user_sessions WHERE id = ?', [$id]);
    }

    public function touch(int $id, string $ip): void
    {
        $this->update('user_sessions', [
            'last_seen_at' => date('Y-m-d H:i:s'),
            'ip_address'   => substr($ip, 0, 45),
        ], 'id = :id AND revoked_at IS NULL', [':id' => $id]);
    }

    /**
     * Sessions shown on the security screen. Rows are ordered newest
     * first; the current one is marked in the controller.
     */
    public function activeForUser(int $userId, int $currentId): array
    {
        $rows = $this->fetchAll(
            'SELECT * FROM user_sessions WHERE user_id = ? AND revoked_at IS NULL ORDER BY last_seen_at DESC',
            [$userId]
        );
        foreach ($rows as &$row) {
            $row['is_current'] = (int) $row['id'] === $currentId;
        }
        return $rows;
    }

    public function activeCount(int $userId): int
    {
        return (int) $this->fetchValue('SELECT COUNT(*) FROM user_sessions WHERE user_id = ? AND revoked_at IS NULL', [$userId]);
    }

    public function revoke(int $id): void
    {
        $this->update('user_sessions', ['revoked_at' => date('Y-m-d H:i:s')], 'id = :id', [':id' => $id]);
    }

    public function revokeAllForUser(int $userId, ?int $exceptId = null): int
    {
        $sql = 'UPDATE user_sessions SET revoked_at = :now WHERE user_id = :uid AND revoked_at IS NULL';
        $params = [':now' => date('Y-m-d H:i:s'), ':uid' => $userId];
        if ($exceptId !== null) {
            $sql .= ' AND id <> :except';
            $params[':except'] = $exceptId;
        }
        return $this->execute($sql, $params);
    }
}
