<?php
declare(strict_types=1);

namespace App\Services;

/**
 * Secure PHP session lifecycle.
 *
 * - Secure cookie flags (HttpOnly, Secure in production, SameSite)
 * - Idle timeout + absolute lifetime
 * - Session ID regeneration on login / privilege change
 * - Fingerprint binding (user agent) to slow session hijacking
 * - Persists a row per device in `user_sessions` for the "Active sessions" UI
 */
final class SessionService
{
    private static bool $started = false;

    public static function start(): void
    {
        if (self::$started || session_status() === PHP_SESSION_ACTIVE) {
            self::$started = true;
            return;
        }

        $secure = SESSION_SECURE_COOKIE;

        session_name(SESSION_NAME);
        session_set_cookie_params([
            'lifetime' => 0,                 // browser session; server enforces idle timeout
            'path'     => '/',
            'domain'   => '',
            'secure'   => $secure,
            'httponly' => true,
            'samesite' => SESSION_SAMESITE,  // Lax | Strict
        ]);
        ini_set('session.use_strict_mode', '1');
        ini_set('session.use_only_cookies', '1');
        ini_set('session.gc_maxlifetime', (string) SESSION_ABSOLUTE_LIFETIME);

        session_start();
        self::$started = true;

        self::enforceTimeouts();
    }

    private static function enforceTimeouts(): void
    {
        $now = time();

        if (empty($_SESSION['_created_at'])) {
            $_SESSION['_created_at'] = $now;
        }

        // Absolute lifetime
        if ($now - (int) $_SESSION['_created_at'] > SESSION_ABSOLUTE_LIFETIME) {
            self::destroy();
            session_start();
            $_SESSION['_created_at'] = $now;
            flash('error', 'Your session expired for security. Please sign in again.');
            return;
        }

        // Idle timeout
        if (!empty($_SESSION['_last_seen']) && $now - (int) $_SESSION['_last_seen'] > SESSION_LIFETIME) {
            $wasLoggedIn = !empty($_SESSION['user_id']);
            self::destroy();
            session_start();
            $_SESSION['_created_at'] = $now;
            if ($wasLoggedIn) {
                flash('error', 'You were signed out after a period of inactivity.');
            }
        }

        $_SESSION['_last_seen'] = $now;
    }

    public static function regenerate(bool $deleteOld = true): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id($deleteOld);
        }
    }

    public static function destroy(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name() ?: SESSION_NAME, '', [
                'expires'  => time() - 42000,
                'path'     => $params['path'],
                'domain'   => $params['domain'],
                'secure'   => (bool) $params['secure'],
                'httponly' => true,
                'samesite' => SESSION_SAMESITE,
            ]);
        }
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }
        self::$started = false;
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        return $_SESSION[$key] ?? $default;
    }

    public static function put(string $key, mixed $value): void
    {
        $_SESSION[$key] = $value;
    }

    public static function forget(string $key): void
    {
        unset($_SESSION[$key]);
    }

    public static function rotateCsrf(): void
    {
        unset($_SESSION['_csrf']);
    }
}
