<?php
declare(strict_types=1);

namespace App\Security;

use App\Repositories\AuditLogRepository;

/**
 * Append-only audit trail for security-relevant events.
 *
 * Call sites use one of two forms:
 *   AuditLogger::log('login.succeeded', ['user_id' => 5]);
 *   AuditLogger::log('password.changed', 5, ['field' => 'password']);
 *
 * Never logs passwords, tokens, card data or other secrets — any context
 * key that looks sensitive is stripped before it is persisted.
 */
final class AuditLogger
{
    private const SENSITIVE = ['password', 'password_confirm', 'password_confirmation', '_token', 'csrf', 'token', 'secret', 'card', 'cvv', 'authorization'];

    public static function log(string $event, array|int|null $contextOrUserId = [], array $extra = []): void
    {
        try {
            $userId  = (int) ($_SESSION['user_id'] ?? 0);
            $context = [];

            if (is_int($contextOrUserId)) {
                $userId  = $contextOrUserId;
                $context = $extra;
            } elseif (is_array($contextOrUserId)) {
                $context = $contextOrUserId;
                if (isset($context['user_id'])) {
                    $userId = (int) $context['user_id'];
                    unset($context['user_id']);
                }
            }

            // Strip sensitive keys.
            foreach (array_keys($context) as $key) {
                foreach (self::SENSITIVE as $needle) {
                    if (stripos((string) $key, $needle) !== false) {
                        unset($context[$key]);
                        break;
                    }
                }
            }

            (new AuditLogRepository())->record([
                'user_id'    => $userId > 0 ? $userId : null,
                'event'      => substr($event, 0, 120),
                'context'    => $context ? json_encode($context, JSON_UNESCAPED_SLASHES) : null,
                'ip_address' => substr(client_ip(), 0, 45),
                'user_agent' => substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 500),
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable $e) {
            \App\Core\ErrorLog::write('audit.log', date('c') . ' ' . $e->getMessage() . "\n");
        }
    }
}
