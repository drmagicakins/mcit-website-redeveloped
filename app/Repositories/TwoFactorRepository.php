<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Core\Repository;

final class TwoFactorRepository extends Repository
{
    public function forUser(int $userId): ?array
    {
        return $this->fetch('SELECT * FROM two_factor_auth WHERE user_id = ?', [$userId]);
    }

    public function saveSecret(int $userId, string $encryptedSecret): void
    {
        $existing = $this->forUser($userId);
        if ($existing) {
            $this->update('two_factor_auth', [
                'secret'       => $encryptedSecret,
                'confirmed_at' => null,
                'recovery_codes' => null,
                'updated_at'   => date('Y-m-d H:i:s'),
            ], 'user_id = :uid', [':uid' => $userId]);
            return;
        }
        $this->insert('two_factor_auth', [
            'user_id'    => $userId,
            'secret'     => $encryptedSecret,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public function confirm(int $userId, string $hashedRecoveryCodes): void
    {
        $this->update('two_factor_auth', [
            'confirmed_at'   => date('Y-m-d H:i:s'),
            'recovery_codes' => $hashedRecoveryCodes,
            'updated_at'     => date('Y-m-d H:i:s'),
        ], 'user_id = :uid', [':uid' => $userId]);

        $this->execute('UPDATE users SET two_factor_enabled_at = ? WHERE id = ?', [date('Y-m-d H:i:s'), $userId]);
    }

    public function remove(int $userId): void
    {
        $this->execute('DELETE FROM two_factor_auth WHERE user_id = ?', [$userId]);
        $this->execute('UPDATE users SET two_factor_enabled_at = NULL WHERE id = ?', [$userId]);
    }

    public function saveRecoveryCodes(int $userId, string $hashedCodes): void
    {
        $this->update('two_factor_auth', ['recovery_codes' => $hashedCodes, 'updated_at' => date('Y-m-d H:i:s')], 'user_id = :uid', [':uid' => $userId]);
    }

    public function markUsed(int $userId): void
    {
        $this->execute('UPDATE two_factor_auth SET last_used_at = ? WHERE user_id = ?', [date('Y-m-d H:i:s'), $userId]);
    }
}
