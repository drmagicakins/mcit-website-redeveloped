<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Core\Repository;

/**
 * Email verification and password reset tokens.
 * Only a SHA-256 hash of each token is stored — the plaintext token is
 * only ever placed in the emailed link, never in the database.
 */
final class TokenRepository extends Repository
{
    public function createEmailVerification(int $userId, string $plainToken, int $ttlSeconds = 86400): void
    {
        // Keep only the newest verification token per account.
        $this->execute('DELETE FROM email_verifications WHERE user_id = ?', [$userId]);
        $this->insert('email_verifications', [
            'user_id'    => $userId,
            'token_hash' => hash('sha256', $plainToken),
            'expires_at' => date('Y-m-d H:i:s', time() + $ttlSeconds),
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public function findEmailVerification(string $plainToken): ?array
    {
        $row = $this->fetch('SELECT * FROM email_verifications WHERE token_hash = ?', [hash('sha256', $plainToken)]);
        if (!$row) {
            return null;
        }
        if ($row['used_at'] !== null || strtotime((string) $row['expires_at']) < time()) {
            return null;
        }
        return $row;
    }

    public function consumeEmailVerification(int $id): void
    {
        $this->execute('UPDATE email_verifications SET used_at = ? WHERE id = ?', [date('Y-m-d H:i:s'), $id]);
    }

    public function createPasswordReset(int $userId, string $plainToken, string $ip, int $ttlSeconds = 3600): void
    {
        // Invalidate any earlier outstanding tokens.
        $this->execute('UPDATE password_resets SET used_at = ? WHERE user_id = ? AND used_at IS NULL', [date('Y-m-d H:i:s'), $userId]);
        $this->insert('password_resets', [
            'user_id'    => $userId,
            'token_hash' => hash('sha256', $plainToken),
            'expires_at' => date('Y-m-d H:i:s', time() + $ttlSeconds),
            'ip_address' => substr($ip, 0, 45),
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public function findPasswordReset(string $plainToken): ?array
    {
        $row = $this->fetch('SELECT * FROM password_resets WHERE token_hash = ?', [hash('sha256', $plainToken)]);
        if (!$row) {
            return null;
        }
        if ($row['used_at'] !== null || strtotime((string) $row['expires_at']) < time()) {
            return null;
        }
        return $row;
    }

    public function consumePasswordReset(int $id): void
    {
        $this->execute('UPDATE password_resets SET used_at = ? WHERE id = ?', [date('Y-m-d H:i:s'), $id]);
    }
}
