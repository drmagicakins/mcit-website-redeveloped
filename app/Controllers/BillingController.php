<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Repositories\AssetRepository;
use App\Repositories\CatalogRepository;
use App\Repositories\InvoiceRepository;
use App\Repositories\PaymentRepository;
use App\Repositories\ServiceRepository;
use App\Security\AuditLogger;
use App\Services\NotificationService;

/**
 * Billing overview, checkout (order → invoice), subscriptions and renewals.
 * All monetary values are recomputed from the catalogue server-side; the
 * browser never supplies a price or an amount.
 */
final class BillingController extends Controller
{
    public function index(Request $request): Response
    {
        $userId   = $this->userId();
        $invoices = new InvoiceRepository();
        $assets   = new AssetRepository();

        $overview = [
            'outstanding'  => $invoices->outstandingTotal($userId),
            'paid_year'    => $invoices->paidThisYear($userId),
            'next_renewal' => $assets->upcomingRenewals($userId, 365)[0]['next_renewal_at'] ?? null,
        ];

        $tab = $request->string('tab', 'invoices');

        return $this->view('billing/index', [
            'pageTitle'  => 'Billing',
            'activeNav'  => '/billing',
            'overview'   => $overview,
            'tab'        => $tab,
            'invoices'   => $invoices->recentForUser($userId, 100),
            'payments'   => (new PaymentRepository())->allForUser($userId),
            'subscriptions' => $assets->subscriptionsForUser($userId),
        ]);
    }

    /* ------------------------------------------------------- Checkout */

    public function showCheckout(Request $request, array $params): Response
    {
        $plan = (new CatalogRepository())->planById((int) ($params['planId'] ?? 0));
        if (!$plan) {
            $this->abort(404, 'This service plan is not available.');
        }

        return $this->view('billing/checkout', [
            'pageTitle'   => 'Checkout — ' . $plan['name'],
            'activeNav'   => '/services',
            'breadcrumbs' => [
                ['label' => 'Catalogue', 'href' => '/services/catalogue'],
                ['label' => $plan['name']],
            ],
            'plan' => $plan,
        ]);
    }

