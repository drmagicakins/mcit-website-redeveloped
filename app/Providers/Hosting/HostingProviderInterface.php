<?php
declare(strict_types=1);

namespace App\Providers\Hosting;

/**
 * Hosting provider abstraction.
 *
 * The current database stores hosting data entered by MCIT staff
 * (data_source = "manual"). When a provider API is integrated, an
 * implementation of this interface is registered in HostingProviderFactory
 * and the UI switches to "synced" usage data. The application never
 * pretends usage is live when it is not.
 */
interface HostingProviderInterface
{
    public function name(): string;

    /** @return array{ok:bool,account_id?:string,message?:string} */
    public function createAccount(array $payload): array;

    /** @return array{ok:bool,message?:string} */
    public function suspendAccount(string $accountRef): array;

    /** @return array{ok:bool,message?:string} */
    public function unsuspendAccount(string $accountRef): array;

    /** @return array{ok:bool,disk_used_mb?:int,disk_limit_mb?:int,bandwidth_used_mb?:int,bandwidth_limit_mb?:int,email_used?:int,email_limit?:int,ssl_status?:string,message?:string} */
    public function getUsage(string $accountRef): array;

    /** @return array{ok:bool,message?:string} */
    public function changePassword(string $accountRef, string $newPassword): array;

    /** @return array{ok:bool,message?:string} */
    public function terminateAccount(string $accountRef): array;
}
