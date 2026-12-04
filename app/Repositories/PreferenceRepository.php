<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Core\Repository;

final class PreferenceRepository extends Repository
{
    public function forUser(int $userId): array
    {
        $pref = $this->fetch('SELECT * FROM notification_preferences WHERE user_id = ?', [$userId]);
        if ($pref) {
            return $pref;
        }
        $this->insert('notification_preferences', [
            'user_id' => $userId,
            'email_invoices' => 1, 'email_payments' => 1, 'email_projects' => 1, 'email_support' => 1,
            'email_domain_renewals' => 1, 'email_hosting_renewals' => 1, 'email_security_alerts' => 1,
            'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s'),
        ]);
        return $this->fetch('SELECT * FROM notification_preferences WHERE user_id = ?', [$userId]) ?? [];
    }

    public function updateForUser(int $userId, array $fields): void
    {
        $allowed = ['email_invoices', 'email_payments', 'email_projects', 'email_support', 'email_domain_renewals', 'email_hosting_renewals', 'email_security_alerts'];
        $data = [];
        foreach ($allowed as $key) {
            if (array_key_exists($key, $fields)) {
                $data[$key] = $fields[$key] ? 1 : 0;
            }
        }
        if ($data === []) {
            return;
        }
        $this->ensureExists($userId);
        $data['updated_at'] = date('Y-m-d H:i:s');
        $this->update('notification_preferences', $data, 'user_id = :uid', [':uid' => $userId]);
    }

    private function ensureExists(int $userId): void
    {
        $exists = $this->fetch('SELECT id FROM notification_preferences WHERE user_id = ?', [$userId]);
        if (!$exists) {
            $this->insert('notification_preferences', ['user_id' => $userId, 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')]);
        }
    }
}
