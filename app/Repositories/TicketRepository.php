<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Core\Repository;

final class TicketRepository extends Repository
{
    public function allForUser(int $userId, array $filters = []): array
    {
        $sql = 'SELECT t.*, s.name AS service_name,
                  (SELECT COUNT(*) FROM ticket_messages tm WHERE tm.ticket_id = t.id) AS message_count
                FROM support_tickets t
                LEFT JOIN customer_services s ON s.id = t.service_id
                WHERE t.user_id = ? AND t.deleted_at IS NULL';
        $params = [$userId];

        if (!empty($filters['status'])) {
            $sql .= ' AND t.status = ?';
            $params[] = $filters['status'];
        }
        if (!empty($filters['search'])) {
            $sql .= ' AND (t.subject LIKE ? OR t.ticket_code LIKE ?)';
            $like = '%' . $filters['search'] . '%';
            $params[] = $like;
            $params[] = $like;
        }
        $sql .= ' ORDER BY COALESCE(t.last_reply_at, t.created_at) DESC';
        return $this->fetchAll($sql, $params);
    }

    public function findForUser(int $id, int $userId): ?array
    {
        return $this->fetch('SELECT * FROM support_tickets WHERE id = ? AND user_id = ? AND deleted_at IS NULL', [$id, $userId]);
    }

    public function findByCode(int $userId, string $code): ?array
    {
        return $this->fetch('SELECT * FROM support_tickets WHERE ticket_code = ? AND user_id = ? AND deleted_at IS NULL', [$code, $userId]);
    }

    public function messages(int $ticketId): array
    {
        return $this->fetchAll('SELECT * FROM ticket_messages WHERE ticket_id = ? ORDER BY created_at ASC, id ASC', [$ticketId]);
    }

    public function attachments(int $ticketId): array
    {
        return $this->fetchAll('SELECT * FROM ticket_attachments WHERE ticket_id = ? ORDER BY created_at ASC', [$ticketId]);
    }

    public function create(array $data): int
    {
        $data += ['created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')];
        return $this->insert('support_tickets', $data);
    }

    public function addMessage(array $data): int
    {
        $data += ['created_at' => date('Y-m-d H:i:s')];
        return $this->insert('ticket_messages', $data);
    }

    public function addAttachment(array $data): int
    {
        $data += ['created_at' => date('Y-m-d H:i:s')];
        return $this->insert('ticket_attachments', $data);
    }

    public function findAttachment(int $id, int $ticketId): ?array
    {
        return $this->fetch('SELECT * FROM ticket_attachments WHERE id = ? AND ticket_id = ?', [$id, $ticketId]);
    }

    public function touch(int $ticketId, ?string $status = null): void
    {
        $data = ['last_reply_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')];
        if ($status !== null) {
            $data['status'] = $status;
        }
        $this->update('support_tickets', $data, 'id = :id', [':id' => $ticketId]);
    }

    public function setStatus(int $ticketId, string $status): void
    {
        $data = ['status' => $status, 'updated_at' => date('Y-m-d H:i:s')];
        if ($status === 'resolved') {
            $data['resolved_at'] = date('Y-m-d H:i:s');
        }
        if ($status === 'closed') {
            $data['closed_at'] = date('Y-m-d H:i:s');
        }
        if ($status === 'open') {
            $data['resolved_at'] = null;
            $data['closed_at'] = null;
        }
        $this->update('support_tickets', $data, 'id = :id', [':id' => $ticketId]);
    }

    public function openCount(int $userId): int
    {
        return (int) $this->fetchValue(
            "SELECT COUNT(*) FROM support_tickets WHERE user_id = ? AND status NOT IN ('resolved','closed') AND deleted_at IS NULL",
            [$userId]
        );
    }

    public function recentForUser(int $userId, int $limit = 3): array
    {
        return $this->fetchAll(
            'SELECT * FROM support_tickets WHERE user_id = ? AND deleted_at IS NULL ORDER BY COALESCE(last_reply_at, created_at) DESC LIMIT ' . (int) $limit,
            [$userId]
        );
    }

    public function nextCode(): string
    {
        $max = (int) $this->fetchValue("SELECT MAX(CAST(SUBSTR(ticket_code, 4) AS INTEGER)) FROM support_tickets WHERE ticket_code LIKE 'MC-%'");
        return 'MC-' . max(1046, $max + 1);
    }
}
