<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Central PDO connection. One instance per request; every repository
 * receives this object — no class ever constructs its own PDO.
 */
final class Database
{
    private static ?\PDO $pdo = null;

    public static function pdo(): \PDO
    {
        if (self::$pdo instanceof \PDO) {
            return self::$pdo;
        }

        $options = [
            \PDO::ATTR_ERRMODE            => \PDO::ERRMODE_EXCEPTION,
            \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
            \PDO::ATTR_EMULATE_PREPARES   => false,
            \PDO::ATTR_STRINGIFY_FETCHES  => false,
        ];

        if (DB_DRIVER === 'sqlite') {
            $dsn = 'sqlite:' . DB_SQLITE_PATH;
            $pdo = new \PDO($dsn, null, null, $options);
            $pdo->exec('PRAGMA foreign_keys = ON');
        } else {
            $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=%s', DB_HOST, DB_PORT, DB_NAME, DB_CHARSET);
            $pdo = new \PDO($dsn, DB_USER, DB_PASSWORD, $options);
        }

        return self::$pdo = $pdo;
    }

    public static function driver(): string
    {
        return DB_DRIVER;
    }

    public static function isConfigured(): bool
    {
        if (DB_DRIVER === 'sqlite') {
            return is_file(DB_SQLITE_PATH);
        }
        return DB_NAME !== '' && DB_USER !== '';
    }

    public static function reset(): void
    {
        self::$pdo = null;
    }
}
