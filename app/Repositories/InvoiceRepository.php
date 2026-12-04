<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Core\Repository;

/**
 * invoices, invoice_items, payments. Every query is scoped to a user id.
 */
final class InvoiceRepository extends Repository
{
    public function allForUser(int $userId, array $filters = []): array
    {
        $sql = 'SELECT i.*,
                  (SELECT COUNT(*) FROM invoice_items ii WHERE ii.invoice_id = i.id) AS item_count
                FROM invoices i WHERE i.user_id = ?';
        $params = [$userId];

        if (!empty($filters['status'])) {
            $sql .= ' AND i.status = ?';
            $params[] = $filters['status'];
        }
        if (!empty($filters['search'])) {
            $sql .= ' AND (i.invoice_number LIKE ? OR i.description LIKE ?)';
            $like = '%' . $filters['search'] . '%';
            $params[] = $like;
            $params[] = $like;
        }

        $sql .= ' ORDER BY i.issued_at DESC, i.id DESC';
        return $this->fetchAll($sql, $params);
    }

    public function findForUser(int $id, int $userId): ?array
    {
        return $this->fetch('SELECT * FROM invoices WHERE id = ? AND user_id = ?', [$id, $userId]);
    }

    public function findByNumber(int $userId, string $number): ?array
    {
        return $this->fetch('SELECT * FROM invoices WHERE invoice_number = ? AND user_id = ?', [$number, $userId]);
    }

    public function items(int $invoiceId): array
    {
        return $this->fetchAll('SELECT * FROM invoice_items WHERE invoice_id = ? ORDER BY sort_order, id', [$invoiceId]);
    }

    public function counts(int $userId): array
    {
        $rows = $this->fetchAll(
            'SELECT status, COUNT(*) AS total, COALESCE(SUM(total),0) AS amount
             FROM invoices WHERE user_id = ? GROUP BY status',
            [$userId]
        );
        $out = ['by_status' => [], 'outstanding' => 0.0, 'paid_total' => 0.0, 'count' => 0];
        foreach ($rows as $row) {
            $out['by_status'][$row['status']] = (int) $row['total'];
            $out['count'] += (int) $row['total'];
            if (in_array($row['status'], ['pending', 'overdue'], true)) {
                $out['outstanding'] += (float) $row['amount'];
            }
            if ($row['status'] === 'paid') {
                $out['paid_total'] += (float) $row['amount'];
            }
        }
        return $out;
    }

    public function outstandingTotal(int $userId): float
    {
        $value = $this->fetchValue(
            "SELECT COALESCE(SUM(total - amount_paid),0) FROM invoices WHERE user_id = ? AND status IN ('pending','overdue')",
            [$userId]
        );
        return (float) $value;
    }

    public function paidThisYear(int $userId): float
    {
        $start = date('Y-01-01 00:00:00');
        return (float) $this->fetchValue(
            "SELECT COALESCE(SUM(total),0) FROM invoices WHERE user_id = ? AND status = 'paid' AND paid_at >= ?",
            [$userId, $start]
        );
    }

    public function openCount(int $userId): int
    {
        return (int) $this->fetchValue(
            "SELECT COUNT(*) FROM invoices WHERE user_id = ? AND status IN ('pending','overdue')",
            [$userId]
        );
    }

    public function recentForUser(int $userId, int $limit = 3): array
    {
        return $this->fetchAll(
            'SELECT * FROM invoices WHERE user_id = ? ORDER BY issued_at DESC, id DESC LIMIT ' . (int) $limit,
            [$userId]
        );
    }

    /** Upcoming/overdue invoices that should surface an action. */
    public function needingAttention(int $userId): array
    {
        return $this->fetchAll(
            "SELECT * FROM invoices WHERE user_id = ? AND status IN ('pending','overdue') ORDER BY due_at ASC",
            [$userId]
        );
    }

    public function markPaid(int $invoiceId, float $amountPaid): void
    {
        $invoice = $this->fetch('SELECT total FROM invoices WHERE id = ?', [$invoiceId]);
        $total = (float) ($invoice['total'] ?? 0);
        $status = $amountPaid + 0.001 >= $total ? 'paid' : 'pending';

        $this->update('invoices', [
            'amount_paid' => $amountPaid,
            'status'      => $status,
            'paid_at'     => $status === 'paid' ? date('Y-m-d H:i:s') : null,
            'updated_at'  => date('Y-m-d H:i:s'),
        ], 'id = :id', [':id' => $invoiceId]);
    }

    public function markOverdue(): int
    {
        return $this->execute(
            "UPDATE invoices SET status = 'overdue', updated_at = ? WHERE status = 'pending' AND due_at IS NOT NULL AND due_at < ?",
            [date('Y-m-d H:i:s'), date('Y-m-d H:i:s')]
        );
    }

    /** Monthly totals for the dashboard spending chart (last 6 months). */
    public function monthlyPaidTotals(int $userId, int $months = 6): array
    {
        $rows = $this->fetchAll(
            "SELECT paid_at, total FROM invoices WHERE user_id = ? AND status = 'paid' AND paid_at IS NOT NULL ORDER BY paid_at ASC",
            [$userId]
        );
        $buckets = [];
        for ($i = $months - 1; $i >= 0; $i--) {
            $key = date('Y-m', strtotime("-{$i} months"));
            $buckets[$key] = 0.0;
        }
        foreach ($rows as $row) {
            $key = date('Y-m', strtotime((string) $row['paid_at']));
            if (isset($buckets[$key])) {
                $buckets[$key] += (float) $row['total'];
            }
        }
        return $buckets;
    }
}