    public function placeOrder(Request $request, array $params): Response
    {
        $userId = $this->userId();
        $plan   = (new CatalogRepository())->planById((int) ($params['planId'] ?? 0));
        if (!$plan) {
            $this->abort(404, 'This service plan is not available.');
        }

        if (!\App\Security\RateLimiter::attempt('checkout:' . $userId, 10, 3600)) {
            flash('error', 'Too many checkout attempts. Please wait a moment.');
            return $this->redirect('/services/catalogue');
        }

        // Authoritative price from the database — snapshot onto the order.
        $unit  = (float) $plan['price'];
        $total = $unit;
        $user  = $this->user();
        $now   = date('Y-m-d H:i:s');

        $db = \App\Core\Database::pdo();
        $db->beginTransaction();
        try {
            $orderCode = 'ORD-' . strtoupper(bin2hex(random_bytes(4)));
            $orderStmt = $db->prepare(
                'INSERT INTO orders (user_id, order_code, status, subtotal, discount, tax, total, created_at, updated_at)
                 VALUES (?, ?, ?, ?, 0, 0, ?, ?, ?)'
            );
            $orderStmt->execute([$userId, $orderCode, 'pending', $unit, $total, $now, $now]);
            $orderId = (int) $db->lastInsertId();

            $itemStmt = $db->prepare(
                'INSERT INTO order_items (order_id, plan_id, description, quantity, unit_price, line_total, billing_cycle, created_at, updated_at)
                 VALUES (?, ?, ?, 1, ?, ?, ?, ?, ?)'
            );
            $itemStmt->execute([$orderId, (int) $plan['id'], $plan['name'], $unit, $total, $plan['billing_cycle'], $now, $now]);

            // Generate the invoice immediately (pricing snapshot preserved).
            $invoiceNumber = $this->nextInvoiceNumber();
            $invStmt = $db->prepare(
                'INSERT INTO invoices (user_id, invoice_number, description, status, subtotal, discount, tax, total, amount_paid,
                                       issued_at, due_at, order_id, customer_name, customer_email, created_at, updated_at)
                 VALUES (?, ?, ?, ?, ?, 0, 0, ?, 0, ?, ?, ?, ?, ?, ?, ?)'
            );
            $invStmt->execute([
                $userId, $invoiceNumber, $plan['name'], 'pending', $unit, $total,
                $now, date('Y-m-d H:i:s', time() + 7 * 86400), $orderId,
                trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? '')), $user['email'] ?? null,
                $now, $now,
            ]);
            $invoiceId = (int) $db->lastInsertId();

            $lineStmt = $db->prepare(
                'INSERT INTO invoice_items (invoice_id, description, quantity, unit_price, line_total, sort_order)
                 VALUES (?, ?, 1, ?, ?, 0)'
            );
            $lineStmt->execute([$invoiceId, $plan['name'], $unit, $total]);

            $db->prepare('UPDATE orders SET invoice_id = ?, updated_at = ? WHERE id = ?')->execute([$invoiceId, $now, $orderId]);
            $db->commit();
        } catch (\Throwable $e) {
            $db->rollBack();
            throw $e;
        }

        (new NotificationService())->notify($userId, 'billing', [
            'title'          => 'Invoice ' . $invoiceNumber . ' generated',
            'body'           => 'Your order for ' . $plan['name'] . ' is ready. Please complete payment to begin.',
            'url'            => '/invoices/' . $invoiceId,
            'activity_label' => 'You placed an order for ' . $plan['name'],
        ]);
        AuditLogger::log('order.created', ['user_id' => $userId, 'order_id' => $orderId, 'invoice_id' => $invoiceId]);

        flash_toast('success', 'Order placed. Please complete payment to proceed.');
        return $this->redirect('/invoices/' . $invoiceId);
    }

    public function showOrder(Request $request, array $params): Response
    {
        $userId = $this->userId();
        $order = \App\Core\Database::pdo()->prepare('SELECT * FROM orders WHERE id = ? AND user_id = ?');
        $order->execute([(int) ($params['id'] ?? 0), $userId]);
        $row = $order->fetch();
        if (!$row) {
            $this->abort(404, 'Order not found.');
        }
        if (!empty($row['invoice_id'])) {
            return $this->redirect('/invoices/' . (int) $row['invoice_id']);
        }
        return $this->redirect('/billing');
    }

    /* ------------------------------------------------ Subscriptions */

    public function subscriptions(Request $request): Response
    {
        return $this->view('billing/subscriptions', [
            'pageTitle'     => 'Subscriptions',
            'activeNav'     => '/subscriptions',
            'subscriptions' => (new AssetRepository())->subscriptionsForUser($this->userId()),
        ]);
    }

    public function renewals(Request $request): Response
    {
        $userId = $this->userId();
        $assets = new AssetRepository();
        return $this->view('billing/renewals', [
            'pageTitle'   => 'Renewals',
            'activeNav'   => '/renewals',
            'renewals'    => $assets->upcomingRenewals($userId, 120),
        ]);
    }

    /* -------------------------------------------------------- Helpers */

    private function nextInvoiceNumber(): string
    {
        $prefix = 'INV-' . date('Y') . '-';
        $stmt = \App\Core\Database::pdo()->prepare('SELECT invoice_number FROM invoices WHERE invoice_number LIKE ?');
        $stmt->execute([$prefix . '%']);
        $max = 0;
        foreach ($stmt->fetchAll(\PDO::FETCH_COLUMN) as $existing) {
            $n = (int) substr((string) $existing, strlen($prefix));
            if ($n > $max) {
                $max = $n;
            }
        }
        return $prefix . str_pad((string) ($max + 1), 5, '0', STR_PAD_LEFT);
    }
}
