<?php
declare(strict_types=1);

namespace App\Providers\Domain;

final class DomainProviderFactory
{
    public static function make(?string $provider = null): DomainProviderInterface
    {
        // Additional drivers register here once integrated.
        return new ManualDomainProvider();
    }
}
