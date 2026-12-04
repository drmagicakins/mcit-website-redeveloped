<?php
declare(strict_types=1);

namespace App\Providers\Payment;

/**
 * Payment gateway abstraction.
 *
 * The application never talks to a gateway SDK directly. It asks the
 * PaymentGatewayFactory for a driver, then:
 *   1. initialize()  -> get a redirect URL + reference
 *   2. customer pays on the gateway
 *   3. verify()      -> server-to-server confirmation (never trust the
 *                       browser's "success" redirect)
 *   4. webhook events -> separately verified and idempotently applied
 *
 * Adding a new gateway only means implementing this interface.
 */
interface PaymentGatewayInterface
{
    public function name(): string;

    /**
     * Start a transaction.
     *
     * @param array{reference:string,amount:float,email:string,currency:string,callback_url:string,metadata?:array} $payload
     * @return array{ok:bool,authorization_url?:string,access_code?:string,reference:string,message?:string}
     */
    public function initialize(array $payload): array;

    /**
     * Verify a transaction server-to-server.
     *
     * @return array{ok:bool,status:string,amount?:float,currency?:string,reference?:string,message?:string,raw?:array}
     */
    public function verify(string $reference): array;

    /**
     * Validate an incoming webhook request and return the event payload.
     *
     * @param array<string,string> $headers lower-cased header map
     * @return array{ok:bool,event_id?:string,event_type?:string,reference?:string,status?:string,amount?:float,message?:string}
     */
    public function parseWebhook(string $rawBody, array $headers): array;
}
