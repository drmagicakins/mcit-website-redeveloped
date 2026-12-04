<?php
declare(strict_types=1);

namespace App\Security;

/**
 * Server-side authorization gate. Every ability check is resolved here,
 * so the rules live in one auditable place. This is the app-wide default
 * (a customer may act on resources they own); ownership is verified by
 * repositories before this is consulted.
 */
final class Gate
{
    private static ?array $user = null;

    public static function setUser(?array $user): void
    {
        self::$user = $user;
    }

    public static function user(): ?array
    {
        return self::$user;
    }

    public static function allows(string $ability): bool
    {
        if (self::$user === null) {
            return false;
        }

        // Customer portal: authenticated, email-verified customers may use
        // the customer abilities. Administrative abilities are explicitly
        // denied here — the future admin app has its own authorization.
        if (in_array($ability, self::$adminAbilities, true)) {
            return false;
        }

        if (!self::isVerified()) {
            return in_array($ability, ['view.onboarding', 'account.verify', 'auth.logout'], true);
        }

        return true;
    }

    private static array $adminAbilities = [
        'admin.access', 'admin.manage_customers', 'admin.manage_invoices',
        'admin.manage_projects', 'admin.reply_tickets', 'admin.manage_hosting',
    ];

    public static function isVerified(): bool
    {
        return !empty(self::$user['email_verified_at']);
    }
}
