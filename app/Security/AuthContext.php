<?php
declare(strict_types=1);

namespace App\Security;

/**
 * Authenticated request context.
 * Populated by the AuthMiddleware after the session is validated; the
 * identity is re-read from the database on every request so a suspended
 * or deactivated account loses access immediately.
 */
final class AuthContext
{
    private static ?array $user = null;
    private static ?array $profile = null;
    private static ?int $sessionId = null;

    public static function set(?array $user, ?array $profile = null, ?int $sessionId = null): void
    {
        self::$user      = $user;
        self::$profile   = $profile;
        self::$sessionId = $sessionId;
        Gate::setUser($user);
    }

    public static function user(): ?array
    {
        return self::$user;
    }

    public static function profile(): ?array
    {
        return self::$profile;
    }

    public static function sessionId(): ?int
    {
        return self::$sessionId;
    }

    public static function id(): int
    {
        return (int) (self::$user['id'] ?? 0);
    }

    public static function customerId(): ?int
    {
        if (self::$profile && !empty(self::$profile['customer_id'])) {
            return (int) self::$profile['customer_id'];
        }
        return null;
    }

    public static function check(): bool
    {
        return self::$user !== null;
    }

    public static function isVerified(): bool
    {
        return !empty(self::$user['email_verified_at']);
    }

    public static function name(): string
    {
        $u = self::$user;
        if (!$u) {
            return 'Guest';
        }
        $name = trim(($u['first_name'] ?? '') . ' ' . ($u['last_name'] ?? ''));
        return $name !== '' ? $name : (string) ($u['email'] ?? 'Customer');
    }

    public static function firstName(): string
    {
        return (string) (self::$user['first_name'] ?? 'there');
    }

    public static function hasTwoFactor(): bool
    {
        return !empty(self::$user['two_factor_enabled_at']);
    }
}
