<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Providers\Hosting\HostingProviderFactory;
use App\Repositories\AssetRepository;

/**
 * Domains, hosting accounts and business email services. All data is loaded
 * for the signed-in customer only. Hosting usage is shown from the stored
 * record and clearly labelled when it is not provider-synced.
 */
final class AssetController extends Controller
{
    /* --------------------------------------------------------- Domains */

    public function domains(Request $request): Response
    {
        return $this->view('domains/index', [
            'pageTitle' => 'Domains',
            'activeNav' => '/domains',
            'domains'   => (new AssetRepository())->domainsForUser($this->userId()),
        ]);
    }

    public function domainShow(Request $request, array $params): Response
    {
        $userId = $this->userId();
        $repo   = new AssetRepository();
        $domain = $repo->domainForUser((int) ($params['id'] ?? 0), $userId);
        if (!$domain) {
            $this->abort(404, 'Domain not found.');
        }

        $nameservers = json_decode((string) ($domain['nameservers'] ?? '[]'), true);

        return $this->view('domains/show', [
            'pageTitle'   => $domain['domain_name'],
            'activeNav'   => '/domains',
            'breadcrumbs' => [
                ['label' => 'Domains', 'href' => '/domains'],
                ['label' => $domain['domain_name']],
            ],
            'domain'      => $domain,
            'nameservers' => is_array($nameservers) ? $nameservers : [],
            'contacts'    => $repo->domainContacts((int) $domain['id']),
        ]);
    }

    /* --------------------------------------------------------- Hosting */

    public function hosting(Request $request): Response
    {
        return $this->view('hosting/index', [
            'pageTitle' => 'Hosting',
            'activeNav' => '/hosting',
            'accounts'  => (new AssetRepository())->hostingForUser($this->userId()),
        ]);
    }

    public function hostingShow(Request $request, array $params): Response
    {
        $userId = $this->userId();
        $repo   = new AssetRepository();
        $account = $repo->hostingForUserById((int) ($params['id'] ?? 0), $userId);
        if (!$account) {
            $this->abort(404, 'Hosting account not found.');
        }

        // Read live usage through the provider abstraction only when synced.
        $provider = HostingProviderFactory::make($account['provider'] ?? null);
        $liveUsage = null;
        if (($account['data_source'] ?? 'manual') !== 'manual' && !empty($account['provider_ref'])) {
            $live = $provider->getUsage((string) $account['provider_ref']);
            $liveUsage = !empty($live['ok']) ? $live : null;
        }

        return $this->view('hosting/show', [
            'pageTitle'   => $account['primary_domain'] ?: $account['account_code'],
            'activeNav'   => '/hosting',
            'breadcrumbs' => [
                ['label' => 'Hosting', 'href' => '/hosting'],
                ['label' => $account['primary_domain'] ?: $account['account_code']],
            ],
            'account'    => $account,
            'domains'    => $repo->hostingDomains((int) $account['id'], $userId),
            'usage'      => $repo->hostingUsageHistory((int) $account['id']),
            'liveUsage'  => $liveUsage,
            'provider'   => $provider->name(),
            'emailCount' => (new AssetRepository())->emailAccountCount($userId),
        ]);
    }

    /* ----------------------------------------------------------- Email */

    public function email(Request $request): Response
    {
        $userId = $this->userId();
        $repo   = new AssetRepository();
        $services = $repo->emailServicesForUser($userId);
        foreach ($services as &$service) {
            $service['accounts'] = $repo->emailAccounts((int) $service['id']);
        }
        unset($service);

        return $this->view('email/index', [
            'pageTitle' => 'Email services',
            'activeNav' => '/email-services',
            'services'  => $services,
        ]);
    }

    public function emailShow(Request $request, array $params): Response
    {
        $userId  = $this->userId();
        $repo    = new AssetRepository();
        $service = $repo->emailServiceForUser((int) ($params['id'] ?? 0), $userId);
        if (!$service) {
            $this->abort(404, 'Email service not found.');
        }

        return $this->view('email/show', [
            'pageTitle'   => $service['service_name'],
            'activeNav'   => '/email-services',
            'breadcrumbs' => [
                ['label' => 'Email', 'href' => '/email-services'],
                ['label' => $service['service_name']],
            ],
            'service'  => $service,
            'accounts' => $repo->emailAccounts((int) $service['id']),
        ]);
    }
}
