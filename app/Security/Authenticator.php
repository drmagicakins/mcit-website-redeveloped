<?php
declare(strict_types=1);

namespace App\Security;

use App\Repositories\UserRepository;

/**
 * Authentication service for the customer portal.
 *
 * - password_hash / password_verify (bcrypt by default, via PASSWORD_DEFAULT)
 * - rehash on login when algorithm parameters change
 * - session regeneration on success
 * - session row per device so customers can review/revoke sessions
 * - login attempts recorded for throttling + audit
 */
final class Authenticator
{
    public function __construct(private ?UserRepository $users = null)
    {
        $this->users ??= new UserRepository();
    }

    /**
     * Verify credentials (without establishing a session — the controller
     * decides whether 2FA is required first).
     *
     * @return array{ok:bool,user?:array,reason?:string}
     */
    public function verifyCredentials(string $email, string $password): array
    {
        $user = $this->users->findByEmail($email);
        if (!$user) {
            // Constant-ish time: still run a hash to reduce user enumeration timing.
            password_verify($password, '$2y$12$usesomesillystringfore7hnbRJHxXVLeakoG8K30oukPsA.ztMG');
            return ['ok' => false, 'reason' => 'invalid'];
        }

        if (!password_verify($password, (string) $user['password_hash'])) {
            return ['ok' => false, 'reason' => 'invalid'];
        }

        if (password_needs_rehash((string) $user['password_hash'], PASSWORD_DEFAULT)) {
            $this->users->setPassword((int) $user['id'], $password);
        }

        if (($user['status'] ?? 'active') !== 'active') {
            return ['ok' => false, 'reason' => 'inactive', 'user' => $user];
        }

        return ['ok' => true, 'user' => $user];
    }

    /** Establish the authenticated session. */
    public function login(array $user, bool $remember = false, array $meta = []): void
    {
        // Prevent session fixation.
        \App\Services\SessionService::regenerate();
        Csrf::rotate();

        $_SESSION['user_id']   = (int) $user['id'];
        $_SESSION['_auth_at']  = time();
        $_SESSION['_fp']       = self::fingerprint();

        if ($remember) {
            $_SESSION['_remember'] = true;
        }

        $this->users->recordLogin((int) $user['id'], $meta['ip'] ?? client_ip(), $meta['ua'] ?? ($_SERVER['HTTP_USER_AGENT'] ?? ''));

        $sessionId = (new \App\Repositories\SessionRepository())->create(
            (int) $user['id'],
            $_SESSION['_fp'],
            $meta['ip'] ?? client_ip(),
            $meta['ua'] ?? ($_SERVER['HTTP_USER_AGENT'] ?? '')
        );
        $_SESSION['_session_row'] = $sessionId;

        AuthContext::set($user, (new \App\Repositories\CustomerRepository())->forUser((int) $user['id']), $sessionId);
    }

    public function logout(bool $everywhere = false): void
    {
        $userId = (int) ($_SESSION['user_id'] ?? 0);
        $sessionRow = (int) ($_SESSION['_session_row'] ?? 0);

        if ($userId) {
            $sessions = new \App\Repositories\SessionRepository();
            if ($everywhere) {
                $sessions->revokeAllForUser($userId);
            } elseif ($sessionRow) {
                $sessions->revoke($sessionRow);
            }
            AuditLogger::log('logout', ['user_id' => $userId]);
        }

        \App\Services\SessionService::destroy();
    }

    public static function fingerprint(): string
    {
        return hash('sha256', ($_SERVER['HTTP_USER_AGENT'] ?? '') . '|' . self::uaLanguage());
    }

    private static function uaLanguage(): string
    {
        return substr((string) ($_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? ''), 0, 40);
    }
}
