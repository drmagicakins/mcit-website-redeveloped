<?php
declare(strict_types=1);

namespace App\Providers\Domain;

/**
 * Default registrar: domains are registered through MCIT manually.
 * Credentials and registrar admin access are never exposed to the
 * client area — only the safe summary stored in the `domains` table.
 */
final class ManualDomainProvider implements DomainProviderInterface
{
    public function name(): string
    {
        return 'manual';
    }

    public function checkAvailability(string $domain): array
    {
        return ['ok' => false, 'message' => 'Domain availability is checked by MCIT staff.'];
    }

    public function registerDomain(string $domain, int $years, array $contacts = []): array
    {
        return ['ok' => false, 'message' => 'Domain registration is handled by MCIT staff.'];
    }

    public function renewDomain(string $domain, int $years): array
    {
        return ['ok' => false, 'message' => 'Domain renewal is handled by MCIT staff.'];
    }

    public function getDomainInfo(string $domain): array
    {
        return ['ok' => false, 'message' => 'Not integrated.'];
    }

    public function updateNameservers(string $domain, array $nameservers): array
    {
        return ['ok' => false, 'message' => 'Not integrated.'];
    }
}
