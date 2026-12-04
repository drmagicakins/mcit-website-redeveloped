<?php
declare(strict_types=1);

namespace App\Support;

/**
 * Sidebar navigation definition — single source of truth for desktop
 * sidebar, mobile drawer and bottom navigation.
 *
 * Each item: label, path, icon key, optional badge counter key.
 * Badge keys are resolved by App\Support\NavBadges.
 */
final class Navigation
{
    public static function groups(): array
    {
        return [
            'Main' => [
                ['label' => 'Dashboard',      'path' => '/dashboard',      'icon' => 'dashboard'],
                ['label' => 'Services',       'path' => '/services',       'icon' => 'services'],
                ['label' => 'Projects',       'path' => '/projects',       'icon' => 'projects'],
                ['label' => 'Domains',        'path' => '/domains',        'icon' => 'globe'],
                ['label' => 'Hosting',        'path' => '/hosting',        'icon' => 'server'],
                ['label' => 'Email Services', 'path' => '/email-services', 'icon' => 'mail'],
            ],
            'Finance' => [
                ['label' => 'Billing',       'path' => '/billing',       'icon' => 'billing', 'badge' => 'invoices'],
                ['label' => 'Invoices',      'path' => '/invoices',      'icon' => 'invoice', 'badge' => 'invoices'],
                ['label' => 'Payments',      'path' => '/payments',      'icon' => 'payment'],
                ['label' => 'Subscriptions', 'path' => '/subscriptions', 'icon' => 'repeat'],
                ['label' => 'Renewals',      'path' => '/renewals',      'icon' => 'calendar'],
            ],
            'Support' => [
                ['label' => 'Support Tickets', 'path' => '/support',        'icon' => 'support', 'badge' => 'tickets'],
                ['label' => 'Messages',        'path' => '/messages',       'icon' => 'message'],
                ['label' => 'Documents',       'path' => '/documents',      'icon' => 'document'],
                ['label' => 'Notifications',   'path' => '/notifications',  'icon' => 'bell', 'badge' => 'notifications'],
            ],
            'Account' => [
                ['label' => 'Profile',   'path' => '/profile',            'icon' => 'user'],
                ['label' => 'Security',  'path' => '/settings/security',  'icon' => 'shield'],
                ['label' => 'Settings',  'path' => '/settings',           'icon' => 'settings'],
            ],
            'Help' => [
                ['label' => 'Knowledge Base',  'path' => '/knowledge-base', 'icon' => 'book'],
                ['label' => 'Contact Support', 'path' => '/support/new',    'icon' => 'help'],
            ],
        ];
    }

    /** Bottom navigation on mobile (Home, Services, Projects, Billing, More). */
    public static function bottomNav(): array
    {
        return [
            ['label' => 'Home',     'path' => '/dashboard', 'icon' => 'dashboard'],
            ['label' => 'Services', 'path' => '/services',  'icon' => 'services'],
            ['label' => 'Projects', 'path' => '/projects',  'icon' => 'projects'],
            ['label' => 'Billing',  'path' => '/billing',   'icon' => 'billing'],
            ['label' => 'More',     'path' => '#menu',      'icon' => 'menu', 'action' => 'open-menu'],
        ];
    }

    public static function userMenu(): array
    {
        return [
            ['label' => 'My Profile',              'path' => '/profile'],
            ['label' => 'Account Settings',        'path' => '/settings'],
            ['label' => 'Security',                'path' => '/settings/security'],
            ['label' => 'Active Sessions',         'path' => '/settings/security/sessions'],
            ['label' => 'Notification Preferences','path' => '/settings/notifications'],
            ['label' => 'Help Center',             'path' => '/knowledge-base'],
        ];
    }

    /** Mark a nav item active for the current path (section-aware). */
    public static function isActive(string $itemPath, string $currentPath): bool
    {
        if ($itemPath === '/dashboard') {
            return $currentPath === '/dashboard';
        }
        if ($itemPath === '/settings') {
            return $currentPath === '/settings';
        }
        return $currentPath === $itemPath || str_starts_with($currentPath, rtrim($itemPath, '/') . '/');
    }
}
