<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Core\Repository;

final class ProjectRepository extends Repository
{
    public function allForUser(int $userId, ?string $status = null): array
    {
        $sql = 'SELECT * FROM projects WHERE user_id = ? AND deleted_at IS NULL';
        $params = [$userId];
        if ($status !== null && $status !== '') {
            $sql .= ' AND status = ?';
            $params[] = $status;
        }
        $sql .= ' ORDER BY COALESCE(last_update_at, created_at) DESC';
        return $this->fetchAll($sql, $params);
    }

    public function findForUser(int $id, int $userId): ?array
    {
        return $this->fetch('SELECT * FROM projects WHERE id = ? AND user_id = ? AND deleted_at IS NULL', [$id, $userId]);
    }

    public function countsByStatus(int $userId): array
    {
        $rows = $this->fetchAll(
            'SELECT status, COUNT(*) AS total FROM projects WHERE user_id = ? AND deleted_at IS NULL GROUP BY status',
            [$userId]
        );
        $out = [];
        foreach ($rows as $row) {
            $out[$row['status']] = (int) $row['total'];
        }
        return $out;
    }

    public function activeCount(int $userId): int
    {
        return (int) $this->fetchValue(
            "SELECT COUNT(*) FROM projects WHERE user_id = ? AND status NOT IN ('completed','cancelled') AND deleted_at IS NULL",
            [$userId]
        );
    }

    public function recentForUser(int $userId, int $limit = 3): array
    {
        return $this->fetchAll(
            'SELECT * FROM projects WHERE user_id = ? AND deleted_at IS NULL ORDER BY COALESCE(last_update_at, created_at) DESC LIMIT ' . (int) $limit,
            [$userId]
        );
    }

    public function stages(int $projectId): array
    {
        return $this->fetchAll('SELECT * FROM project_stages WHERE project_id = ? ORDER BY sort_order, id', [$projectId]);
    }

    public function tasks(int $projectId): array
    {
        return $this->fetchAll('SELECT * FROM project_tasks WHERE project_id = ? ORDER BY status, id', [$projectId]);
    }

    public function updates(int $projectId, int $limit = 30): array
    {
        return $this->fetchAll(
            'SELECT * FROM project_updates WHERE project_id = ? AND is_customer_visible = 1 ORDER BY created_at DESC LIMIT ' . (int) $limit,
            [$projectId]
        );
    }

    public function messages(int $projectId, int $limit = 100): array
    {
        $rows = $this->fetchAll(
            'SELECT * FROM project_messages WHERE project_id = ? ORDER BY created_at ASC LIMIT ' . (int) $limit,
            [$projectId]
        );
        return $rows;
    }

    public function addMessage(int $projectId, int $userId, string $role, string $body): int
    {
        return $this->insert('project_messages', [
            'project_id'  => $projectId,
            'user_id'     => $userId,
            'author_role' => $role,
            'body'        => $body,
            'created_at'  => date('Y-m-d H:i:s'),
        ]);
    }

    public function files(int $projectId): array
    {
        return $this->fetchAll(
            'SELECT * FROM project_files WHERE project_id = ? AND deleted_at IS NULL ORDER BY created_at DESC',
            [$projectId]
        );
    }

    public function findFile(int $fileId, int $projectId): ?array
    {
        return $this->fetch('SELECT * FROM project_files WHERE id = ? AND project_id = ? AND deleted_at IS NULL', [$fileId, $projectId]);
    }

    public function addFile(array $data): int
    {
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');
        return $this->insert('project_files', $data);
    }

    public function touchUpdate(int $projectId): void
    {
        $this->execute('UPDATE projects SET last_update_at = ? WHERE id = ?', [date('Y-m-d H:i:s'), $projectId]);
    }
}
