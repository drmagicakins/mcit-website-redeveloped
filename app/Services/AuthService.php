<?php
declare(strict_types=1);

namespace App\Services;

use App\Repositories\CustomerRepository;
use App\Repositories\UserRepository;
use App\Security\AuthContext;

/**
 * Convenience read-only facade over the current authenticated identity.
 *
 * AuthContext is populated by the auth middleware on every request; this
 * class simply exposes the same data through a familiar, framework-free API
 * (user(), id(), isVerified() ...) so views and controllers never touch the
 * session directly. It performs no login/logout side effects of its own —
 * those live in App\Security\Authenticator.
 */
final class AuthService
{
    private static ?array $cache = null;
    private static ?int $cacheId = null;

    /** The authenticated user row, or null for a guest. */
    public static function user(): ?array
    {
        return AuthContext::user();
    }

    /** The authenticated user id, or 0 for a guest. */
    public static function id(): int
    {
        return AuthContext::id();
    }

    public static function check(): bool
    {
        return AuthContext::check();
    }

    public static function guest(): bool
    {
        return !AuthContext::check();
    }

    public static function isVerified(): bool
    {
        return AuthContext::isVerified();
    }

    public static function hasTwoFactor(): bool
    {
        return AuthContext::hasTwoFactor();
    }

    /** The customer profile row for the signed-in user, if any. */
    public static function profile(): ?array
    {
        return AuthContext::profile();
    }

    public static function name(): string
    {
        return AuthContext::name();
    }

    public static function firstName(): string
    {
        return AuthContext::firstName();
    }

    /**
     * Load a user row by id (cached per request). Used where a controller
     * needs a fresh copy of the record it did not receive via middleware.
     */
    public static function find(int $id): ?array
    {
        if (self::$cache !== null && self::$cacheId === $id) {
            return self::$cache;
        }
        $user = (new UserRepository())->findById($id);
        self::$cache   = $user;
        self::$cacheId = $id;
        return $user;
    }

    /** Forget any cached copy (after a profile/email change). */
    public static function forget(int $id): void
    {
        if (self::$cacheId === $id) {
            self::$cache   = null;
            self::$cacheId = null;
        }
    }

    /**
     * Re-read identity from the database and refresh the request context.
     * Call after updating the signed-in user (profile, email, 2FA toggles)
     * so the rest of the request renders the new values.
     */
    public static function refresh(): void
    {
        $id = AuthContext::id();
        if ($id <= 0) {
            return;
        }
        $user = (new UserRepository())->findById($id);
        if ($user) {
            AuthContext::set(
                $user,
                (new CustomerRepository())->forUser($id),
                AuthContext::sessionId()
            );
            self::$cache   = $user;
            self::$cacheId = $id;
        }
    }
}
