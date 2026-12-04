<?php
declare(strict_types=1);

namespace App\Providers\Hosting;

/**
 * Default provider: MCIT manages accounts manually. Any API call reports
 * "not integrated" rather than faking success.
 */
final class ManualHostingProvider implements HostingProviderInterface
{
    public function name(): string
    {
        return 'manual';
    }

    public function createAccount(array $payload): array
    {
        return ['ok' => false, 'message' => 'Hosting provisioning is handled manually by MCIT staff.'];
    }

    public function suspendAccount(string $accountRef): array
    {
        return ['ok' => false, 'message' => 'Not integrated.'];
    }

    public function unsuspendAccount(string $accountRef): array
    {
        return ['ok' => false, 'message' => 'Not integrated.'];
    }

    public function getUsage(string $accountRef): array
    {
        return ['ok' => false, 'message' => 'Usage data is not live — recorded by MCIT staff.'];
    }

    public function changePassword(string $accountRef, string $newPassword): array
    {
        return ['ok' => false, 'message' => 'Not integrated.'];
    }

    public function terminateAccount(string $accountRef): array
    {
        return ['ok' => false, 'message' => 'Not integrated.'];
    }
}
