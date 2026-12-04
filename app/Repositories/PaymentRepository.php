<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Core\Repository;

/**
 * payments + payment_transactions + payment_webhooks.
 * Raw card data is never stored anywhere in this application.
 */
final class PaymentRepository extends Repository
{
    public function allForUser(int $userId): array
    {
        return $this->fetchAll(
            'SELECT p.*, i.invoice_number FROM payments p
             LEFT JOIN invoices i ON i.id = p.invoice_id
             WHERE p.user_id = ? ORDER BY p.created_at DESC',
            [$userId]
        );
    }

    public function findForUser(int $id, int $userId): ?array
    {
        return $this->fetch('SELECT * FROM payments WHERE id = ? AND user_id = ?', [$id, $userId]);
    }

    public function findByReference(string $reference): ?array
    {
        return $this->fetch('SELECT * FROM payments WHERE reference = ?', [$reference]);
    }

    public function findByGatewayReference(string $gateway, string $gatewayReference): ?array
    {
        return $this->fetch('SELECT * FROM payments WHERE gateway = ? AND gateway_reference = ?', [$gateway, $gatewayReference]);
    }

    public function successfulForInvoice(int $invoiceId): array
    {
        return $this->fetchAll(
            "SELECT * FROM payments WHERE invoice_id = ? AND status = 'successful' ORDER BY paid_at DESC",
            [$invoiceId]
        );
    }

    public function successfulTotalForInvoice(int $invoiceId): float
    {
        return (float) $this->fetchValue(
            "SELECT COALESCE(SUM(amount),0) FROM payments WHERE invoice_id = ? AND status = 'successful'",
            [$invoiceId]
        );
    }

    public function create(array $data): int
    {
        $data += ['created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')];
        return $this->insert('payments', $data);
    }

    public function updateStatus(int $id, string $status, ?string $failureReason = null, ?string $paidAt = null): void
    {
        $this->update('payments', [
            'status'         => $status,
            'failure_reason' => $failureReason,
            'paid_at'        => $status === 'successful' ? ($paidAt ?? date('Y-m-d H:i:s')) : null,
            'updated_at'     => date('Y-m-d H:i:s'),
        ], 'id = :id', [':id' => $id]);
    }

    public function logTransaction(int $paymentId, string $event, array|string|null $payload, string $ip = ''): void
    {
        $this->insert('payment_transactions', [
            'payment_id' => $paymentId,
            'event'      => $event,
            'payload'    => is_array($payload) ? json_encode($payload, JSON_UNESCAPED_SLASHES) : (string) $payload,
            'ip_address' => substr($ip, 0, 45),
        ]);
    }

    /**
     * Idempotent webhook ledger. Returns false when the event was already
     * processed — the caller then acknowledges without re-applying effects.
     */
    public function recordWebhook(string $gateway, string $eventId, ?string $eventType, array $payload): bool
    {
        $existing = $this->fetch(
            'SELECT id FROM payment_webhooks WHERE gateway = ? AND event_id = ?',
            [$gateway, $eventId]
        );
        if ($existing) {
            return false;
        }
        $this->insert('payment_webhooks', [
            'gateway'    => $gateway,
            'event_id'   => $eventId,
            'event_type' => $eventType,
            'status'     => 'received',
            'payload'    => json_encode($payload, JSON_UNESCAPED_SLASHES),
            'created_at' => date('Y-m-d H:i:s'),
        ]);
        return true;
    }

    public function markWebhookProcessed(string $gateway, string $eventId, string $status): void
    {
        $this->execute(
            'UPDATE payment_webhooks SET status = ?, processed_at = ? WHERE gateway = ? AND event_id = ?',
            [$status, date('Y-m-d H:i:s'), $gateway, $eventId]
        );
    }

    public function countsForUser(int $userId): array
    {
        $rows = $this->fetchAll(
            'SELECT status, COUNT(*) AS total FROM payments WHERE user_id = ? GROUP BY status',
            [$userId]
        );
        $out = [];
        foreach ($rows as $row) {
            $out[$row['status']] = (int) $row['total'];
        }
        return $out;
    }
}
