<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\Database;

/**
 * Application settings (the `settings` table), loaded once per request.
 * Values are maintained by administrators in the future admin app.
 */
final class Settings
{
    private static ?array $cache = null;

    public static function get(string $key, mixed $default = null): mixed
    {
        self::load();
        return self::$cache[$key] ?? $default;
    }

    public static function all(): array
    {
        self::load();
        return self::$cache;
    }

    private static function load(): void
    {
        if (self::$cache !== null) {
            return;
        }
        try {
            $rows = Database::pdo()->query('SELECT setting_key, setting_value FROM settings')->fetchAll(\PDO::FETCH_ASSOC);
            $map = [];
            foreach ($rows as $row) {
                $map[$row['setting_key']] = $row['setting_value'];
            }
            self::$cache = $map;
        } catch (\Throwable) {
            self::$cache = [];
        }
    }

    public static function clearCache(): void
    {
        self::$cache = null;
    }
}
