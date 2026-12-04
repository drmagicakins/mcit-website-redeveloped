<?php
declare(strict_types=1);

namespace App\Security;

use App\Core\Database;

/**
 * Database-backed rate limiter (works across multiple PHP workers).
 *
 * Keyed by a purpose + identity (IP, email, user id) and a sliding
 * window. Used for login, registration, password reset, verification
 * resend, ticket creation and other abuse-prone endpoints.
 */
final class RateLimiter
{
    /**
     * Record an attempt and return true if the action is still allowed.
     *
     * @param string $key       e.g. "login:1.2.3.4" or "reset:user@x.com"
     * @param int    $max       max attempts within the window
     * @param int    $windowSec sliding window length in seconds
     */
    public static function attempt(string $key, int $max = 5, int $windowSec = 900): bool
    {
        $key  = substr($key, 0, 190);
        $now  = time();
        $from = $now - $windowSec;

        try {
            $db = Database::pdo();
            // Clear expired rows for this key occasionally.
            $db->prepare('DELETE FROM rate_limits WHERE key_hash = ? AND attempted_at < ?')
               ->execute([hash('sha256', $key), $from]);

            $stmt = $db->prepare('SELECT COUNT(*) FROM rate_limits WHERE key_hash = ? AND attempted_at >= ?');
            $stmt->execute([hash('sha256', $key), $from]);
            $count = (int) $stmt->fetchColumn();

            if ($count >= $max) {
                return false;
            }

            $db->prepare('INSERT INTO rate_limits (key_hash, attempted_at) VALUES (?, ?)')
               ->execute([hash('sha256', $key), $now]);
            return true;
        } catch (\Throwable $e) {
            // Fail open on infrastructure error, but log it — a DB outage
            // must not lock every customer out.
            \App\Core\ErrorLog::write('rate-limit.log', date('c') . ' ' . $e->getMessage() . "\n");
            return true;
        }
    }

    /** Number of attempts remaining in the current window (for UI hints). */
    public static function remaining(string $key, int $max = 5, int $windowSec = 900): int
    {
        try {
            $db = Database::pdo();
            $stmt = $db->prepare('SELECT COUNT(*) FROM rate_limits WHERE key_hash = ? AND attempted_at >= ?');
            $stmt->execute([hash('sha256', substr($key, 0, 190)), time() - $windowSec]);
            return max(0, $max - (int) $stmt->fetchColumn());
        } catch (\Throwable) {
            return $max;
        }
    }

    public static function clear(string $key): void
    {
        try {
            Database::pdo()->prepare('DELETE FROM rate_limits WHERE key_hash = ?')
                ->execute([hash('sha256', substr($key, 0, 190))]);
        } catch (\Throwable) {
        }
    }
}
