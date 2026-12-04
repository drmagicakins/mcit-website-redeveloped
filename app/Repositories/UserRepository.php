<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Core\Repository;

/**
 * users table. All lookup methods accept/return the full row; callers
 * receive arrays rather than objects so sessions can serialise cleanly.
 */
final class UserRepository extends Repository
{
    public function findById(int $id): ?array
    {
        return $this->fetch('SELECT * FROM users WHERE id = ? AND deleted_at IS NULL', [$id]);
    }

    public function findByEmail(string $email): ?array
    {
        return $this->fetch('SELECT * FROM users WHERE email = ? AND deleted_at IS NULL', [strtolower(trim($email))]);
    }

    public function emailExists(string $email, ?int $exceptId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM users WHERE email = ? AND deleted_at IS NULL';
        $params = [strtolower(trim($email))];
        if ($exceptId !== null) {
            $sql .= ' AND id <> ?';
            $params[] = $exceptId;
        }
        return (int) $this->fetchValue($sql, $params) > 0;
    }

    /**
     * @return array{id:int,email:string}
     */
    public function create(array $data): array
    {
        $id = $this->insert('users', [
            'first_name'        => $data['first_name'],
            'last_name'         => $data['last_name'],
            'email'             => strtolower(trim($data['email'])),
            'phone'             => $data['phone'] ?? null,
            'password_hash'     => password_hash($data['password'], PASSWORD_DEFAULT),
            'status'            => 'active',
            'email_verified_at' => $data['email_verified_at'] ?? null,
            'must_change_password' => 0,
            'locale'            => 'en',
            'timezone'          => APP_TIMEZONE,
            'created_at'        => date('Y-m-d H:i:s'),
            'updated_at'        => date('Y-m-d H:i:s'),
        ]);

        return ['id' => $id, 'email' => strtolower(trim($data['email']))];
    }

    public function setPassword(int $id, string $plain): void
    {
        $this->update('users', [
            'password_hash' => password_hash($plain, PASSWORD_DEFAULT),
            'updated_at'    => date('Y-m-d H:i:s'),
        ], 'id = :id', [':id' => $id]);
    }

    public function markEmailVerified(int $id): void
    {
        $this->update('users', [
            'email_verified_at' => date('Y-m-d H:i:s'),
            'updated_at'        => date('Y-m-d H:i:s'),
        ], 'id = :id', [':id' => $id]);
    }

    public function recordLogin(int $id, string $ip, string $userAgent): void
    {
        $this->update('users', [
            'last_login_at'      => date('Y-m-d H:i:s'),
            'last_login_ip'      => substr($ip, 0, 45),
            'failed_login_count' => 0,
            'locked_until'       => null,
            'updated_at'         => date('Y-m-d H:i:s'),
        ], 'id = :id', [':id' => $id]);

        $this->insert('login_history', [
            'user_id'     => $id,
            'ip_address'  => substr($ip, 0, 45),
            'user_agent'  => substr($userAgent, 0, 500),
            'browser'     => \App\Support\DeviceInfo::browser($userAgent),
            'platform'    => \App\Support\DeviceInfo::platform($userAgent),
            'location'    => null,
            'successful'  => 1,
            'created_at'  => date('Y-m-d H:i:s'),
        ]);
    }

    public function recordFailedLogin(string $email, string $ip, string $reason): void
    {
        $this->insert('login_attempts', [
            'email'      => substr(strtolower(trim($email)), 0, 190),
            'ip_address' => substr($ip, 0, 45),
            'successful' => 0,
            'reason'     => substr($reason, 0, 60),
        ]);

        $user = $this->findByEmail($email);
        if ($user) {
            $count = (int) ($user['failed_login_count'] ?? 0) + 1;
            $this->update('users', [
                'failed_login_count' => $count,
                'locked_until'       => $count >= 8 ? date('Y-m-d H:i:s', time() + 900) : null,
                'updated_at'         => date('Y-m-d H:i:s'),
            ], 'id = :id', [':id' => (int) $user['id']]);

            $this->insert('login_history', [
                'user_id'    => (int) $user['id'],
                'ip_address' => substr($ip, 0, 45),
                'successful' => 0,
                'location'   => null,
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        }
    }

    public function isLocked(array $user): bool
    {
        return !empty($user['locked_until']) && strtotime((string) $user['locked_until']) > time();
    }

    public function latestSuccessfulLogins(int $userId, int $limit = 10): array
    {
        return $this->fetchAll(
            'SELECT * FROM login_history WHERE user_id = ? AND successful = 1 ORDER BY created_at DESC LIMIT ' . (int) $limit,
            [$userId]
        );
    }

    public function updateProfileFields(int $id, array $fields): void
    {
        $allowed = ['first_name', 'last_name', 'phone', 'timezone', 'locale'];
        $data = [];
        foreach ($allowed as $key) {
            if (array_key_exists($key, $fields)) {
                $data[$key] = $fields[$key];
            }
        }
        if ($data === []) {
            return;
        }
        $data['updated_at'] = date('Y-m-d H:i:s');
        $this->update('users', $data, 'id = :id', [':id' => $id]);
    }

    public function updateEmail(int $id, string $newEmail): void
    {
        $this->update('users', [
            'email'             => strtolower(trim($newEmail)),
            'email_verified_at' => null,
            'updated_at'        => date('Y-m-d H:i:s'),
        ], 'id = :id', [':id' => $id]);
    }

    public function deactivate(int $id): void
    {
        $this->update('users', [
            'status'     => 'deactivated',
            'deleted_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ], 'id = :id', [':id' => $id]);
    }
}
