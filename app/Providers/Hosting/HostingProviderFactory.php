<?php
declare(strict_types=1);

namespace App\Providers\Hosting;

final class HostingProviderFactory
{
    public static function make(?string $provider = null): HostingProviderInterface
    {
        // Additional drivers register here once integrated:
        //   'cpanel' => new CpanelHostingProvider(...),
        return new ManualHostingProvider();
    }
}
