<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Core\Repository;

final class CustomerRepository extends Repository
{
    public function forUser(int $userId): ?array
    {
        return $this->fetch('SELECT * FROM customer_profiles WHERE user_id = ?', [$userId]);
    }

    public function ensureForUser(int $userId, string $fallbackName = ''): array
    {
        $profile = $this->forUser($userId);
        if ($profile) {
            return $profile;
        }

        $code = 'CUS-' . str_pad((string) ($this->count() + 1001), 4, '0', STR_PAD_LEFT);
        $this->insert('customer_profiles', [
            'user_id'       => $userId,
            'customer_code' => $code,
            'country'       => 'Nigeria',
            'onboarding_step' => 0,
            'created_at'    => date('Y-m-d H:i:s'),
            'updated_at'    => date('Y-m-d H:i:s'),
        ]);

        return $this->forUser($userId) ?? [];
    }

    public function count(): int
    {
        return (int) $this->fetchValue('SELECT COUNT(*) FROM customer_profiles');
    }

    public function updateProfile(int $userId, array $fields): void
    {
        $allowed = ['company_name', 'company_website', 'business_address', 'industry', 'photo_path', 'state', 'city', 'country', 'onboarding_step', 'onboarding_completed_at', 'tour_completed'];
        $data = [];
        foreach ($allowed as $key) {
            if (array_key_exists($key, $fields)) {
                $data[$key] = $fields[$key];
            }
        }
        if ($data === []) {
            return;
        }
        $data['updated_at'] = date('Y-m-d H:i:s');
        $this->update('customer_profiles', $data, 'user_id = :uid', [':uid' => $userId]);
    }

    public function setPhoto(int $userId, string $path): void
    {
        $this->update('customer_profiles', ['photo_path' => $path, 'updated_at' => date('Y-m-d H:i:s')], 'user_id = :uid', [':uid' => $userId]);
    }

    public function completeOnboarding(int $userId): void
    {
        $this->update('customer_profiles', [
            'onboarding_completed_at' => date('Y-m-d H:i:s'),
            'onboarding_step'         => 4,
            'updated_at'              => date('Y-m-d H:i:s'),
        ], 'user_id = :uid', [':uid' => $userId]);
    }

    public function markTourComplete(int $userId): void
    {
        $this->update('customer_profiles', ['tour_completed' => 1, 'updated_at' => date('Y-m-d H:i:s')], 'user_id = :uid', [':uid' => $userId]);
    }
}
