<?php
declare(strict_types=1);

namespace App\Providers\Domain;

/**
 * Domain registrar abstraction. Provider-specific code stays behind this
 * interface; business logic only sees these methods.
 */
interface DomainProviderInterface
{
    public function name(): string;

    /** @return array{ok:bool,available?:bool,price?:float,message?:string} */
    public function checkAvailability(string $domain): array;

    /** @return array{ok:bool,reference?:string,expires_at?:string,message?:string} */
    public function registerDomain(string $domain, int $years, array $contacts = []): array;

    /** @return array{ok:bool,expires_at?:string,message?:string} */
    public function renewDomain(string $domain, int $years): array;

    /** @return array{ok:bool,data?:array,message?:string} */
    public function getDomainInfo(string $domain): array;

    /** @return array{ok:bool,message?:string} */
    public function updateNameservers(string $domain, array $nameservers): array;
}
