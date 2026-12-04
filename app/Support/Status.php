<?php
declare(strict_types=1);

namespace App\Support;

/**
 * Central status registry.
 * One source of truth for every status label and colour tone across
 * orders, services, projects, invoices, payments, tickets and requests.
 * `tone` maps to a CSS modifier class; the badge always pairs a colour
 * with an icon and a text label (never colour alone).
 */
final class Status
{
    public const TONES = [
        'neutral' => 'neutral',
        'info'    => 'info',
        'success' => 'success',
        'warning' => 'warning',
        'danger'  => 'danger',
        'gold'    => 'gold',
        'muted'   => 'muted',
    ];

    private const LABELS = [
        // shared
        'draft'                => 'Draft',
        'pending'              => 'Pending',
        'pending_payment'      => 'Awaiting Payment',
        'processing'           => 'Processing',
        'paid'                 => 'Paid',
        'overdue'              => 'Overdue',
        'cancelled'            => 'Cancelled',
        'refunded'             => 'Refunded',
        'failed'               => 'Failed',
        'completed'            => 'Completed',
        'active'               => 'Active',
        'inactive'             => 'Inactive',
        'suspended'            => 'Suspended',
        'expired'              => 'Expired',
        'awaiting_payment'     => 'Awaiting Payment',
        'awaiting_processing'  => 'Awaiting MCIT Processing',
        'provisioning'         => 'Provisioning',
        // service requests / lifecycle
        'submitted'            => 'Submitted',
        'review'               => 'Under Review',
        'quoted'               => 'Quoted',
        'approved'             => 'Approved',
        'rejected'             => 'Rejected',
        'converted'            => 'Converted',
        // projects
        'planning'             => 'Planning',
        'in_progress'          => 'In Progress',
        'testing'              => 'Testing',
        'awaiting_client'      => 'Awaiting Client',
        'on_hold'              => 'On Hold',
        'cancelled_project'    => 'Cancelled',
        // tickets
        'open'                 => 'Open',
        'waiting'              => 'Waiting for Customer',
        'waiting_customer'     => 'Waiting for Customer',
        'in_progress_ticket'   => 'In Progress',
        'resolved'             => 'Resolved',
        'closed'               => 'Closed',
        // payments
        'successful'           => 'Successful',
        'pending_payment_gw'   => 'Pending',
        'abandoned'            => 'Abandoned',
        // notifications / misc
        'unread'               => 'Unread',
        'read'                 => 'Read',
        'new'                  => 'New',
        'true'                 => 'Yes',
        'false'                => 'No',
    ];

    private const TONES_MAP = [
        'active'              => 'success',
        'paid'                => 'success',
        'completed'           => 'success',
        'resolved'            => 'success',
        'successful'          => 'success',
        'approved'            => 'success',
        'open'                => 'info',
        'in_progress'         => 'info',
        'in_progress_ticket'  => 'info',
        'processing'          => 'info',
        'pending'             => 'warning',
        'pending_payment'     => 'warning',
        'awaiting_payment'    => 'warning',
        'waiting'             => 'warning',
        'waiting_customer'    => 'warning',
        'awaiting_client'     => 'warning',
        'awaiting_processing' => 'warning',
        'provisioning'        => 'info',
        'review'              => 'info',
        'quoted'              => 'gold',
        'overdue'             => 'danger',
        'failed'              => 'danger',
        'suspended'           => 'danger',
        'expired'             => 'danger',
        'rejected'            => 'danger',
        'cancelled'           => 'muted',
        'closed'              => 'muted',
        'on_hold'             => 'muted',
        'inactive'            => 'muted',
        'refunded'            => 'muted',
        'abandoned'           => 'muted',
        'draft'               => 'muted',
        'planning'            => 'neutral',
        'testing'             => 'gold',
        'submitted'           => 'info',
        'converted'           => 'success',
        'unread'              => 'info',
        'read'                => 'muted',
        'new'                 => 'info',
    ];

    private const ICONS = [
        'success' => '✓',
        'info'    => 'i',
        'warning' => '!',
        'danger'  => '!',
        'gold'    => '●',
        'muted'   => '–',
        'neutral' => '●',
    ];

    public static function label(string $status): string
    {
        $key = strtolower(trim($status));
        if (isset(self::LABELS[$key])) {
            return self::LABELS[$key];
        }
        return ucwords(str_replace(['_', '-'], ' ', $status));
    }

    public static function tone(string $status): string
    {
        return self::TONES_MAP[strtolower(trim($status))] ?? 'neutral';
    }

    public static function icon(string $status): string
    {
        return self::ICONS[self::tone($status)] ?? '●';
    }

    /** @return array<string,string> */
    public static function options(string ...$keys): array
    {
        $out = [];
        foreach ($keys as $key) {
            $out[$key] = self::label($key);
        }
        return $out;
    }
}
