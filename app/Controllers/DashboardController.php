<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Repositories\ActivityRepository;
use App\Repositories\AssetRepository;
use App\Repositories\InvoiceRepository;
use App\Repositories\NotificationRepository;
use App\Repositories\ProjectRepository;
use App\Repositories\ServiceRepository;
use App\Repositories\TicketRepository;

/**
 * Authenticated home screen. Answers, at a glance: what do I own, what needs
 * my attention, what is being worked on, and what should I do next.
 */
final class DashboardController extends Controller
{
    public function redirectHome(Request $request): Response
    {
        return $this->redirect(\App\Security\AuthContext::check() ? '/dashboard' : '/login');
    }

    public function index(Request $request): Response
    {
        $userId = $this->userId();
        $user   = $this->user();
        $profile = $this->profile();

        $services   = new ServiceRepository();
        $projects   = new ProjectRepository();
        $invoices   = new InvoiceRepository();
        $tickets    = new TicketRepository();
        $assets     = new AssetRepository();
        $activity   = new ActivityRepository();

        $stats = [
            'services'  => $services->activeCount($userId),
            'projects'  => $projects->activeCount($userId),
            'invoices'  => $invoices->openCount($userId),
            'tickets'   => $tickets->openCount($userId),
        ];

        // ---- Attention items: overdue invoices first, then pending, renewals ----
        $attention = [];
        foreach ($invoices->needingAttention($userId) as $inv) {
            $overdue = ($inv['status'] === 'overdue')
                || (!empty($inv['due_at']) && strtotime((string) $inv['due_at']) < time());
            $attention[] = [
                'tone'    => $overdue ? 'danger' : 'warning',
                'eyebrow' => $overdue ? 'PAYMENT OVERDUE' : 'PAYMENT REQUIRED',
                'text'    => 'Invoice ' . $inv['invoice_number'] . ' · ' . money((float) $inv['total'] - (float) ($inv['amount_paid'] ?? 0))
                             . ($overdue ? ' is overdue.' : ' is due ' . date_fmt($inv['due_at']) . '.'),
                'action'  => 'Pay now',
                'href'    => '/invoices/' . (int) $inv['id'],
                'icon'    => 'billing',
            ];
        }
        // Renewals due within 14 days.
        foreach ($assets->upcomingRenewals($userId, 14) as $sub) {
            $days = (int) ceil((strtotime((string) $sub['next_renewal_at']) - time()) / 86400);
            if ($days < 0 || $days > 14) {
                continue;
            }
            $attention[] = [
                'tone'    => $days <= 7 ? 'danger' : 'warning',
                'eyebrow' => 'RENEWAL DUE',
                'text'    => $sub['label'] . ' renews ' . ($days <= 0 ? 'today' : 'in ' . $days . ' day' . ($days === 1 ? '' : 's')) . '.',
                'action'  => 'View renewals',
                'href'    => '/renewals',
                'icon'    => 'calendar',
            ];
        }
        $attention = array_slice($attention, 0, 4);

        // ---- Recent activity feed ----
        $feed = $activity->recentForUser($userId, 8);

        // ---- Service health snapshot ----
        $owned = $services->allForUser($userId);
        $health = [];
        foreach ($owned as $svc) {
            $health[] = [
                'label'  => $svc['name'],
                'status' => $svc['status'],
            ];
        }

        // ---- Monthly spend chart (paid invoices) ----
        $monthly = $invoices->monthlyPaidTotals($userId, 6);

        return $this->view('dashboard/index', [
            'pageTitle'   => 'Dashboard',
            'activeNav'   => '/dashboard',
            'firstName'   => $user['first_name'] ?? 'there',
            'greeting'    => greeting(),
            'stats'       => $stats,
            'attention'   => $attention,
            'projects'    => $projects->recentForUser($userId, 3),
            'invoices'    => $invoices->recentForUser($userId, 3),
            'tickets'     => $tickets->recentForUser($userId, 3),
            'feed'        => $feed,
            'health'      => $health,
            'monthly'     => $monthly,
            'onboarding'  => $this->needsOnboarding($profile),
        ]);
    }

    /** Simple JSON health check for uptime monitors — exposes no secrets. */
    public function health(Request $request): Response
    {
        $ok = true;
        try {
            \App\Core\Database::pdo()->query('SELECT 1');
        } catch (\Throwable) {
            $ok = false;
        }
        return $this->json([
            'status' => $ok ? 'ok' : 'degraded',
            'time'   => date('c'),
        ], $ok ? 200 : 503);
    }

    private function needsOnboarding(?array $profile): bool
    {
        if (!$profile) {
            return true;
        }
        return empty($profile['onboarding_completed_at']);
    }
}
