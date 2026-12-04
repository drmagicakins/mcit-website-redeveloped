<?php
declare(strict_types=1);

namespace App\Security;

/**
 * Session-bound CSRF tokens.
 *
 * One token per session, compared with hash_equals (timing safe).
 * Every state-changing request (POST/PUT/PATCH/DELETE) is checked by the
 * VerifyCsrfToken middleware; any failure aborts with a 419 page.
 */
final class Csrf
{
    public static function token(): string
    {
        if (empty($_SESSION['_csrf'])) {
            $_SESSION['_csrf'] = bin2hex(random_bytes(32));
        }
        return (string) $_SESSION['_csrf'];
    }

    public static function check(?string $token): bool
    {
        if (!is_string($token) || $token === '' || empty($_SESSION['_csrf'])) {
            return false;
        }
        return hash_equals((string) $_SESSION['_csrf'], $token);
    }

    public static function rotate(): void
    {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }
}
