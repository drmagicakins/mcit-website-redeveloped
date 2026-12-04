<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Providers\Payment\PaymentGatewayFactory;
use App\Repositories\InvoiceRepository;
use App\Repositories\PaymentRepository;
use App\Services\NotificationService;

/**
 * Payment gateway webhooks. These run without a customer session and are
 * authenticated by the gateway signature instead. Processing is idempotent:
 * the (gateway, event_id) pair is recorded once and duplicates are acked
 * without re-applying side effects. The browser return URL is never used
 * as proof of payment — webhooks + server-side verify() are authoritative.
 */
final class WebhookController extends Controller
{
    public function paystack(Request $request): Response
    {
        return $this->handle($request, 'paystack');
    }

    public function flutterwave(Request $request): Response
    {
        return $this->handle($request, 'flutterwave');
    }

    private function handle(Request $request, string $gatewayName): Response
    {
        $gateway = PaymentGatewayFactory::make($gatewayName);
        if (!$gateway) {
            return $this->json(['status' => 'ignored'], 200);
        }

        $rawBody = file_get_contents('php://input') ?: '';
        $headers = $this->headers();
        $parsed  = $gateway->parseWebhook($rawBody, $headers);

        if (empty($parsed['ok'])) {
            \App\Core\ErrorLog::write('webhooks.log', date('c') . ' ' . $gatewayName . ' rejected: ' . ($parsed['message'] ?? 'invalid') . "\n");
            return $this->json(['status' => 'invalid'], 401);
        }

        $eventId = (string) ($parsed['event_id'] ?? hash('sha256', $rawBody));
        $repo    = new PaymentRepository();

        // Idempotency: if we already processed this event, acknowledge only.
        if (!$repo->recordWebhook($gatewayName, $eventId, $parsed['event_type'] ?? null, $parsed)) {
            return $this->json(['status' => 'duplicate'], 200);
        }

        $reference = (string) ($parsed['reference'] ?? '');
        $payment   = $reference !== '' ? $repo->findByReference($reference) : null;
        if (!$payment) {
            $repo->markWebhookProcessed($gatewayName, $eventId, 'no_payment');
            return $this->json(['status' => 'ok'], 200);
        }

        $status = strtolower((string) ($parsed['status'] ?? ''));
        if ($status === 'success' || $status === 'successful') {
            // Verify server-to-server before settling, even from a webhook.
            $verify = $gateway->verify($reference);
            if (!empty($verify['ok']) && ($verify['status'] ?? '') === 'success'
                && (string) $payment['status'] !== 'successful') {
                $this->settle($payment, (float) ($verify['amount'] ?? $payment['amount']));
            }
            $repo->markWebhookProcessed($gatewayName, $eventId, 'processed');
        } elseif (in_array($status, ['failed', 'abandoned', 'reversed'], true)) {
            $repo->updateStatus((int) $payment['id'], 'failed', 'Gateway reported ' . $status);
            $repo->markWebhookProcessed($gatewayName, $eventId, 'failed');
        } else {
            $repo->markWebhookProcessed($gatewayName, $eventId, 'ignored');
        }

        return $this->json(['status' => 'ok'], 200);
    }

    private function settle(array $payment, float $amountPaid): void
    {
        $repo = new PaymentRepository();
        $repo->updateStatus((int) $payment['id'], 'successful');
        $repo->logTransaction((int) $payment['id'], 'webhook_verified', ['amount' => $amountPaid]);

        $invoiceId = (int) ($payment['invoice_id'] ?? 0);
        if ($invoiceId > 0) {
            $invoices = new InvoiceRepository();
            $invoices->markPaid($invoiceId, $invoices->successfulTotalForInvoice($invoiceId));
            (new NotificationService())->notify((int) $payment['user_id'], 'billing', [
                'title'          => 'Payment received',
                'body'           => 'Your payment of ' . money($amountPaid) . ' was successful.',
                'url'            => '/invoices/' . $invoiceId,
                'activity_label' => 'Payment of ' . money($amountPaid) . ' received',
            ]);
        }
        \App\Security\AuditLogger::log('payment.completed', [
            'user_id' => (int) $payment['user_id'], 'payment_id' => (int) $payment['id'], 'via' => 'webhook',
        ]);
    }

    /** @return array<string,string> lower-cased header map */
    private function headers(): array
    {
        $out = [];
        foreach ($_SERVER as $key => $value) {
            if (str_starts_with($key, 'HTTP_')) {
                $out[strtolower(str_replace('_', '-', substr($key, 5)))] = (string) $value;
            }
        }
        // Flutterwave sends its hash in a dedicated header; accept both names.
        if (isset($_SERVER['HTTP_VERIF_HASH'])) {
            $out['verif-hash'] = (string) $_SERVER['HTTP_VERIF_HASH'];
        }
        return $out;
    }
}
