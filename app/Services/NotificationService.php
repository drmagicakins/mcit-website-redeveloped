<?php
declare(strict_types=1);

namespace App\Services;

use App\Security\AuditLogger;
use App\Repositories\ActivityRepository;
use App\Repositories\NotificationRepository;
use App\Repositories\PreferenceRepository;

/**
 * In-app notifications + the customer-facing activity feed.
 * Keeps the "notify" decision in one place so dashboard counters, the
 * notification centre and the activity timeline stay consistent.
 */
final class NotificationService
{
    public function __construct(
        private ?NotificationRepository $notifications = null,
        private ?ActivityRepository $activity = null,
        private ?PreferenceRepository $preferences = null
    ) {
        $this->notifications ??= new NotificationRepository();
        $this->activity      ??= new ActivityRepository();
        $this->preferences   ??= new PreferenceRepository();
    }

    /**
     * Send an in-app notification, add an activity entry and (optionally)
     * an audit record. Types: system|billing|service|project|support|security.
     *
     * @param array{title:string,body:string,url?:?string,icon?:?string,activity?:bool,activity_label?:?string} $payload
     */
    public function notify(int $userId, string $type, array $payload): int
    {
        $id = $this->notifications->create(
            $userId,
            $type,
            $payload['title'],
            $payload['body'],
            $payload['url'] ?? null,
            $payload['icon'] ?? $type
        );

        if (($payload['activity'] ?? true) && isset($payload['activity_label'])) {
            $this->activity->add($userId, $payload['activity_label'], $type, $payload['url'] ?? null);
        }

        return $id;
    }

    public function unreadCount(int $userId): int
    {
        return $this->notifications->unreadCount($userId);
    }

    /** Returns the customer's preference for an email category. */
    public function wantsEmail(int $userId, string $category): bool
    {
        $prefs = $this->preferences->forUser($userId);
        $map = [
            'invoices'         => 'email_invoices',
            'payments'         => 'email_payments',
            'projects'         => 'email_projects',
            'support'          => 'email_support',
            'domain_renewals'  => 'email_domain_renewals',
            'hosting_renewals' => 'email_hosting_renewals',
            'security'         => 'email_security_alerts',
        ];
        $column = $map[$category] ?? null;
        if ($column === null) {
            return true;
        }
        // Security alerts cannot be disabled.
        if ($category === 'security') {
            return true;
        }
        return (bool) ($prefs[$column] ?? 1);
    }
}
