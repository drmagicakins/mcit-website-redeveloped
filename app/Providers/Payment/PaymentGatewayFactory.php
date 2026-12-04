<?php
declare(strict_types=1);

namespace App\Providers\Payment;

/**
 * Chooses the gateway driver from configuration. No other class in the
 * application references a specific gateway.
 */
final class PaymentGatewayFactory
{
    /** @return array<int,string> gateways that are actually configured with credentials */
    public static function available(): array
    {
        $available = [];
        if (PAYSTACK_SECRET_KEY !== '') {
            $available[] = 'paystack';
        }
        if (FLUTTERWAVE_SECRET_KEY !== '') {
            $available[] = 'flutterwave';
        }
        return $available;
    }

    public static function make(?string $name = null): ?PaymentGatewayInterface
    {
        $name = $name ?: PAYMENT_DEFAULT_GATEWAY;

        return match ($name) {
            'paystack' => PAYSTACK_SECRET_KEY !== '' ? new PaystackGateway(PAYSTACK_SECRET_KEY) : null,
            'flutterwave' => FLUTTERWAVE_SECRET_KEY !== '' ? new FlutterwaveGateway(FLUTTERWAVE_SECRET_KEY, getenv('FLUTTERWAVE_WEBHOOK_HASH') ?: '') : null,
            default => null,
        };
    }
}
