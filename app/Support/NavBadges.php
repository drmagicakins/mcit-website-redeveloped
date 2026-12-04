<?php
declare(strict_types=1);

namespace App\Support;

use App\Repositories\InvoiceRepository;
use App\Repositories\NotificationRepository;
use App\Repositories\TicketRepository;

/**
 * Sidebar / topbar counters. Resolved once per request (memoised) so a
 * page with a sidebar does not re-run these COUNT queries repeatedly.
 */
final class NavBadges
{
    private static ?array $cache = null;
    private static ?int $userId = null;

    public static function counts(): array
    {
        $userId = \App\Security\AuthContext::id();
        if ($userId <= 0) {
            return [];
        }
        if (self::$cache !== null && self::$userId === $userId) {
            return self::$cache;
        }

        self::$userId = $userId;
        try {
            self::$cache = [
                'invoices'      => (new InvoiceRepository())->openCount($userId),
                'tickets'       => (new TicketRepository())->openCount($userId),
                'notifications' => (new NotificationRepository())->unreadCount($userId),
            ];
        } catch (\Throwable) {
            self::$cache = ['invoices' => 0, 'tickets' => 0, 'notifications' => 0];
        }
        return self::$cache;
    }

    public static function reset(): void
    {
        self::$cache = null;
        self::$userId = null;
    }
}
