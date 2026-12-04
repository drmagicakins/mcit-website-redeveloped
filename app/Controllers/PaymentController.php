<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Providers\Payment\PaymentGatewayFactory;
use App\Repositories\InvoiceRepository;
use App\Repositories\PaymentRepository;
use App\Security\AuditLogger;
use App\Services\NotificationService;

/**
 * Payments: history, detail, starting a gateway payment and handling the
 * gateway redirect back. The browser return is NEVER trusted as proof of
 * payment — status is always confirmed server-to-server via verify().
 */
final class PaymentController extends Controller
{
    public function index(Request $request): Response
    {
        $userId = $this->userId();
        $repo   = new PaymentRepository();
        return $this->view('invoices/payments', [
            'pageTitle' => 'Payments',
            'activeNav' => '/payments',
            'payments'  => $repo->allForUser($userId),
            'counts'    => $repo->countsForUser($userId),
        ]);
    }

    public function show(Request $request, array $params): Response
    {
        $userId  = $this->userId();
        $payment = (new PaymentRepository())->findForUser((int) ($params['id'] ?? 0), $userId);
        if (!$payment) {
            $this->abort(404, 'Payment not found.');
        }
        return $this->view('invoices/payment-show', [
            'pageTitle'   => 'Payment ' . $payment['reference'],
            'activeNav'   => '/payments',
            'breadcrumbs' => [
                ['label' => 'Payments', 'href' => '/payments'],
                ['label' => $payment['reference']],
            ],
            'payment' => $payment,
        ]);
    }

    public function startPayment(Request $request, array $params): Response
    {
        $userId  = $this->userId();
        $invoice = (new InvoiceRepository())->findForUser((int) ($params['id'] ?? 0), $userId);
        if (!$invoice) {
            $this->abort(404, 'Invoice not found.');
        }
        if (in_array($invoice['status'], ['paid', 'cancelled', 'refunded'], true)) {
            flash('error', 'This invoice cannot be paid.');
            return $this->redirect('/invoices/' . (int) $invoice['id']);
        }

        $amount = round((float) $invoice['total'] - (float) $invoice['amount_paid'], 2);
        if ($amount <= 0) {
            flash('error', 'This invoice is already settled.');
            return $this->redirect('/invoices/' . (int) $invoice['id']);
        }

        $gatewayName = $request->string('gateway', PAYMENT_DEFAULT_GATEWAY);
        $available   = PaymentGatewayFactory::available();
        if ($available === []) {
            // No gateway configured yet — guide the customer to pay manually.
            flash('status', 'Online payment is being set up. Please contact MCIT support to complete payment for this invoice.');
            return $this->redirect('/invoices/' . (int) $invoice['id']);
        }
        if (!in_array($gatewayName, $available, true)) {
            $gatewayName = $available[0];
        }

        $gateway = PaymentGatewayFactory::make($gatewayName);
        if (!$gateway) {
            flash('error', 'That payment method is not available right now.');
            return $this->redirect('/invoices/' . (int) $invoice['id']);
        }

        $user = $this->user();
        $reference = 'MCIT-' . strtoupper(bin2hex(random_bytes(6)));
        $repo = new PaymentRepository();
        $paymentId = $repo->create([
            'user_id'    => $userId,
            'invoice_id' => (int) $invoice['id'],
            'reference'  => $reference,
            'gateway'    => $gateway->name(),
            'amount'     => $amount,
            'currency'   => APP_CURRENCY,
            'status'     => 'pending',
        ]);

        $init = $gateway->initialize([
            'reference'    => $reference,
            'amount'       => $amount,
            'email'        => (string) ($user['email'] ?? ''),
            'currency'     => APP_CURRENCY,
            'callback_url' => absolute_url('/payments/callback?reference=' . rawurlencode($reference)),
            'metadata'     => ['invoice_id' => (int) $invoice['id'], 'user_id' => $userId],
        ]);

        if (empty($init['ok']) || empty($init['authorization_url'])) {
            $repo->updateStatus($paymentId, 'failed', $init['message'] ?? 'Could not start payment.');
            flash('error', $init['message'] ?? 'We could not start the payment. Please try again.');
            return $this->redirect('/invoices/' . (int) $invoice['id']);
        }

        $repo->updateStatus($paymentId, 'pending');
        AuditLogger::log('payment.initiated', ['user_id' => $userId, 'payment_id' => $paymentId, 'invoice_id' => (int) $invoice['id']]);

        return $this->redirect($init['authorization_url']);
    }

    public function callback(Request $request): Response
    {
        $userId    = $this->userId();
        $reference = $request->string('reference');

        $repo    = new PaymentRepository();
        $payment = $repo->findByReference($reference);
        if (!$payment || (int) $payment['user_id'] !== $userId) {
            flash('error', 'We could not find that payment.');
            return $this->redirect('/billing');
        }

        $gateway = PaymentGatewayFactory::make((string) $payment['gateway']);
        if (!$gateway) {
            flash('error', 'That payment gateway is not available.');
            return $this->redirect('/invoices' . (!empty($payment['invoice_id']) ? '/' . (int) $payment['invoice_id'] : ''));
        }

        // Server-to-server confirmation — the redirect alone is not trusted.
        $result = $gateway->verify($reference);
        $invoiceId = (int) ($payment['invoice_id'] ?? 0);

        if (!empty($result['ok']) && ($result['status'] ?? '') === 'success') {
            $this->settle((int) $payment['id'], $payment, (float) ($result['amount'] ?? $payment['amount']));
            flash_toast('success', 'Payment received. Thank you!');
            return $this->redirect($invoiceId ? '/invoices/' . $invoiceId : '/payments');
        }

        if (in_array((string) $payment['status'], ['pending'], true)) {
            $repo->updateStatus((int) $payment['id'], 'failed', 'Payment not completed.');
        }
        flash('error', 'Your payment was not completed. You can try again from the invoice.');
        return $this->redirect($invoiceId ? '/invoices/' . $invoiceId : '/billing');
    }

    /**
     * Idempotently mark a payment successful and settle its invoice.
     * Shared with the webhook handler.
     */
    private function settle(int $paymentId, array $payment, float $amountPaid): void
    {
        $repo = new PaymentRepository();
        if ((string) $payment['status'] === 'successful') {
            return;
        }
        $repo->updateStatus($paymentId, 'successful');
        $repo->logTransaction($paymentId, 'verified', ['amount' => $amountPaid]);

        $invoiceId = (int) ($payment['invoice_id'] ?? 0);
        if ($invoiceId > 0) {
            $invoices = new InvoiceRepository();
            $paidSoFar = $invoices->successfulTotalForInvoice($invoiceId);
            $invoices->markPaid($invoiceId, $paidSoFar);

            (new NotificationService())->notify((int) $payment['user_id'], 'billing', [
                'title'          => 'Payment received',
                'body'           => 'Your payment of ' . money($amountPaid) . ' was successful.',
                'url'            => '/invoices/' . $invoiceId,
                'activity_label' => 'Payment of ' . money($amountPaid) . ' received',
            ]);
        }
        AuditLogger::log('payment.completed', ['user_id' => (int) $payment['user_id'], 'payment_id' => $paymentId]);
    }
}
