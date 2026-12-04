<?php
declare(strict_types=1);

namespace App\Providers\Payment;

/**
 * Flutterwave driver (https://developer.flutterwave.com/docs/).
 *
 * Initialize: POST /v3/payments. Webhook: `verif-hash` header must equal
 * the configured secret hash (constant-time comparison).
 */
final class FlutterwaveGateway implements PaymentGatewayInterface
{
    use GatewayHttp;

    private const BASE = 'https://api.flutterwave.com/v3';

    public function __construct(private string $secretKey, private string $webhookHash = '')
    {
    }

    public function name(): string
    {
        return 'flutterwave';
    }

    public function initialize(array $payload): array
    {
        $body = json_encode([
            'tx_ref'       => $payload['reference'],
            'amount'       => number_format((float) $payload['amount'], 2, '.', ''),
            'currency'     => $payload['currency'] ?? 'NGN',
            'redirect_url' => $payload['callback_url'],
            'customer'     => ['email' => $payload['email']],
            'customizations' => ['title' => 'MCIT Payment'],
            'meta'         => $payload['metadata'] ?? [],
        ]);

        $response = $this->http('POST', self::BASE . '/payments', [
            'Authorization: Bearer ' . $this->secretKey,
            'Content-Type: application/json',
            'Accept: application/json',
        ], $body);

        $json = json_decode($response['body'], true);
        if (!is_array($json) || ($json['status'] ?? '') !== 'success' || empty($json['data']['link'])) {
            return ['ok' => false, 'reference' => (string) $payload['reference'], 'message' => $json['message'] ?? 'Could not start payment.'];
        }

        return [
            'ok'                => true,
            'authorization_url' => (string) $json['data']['link'],
            'reference'         => (string) $payload['reference'],
        ];
    }

    public function verify(string $reference): array
    {
        // Verify by tx_ref using the transactions endpoint with query filter.
        $url = self::BASE . '/transactions/verify_by_reference?tx_ref=' . rawurlencode($reference);
        $response = $this->http('GET', $url, [
            'Authorization: Bearer ' . $this->secretKey,
            'Accept: application/json',
        ]);

        $json = json_decode($response['body'], true);
        if (!is_array($json) || ($json['status'] ?? '') !== 'success' || !isset($json['data'])) {
            return ['ok' => false, 'status' => 'unknown', 'message' => 'Could not verify payment.'];
        }

        $data = $json['data'];
        $success = ($data['status'] ?? '') === 'successful';

        return [
            'ok'        => $success,
            'status'    => (string) ($data['status'] ?? 'failed'),
            'amount'    => isset($data['amount']) ? (float) $data['amount'] : null,
            'currency'  => (string) ($data['currency'] ?? 'NGN'),
            'reference' => (string) ($data['tx_ref'] ?? $reference),
            'raw'       => is_array($data) ? $data : [],
        ];
    }

    public function parseWebhook(string $rawBody, array $headers): array
    {
        $signature = (string) ($headers['verif-hash'] ?? '');
        if ($this->webhookHash === '' || $signature === '' || !hash_equals($this->webhookHash, $signature)) {
            return ['ok' => false, 'message' => 'Invalid signature.'];
        }

        $json = json_decode($rawBody, true);
        if (!is_array($json)) {
            return ['ok' => false, 'message' => 'Invalid payload.'];
        }

        $data = $json['data'] ?? [];
        $reference = (string) ($data['tx_ref'] ?? '');

        return [
            'ok'         => true,
            'event_id'   => $reference !== '' ? $reference . '|' . (string) ($json['event'] ?? '') : hash('sha256', $rawBody),
            'event_type' => (string) ($json['event'] ?? ''),
            'reference'  => $reference,
            'status'     => (string) ($data['status'] ?? ''),
            'amount'     => isset($data['amount']) ? (float) $data['amount'] : null,
        ];
    }
}
