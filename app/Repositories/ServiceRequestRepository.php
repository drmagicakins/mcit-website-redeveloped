<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Core\Repository;

final class ServiceRequestRepository extends Repository
{
    public function allForUser(int $userId): array
    {
        return $this->fetchAll(
            'SELECT r.*, c.name AS category_name
             FROM service_requests r LEFT JOIN service_categories c ON c.id = r.category_id
             WHERE r.user_id = ? ORDER BY r.created_at DESC',
            [$userId]
        );
    }

    public function findForUser(int $id, int $userId): ?array
    {
        return $this->fetch(
            'SELECT r.*, c.name AS category_name
             FROM service_requests r LEFT JOIN service_categories c ON c.id = r.category_id
             WHERE r.id = ? AND r.user_id = ?',
            [$id, $userId]
        );
    }

    public function create(array $data): int
    {
        $data += ['created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')];
        return $this->insert('service_requests', $data);
    }

    public function addItem(int $requestId, string $description, int $qty, float $unitPrice): int
    {
        return $this->insert('service_request_items', [
            'request_id'  => $requestId,
            'description' => $description,
            'quantity'    => $qty,
            'unit_price'  => $unitPrice,
            'created_at'  => date('Y-m-d H:i:s'),
            'updated_at'  => date('Y-m-d H:i:s'),
        ]);
    }

    public function addFile(array $data): int
    {
        $data['created_at'] = date('Y-m-d H:i:s');
        return $this->insert('service_request_files', $data);
    }

    public function items(int $requestId): array
    {
        return $this->fetchAll('SELECT * FROM service_request_items WHERE request_id = ?', [$requestId]);
    }

    public function files(int $requestId): array
    {
        return $this->fetchAll('SELECT * FROM service_request_files WHERE request_id = ?', [$requestId]);
    }

    public function nextCode(): string
    {
        $max = (int) $this->fetchValue("SELECT MAX(CAST(SUBSTR(request_code, 5) AS INTEGER)) FROM service_requests WHERE request_code LIKE 'REQ-%'");
        return 'REQ-' . max(1026, $max + 1);
    }

    public function approve(int $id, int $userId): void
    {
        $this->execute(
            "UPDATE service_requests SET status = 'approved', approved_at = ?, updated_at = ? WHERE id = ? AND user_id = ? AND status = 'quoted'",
            [date('Y-m-d H:i:s'), date('Y-m-d H:i:s'), $id, $userId]
        );
    }
}
