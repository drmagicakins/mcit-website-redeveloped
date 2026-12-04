<?php
declare(strict_types=1);

namespace App\Providers\Payment;

/**
 * Paystack driver (https://paystack.com/docs/api/).
 *
 * API: POST /transaction/initialize with unit amount in kobo.
 * Verification: GET /transaction/verify/:reference (server-to-server!).
 * Webhook: HMAC-SHA512 of the raw body using the secret key.
 */
final class PaystackGateway implements PaymentGatewayInterface
{
    use GatewayHttp;

    private const BASE = 'https://api.paystack.co';

    public function __construct(private string $secretKey)
    {
    }

    public function name(): string
    {
        return 'paystack';
    }

    public function initialize(array $payload): array
    {
        $body = json_encode([
            'email'        => $payload['email'],
            'amount'       => (int) round(((float) $payload['amount']) * 100),
            'currency'     => $payload['currency'] ?? 'NGN',
            'reference'    => $payload['reference'],
            'callback_url' => $payload['callback_url'],
            'metadata'     => $payload['metadata'] ?? [],
        ]);

        $response = $this->http('POST', self::BASE . '/transaction/initialize', [
            'Authorization: Bearer ' . $this->secretKey,
            'Content-Type: application/json',
            'Accept: application/json',
        ], $body);

        $json = json_decode($response['body'], true);
        if (!is_array($json) || empty($json['status']) || empty($json['data']['authorization_url'])) {
            return ['ok' => false, 'reference' => (string) $payload['reference'], 'message' => $json['message'] ?? 'Could not start payment.'];
        }

        return [
            'ok'                => true,
            'authorization_url' => (string) $json['data']['authorization_url'],
            'access_code'       => (string) ($json['data']['access_code'] ?? ''),
            'reference'         => (string) ($json['data']['reference'] ?? $payload['reference']),
        ];
    }

    public function verify(string $reference): array
    {
        $response = $this->http('GET', self::BASE . '/transaction/verify/' . rawurlencode($reference), [
            'Authorization: Bearer ' . $this->secretKey,
            'Accept: application/json',
        ]);

        $json = json_decode($response['body'], true);
        if (!is_array($json) || empty($json['status']) || !isset($json['data'])) {
            return ['ok' => false, 'status' => 'unknown', 'message' => 'Could not verify payment.'];
        }

        $data = $json['data'];
        $success = ($data['status'] ?? '') === 'success';

        return [
            'ok'        => $success,
            'status'    => (string) ($data['status'] ?? 'failed'),
            'amount'    => isset($data['amount']) ? ((float) $data['amount']) / 100 : null,
            'currency'  => (string) ($data['currency'] ?? 'NGN'),
            'reference' => (string) ($data['reference'] ?? $reference),
            'raw'       => is_array($data) ? $data : [],
        ];
    }

    public function parseWebhook(string $rawBody, array $headers): array
    {
        $signature = (string) ($headers['x-paystack-signature'] ?? '');
        $expected  = hash_hmac('sha512', $rawBody, $this->secretKey);
        if ($signature === '' || !hash_equals($expected, $signature)) {
            return ['ok' => false, 'message' => 'Invalid signature.'];
        }

        $json = json_decode($rawBody, true);
        if (!is_array($json)) {
            return ['ok' => false, 'message' => 'Invalid payload.'];
        }

        $data = $json['data'] ?? [];
        $reference = (string) ($data['reference'] ?? '');

        return [
            'ok'         => true,
            'event_id'   => $reference !== '' ? $reference . '|' . (string) ($json['event'] ?? '') : hash('sha256', $rawBody),
            'event_type' => (string) ($json['event'] ?? ''),
            'reference'  => $reference,
            'status'     => (string) ($data['status'] ?? ''),
            'amount'     => isset($data['amount']) ? ((float) $data['amount']) / 100 : null,
        ];
    }
}
