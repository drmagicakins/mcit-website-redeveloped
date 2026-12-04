<?php
declare(strict_types=1);

namespace App\Services;

use App\Repositories\TwoFactorRepository;
use App\Repositories\UserRepository;
use App\Security\AuditLogger;
use App\Security\Totp;

/**
 * TOTP two-factor authentication.
 *
 * Secrets are encrypted at rest with sodium (or AES-256-GCM via openssl
 * as a fallback) using a key derived from APP_SECRET. Recovery codes are
 * stored only as hashes.
 */
final class TwoFactorService
{
    public function __construct(
        private ?TwoFactorRepository $repo = null,
        private ?UserRepository $users = null
    ) {
        $this->repo  ??= new TwoFactorRepository();
        $this->users ??= new UserRepository();
    }

    /** Start enrolment: generate and persist an unconfirmed secret. */
    public function beginEnrolment(int $userId, string $email): array
    {
        $secret = Totp::generateSecret();
        $this->repo->saveSecret($userId, self::encrypt($secret));

        return [
            'secret' => $secret,
            'uri'    => Totp::provisioningUri($secret, $email, 'MCIT Client Area'),
        ];
    }

    /** Confirm enrolment with the first valid code; returns recovery codes. */
    public function confirmEnrolment(int $userId, string $code): ?array
    {
        $row = $this->repo->forUser($userId);
        if (!$row || !empty($row['confirmed_at'])) {
            return null;
        }
        $secret = self::decrypt((string) $row['secret']);
        if ($secret === '' || !Totp::verify($secret, $code)) {
            return null;
        }

        $codes = [];
        $hashes = [];
        for ($i = 0; $i < 8; $i++) {
            $plain = strtoupper(bin2hex(random_bytes(4)));
            $codes[] = substr($plain, 0, 4) . '-' . substr($plain, 4, 4);
            $hashes[] = hash('sha256', preg_replace('/[^A-Z0-9]/', '', $plain) ?? '');
        }

        $this->repo->confirm($userId, json_encode($hashes));
        AuditLogger::log('2fa.enabled', ['user_id' => $userId]);

        return ['recovery_codes' => $codes];
    }

    public function isEnabled(int $userId): bool
    {
        $row = $this->repo->forUser($userId);
        return $row !== null && !empty($row['confirmed_at']);
    }

    /** Verify a TOTP code or a recovery code for an already-enrolled user. */
    public function verify(int $userId, string $code): bool
    {
        $row = $this->repo->forUser($userId);
        if (!$row || empty($row['confirmed_at'])) {
            return false;
        }

        $secret = self::decrypt((string) $row['secret']);
        if ($secret !== '' && Totp::verify($secret, $code)) {
            $this->repo->markUsed($userId);
            return true;
        }

        return $this->useRecoveryCode($userId, $row, $code);
    }

    private function useRecoveryCode(int $userId, array $row, string $code): bool
    {
        $normalized = preg_replace('/[^A-Z0-9]/i', '', $code) ?? '';
        if (strlen($normalized) < 8) {
            return false;
        }
        $hashes = json_decode((string) ($row['recovery_codes'] ?? '[]'), true);
        if (!is_array($hashes)) {
            return false;
        }
        $needle = hash('sha256', strtoupper($normalized));
        foreach ($hashes as $index => $hash) {
            if (hash_equals((string) $hash, $needle)) {
                unset($hashes[$index]);
                (new TwoFactorRepository())->saveRecoveryCodes($userId, json_encode(array_values($hashes)));
                $this->repo->markUsed($userId);
                AuditLogger::log('2fa.recovery_code_used', ['user_id' => $userId]);
                return true;
            }
        }
        return false;
    }

    public function disable(int $userId): void
    {
        $this->repo->remove($userId);
        AuditLogger::log('2fa.disabled', ['user_id' => $userId]);
    }

    // ---- Encryption helpers ---------------------------------------

    public static function encrypt(string $plain): string
    {
        $key = self::key();
        if (function_exists('sodium_crypto_secretbox')) {
            $nonce = random_bytes(SODIUM_CRYPTO_SECRETBOX_NONCEBYTES);
            $cipher = sodium_crypto_secretbox($plain, $nonce, $key);
            return 's1:' . base64_encode($nonce . $cipher);
        }
        $iv = random_bytes(12);
        $tag = '';
        $cipher = openssl_encrypt($plain, 'aes-256-gcm', $key, OPENSSL_RAW_DATA, $iv, $tag);
        return 's2:' . base64_encode($iv . $tag . $cipher);
    }

    public static function decrypt(string $payload): string
    {
        $key = self::key();
        if (str_starts_with($payload, 's1:')) {
            $raw = base64_decode(substr($payload, 3), true);
            if ($raw === false || strlen($raw) <= SODIUM_CRYPTO_SECRETBOX_NONCEBYTES) {
                return '';
            }
            $nonce  = substr($raw, 0, SODIUM_CRYPTO_SECRETBOX_NONCEBYTES);
            $cipher = substr($raw, SODIUM_CRYPTO_SECRETBOX_NONCEBYTES);
            $plain  = sodium_crypto_secretbox_open($cipher, $nonce, $key);
            return $plain === false ? '' : $plain;
        }
        if (str_starts_with($payload, 's2:')) {
            $raw = base64_decode(substr($payload, 3), true);
            if ($raw === false || strlen($raw) < 28) {
                return '';
            }
            $iv    = substr($raw, 0, 12);
            $tag   = substr($raw, 12, 16);
            $cipher = substr($raw, 28);
            $plain = openssl_decrypt($cipher, 'aes-256-gcm', $key, OPENSSL_RAW_DATA, $iv, $tag);
            return $plain === false ? '' : $plain;
        }
        return '';
    }

    private static function key(): string
    {
        $secret = getenv('APP_SECRET') ?: hash('sha256', APP_ROOT . '|mcit-client-area');
        return hash('sha256', $secret, true);
    }
}
