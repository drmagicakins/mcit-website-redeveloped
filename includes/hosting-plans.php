<?php
/**
 * WEB HOSTING PLANS — SINGLE SOURCE OF TRUTH
 * ----------------------------------------------------------------------
 * Every hosting plan shown anywhere on the site (the Hosting Plans page,
 * the comparison table, the plan selector on the hosting enquiry form and
 * the server-side validation of a submitted plan) is read from this file.
 * Nothing on a hosting page hardcodes a plan name or a price.
 *
 * ---------------------------------------------------------------------
 * EDITING GUIDANCE — read before changing anything here
 * ---------------------------------------------------------------------
 * The site previously advertised hosting only as "Starter" and
 * "Professional" tiers plus "From $9/mo" (see services/web-hosting.php and
 * pricing.php). The website content does not contain a full price list or
 * per-tier disk/bandwidth/email/database allowances for those tiers.
 * Those values can ONLY come from MCIT's actual hosting provider.
 *
 * To publish a plan:
 *   1. Ask MCIT / the hosting provider for the exact allowance of each item
 *      below for that tier (disk, bandwidth, websites, email accounts,
 *      databases, SSL, control panel, server type).
 *   2. Put the real numbers in the 'comparison' array of that plan and set
 *      'verified' => true.
 *   3. Optionally set 'price' (e.g. '₦4,500') and 'period' (e.g. 'per month').
 *      Leave them as null while the price is not confirmed.
 *   4. A plan that is NOT verified still appears on the site, but with a
 *      neutral "Configured on request / Details on enquiry" label instead of
 *      a fabricated number. Never put an unconfirmed number here.
 *
 * 'comparison' keys are rendered in this exact order; keep all plans using
 * the same key so the comparison table rows line up:
 *   storage, bandwidth, websites, emails, databases, ssl, control_panel, server
 *
 * Set 'active' => false to hide a plan everywhere without deleting it.
 */

if (!function_exists('mcit_hosting_plans')) {
    /**
     * Return all active hosting plans, keyed by their stable slug.
     *
     * @return array<string, array<string, mixed>>
     */
    function mcit_hosting_plans(): array
    {
        static $plans = null;
        if ($plans !== null) {
            return $plans;
        }

        $raw = [
            'starter' => [
                'name'        => 'Starter',
                'slug'        => 'starter',
                'tagline'     => 'An entry-level plan for a small business, personal or brochure website.',
                'verified'    => false,
                'featured'    => false,
                'active'      => true,
                // e.g. '₦4,500' once confirmed with the hosting provider.
                'price'       => null,
                'period'      => 'per month',
                // Short list shown on the pricing card. Only confirmed items.
                'highlights'  => [
                    'Linux or Windows hosting',
                    'cPanel control panel access',
                    'MySQL database support',
                    'Email accounts on your own domain',
                ],
                'comparison'  => [
                    'storage'       => null,
                    'bandwidth'     => null,
                    'websites'      => null,
                    'emails'        => null,
                    'databases'     => null,
                    'ssl'           => null,
                    'control_panel' => 'cPanel',
                    'server'        => 'Linux or Windows',
                ],
                'best_for'    => 'Small business websites, personal sites and new starters.',
            ],

            'professional' => [
                'name'        => 'Professional',
                'slug'        => 'professional',
                'tagline'     => 'A higher-capacity plan for busier, higher-traffic or more demanding websites.',
                'verified'    => false,
                'featured'    => true,
                'active'      => true,
                'price'       => null,
                'period'      => 'per month',
                'highlights'  => [
                    'Linux or Windows hosting',
                    'cPanel control panel access',
                    'Higher MySQL database allowance',
                    'Higher-capacity storage for busier sites',
                ],
                'comparison'  => [
                    'storage'       => null,
                    'bandwidth'     => null,
                    'websites'      => null,
                    'emails'        => null,
                    'databases'     => null,
                    'ssl'           => null,
                    'control_panel' => 'cPanel',
                    'server'        => 'Linux or Windows',
                ],
                'best_for'    => 'Growing businesses and websites with higher traffic or storage needs.',
            ],
        ];

        $plans = [];
        foreach ($raw as $slug => $plan) {
            if (empty($plan['active'])) {
                continue;
            }
            $plan['slug'] = $slug;
            $plans[$slug] = $plan;
        }

        return $plans;
    }

    /**
     * Look one plan up by slug, or null when the slug is unknown / inactive.
     * Used to validate ?plan= values from the browser before rendering or
     * emailing anything.
     *
     * @return array<string, mixed>|null
     */
    function mcit_hosting_plan(string $slug): ?array
    {
        $plans = mcit_hosting_plans();
        return $plans[$slug] ?? null;
    }

    /**
     * The comparison rows, in display order. Each row is
     * [key, label, type] where type drives the mobile card label and the
     * table cell rendering ("text" or "bool").
     */
    function mcit_hosting_comparison_rows(): array
    {
        return [
            ['storage',       'Storage',          'text'],
            ['bandwidth',     'Bandwidth',        'text'],
            ['websites',      'Websites / domains', 'text'],
            ['emails',        'Email accounts',   'text'],
            ['databases',     'Databases',        'text'],
            ['ssl',           'SSL',              'text'],
            ['control_panel', 'Control panel',    'text'],
            ['server',        'Server environment', 'text'],
        ];
    }

    /**
     * Comparison rows that have at least one confirmed value across the
     * given plans. Used by the comparison table so it never shows six
     * identical "on request" rows; unconfirmed allowances are covered by
     * one explanatory note instead.
     *
     * @param array<string, array<string, mixed>> $plans
     * @return array<int, array{0:string,1:string,2:string}>
     */
    function mcit_hosting_confirmed_rows(array $plans): array
    {
        $rows = [];
        foreach (mcit_hosting_comparison_rows() as $row) {
            foreach ($plans as $plan) {
                $value = $plan['comparison'][$row[0]] ?? null;
                if ($value !== null && $value !== '') {
                    $rows[] = $row;
                    break;
                }
            }
        }
        return $rows;
    }

    /**
     * Human-readable price for a plan. A plan without a confirmed price
     * shows "On request" — never a made-up figure.
     */
    function mcit_hosting_price(array $plan): string
    {
        if (!empty($plan['price'])) {
            return (string) $plan['price'];
        }
        return 'On request';
    }

    /**
     * Value of a single comparison cell, with the neutral fallback used
     * whenever an allowance has not been confirmed. "Details on enquiry"
     * is deliberately worded as a next step, not a specification.
     */
    function mcit_hosting_cell(array $plan, string $key): string
    {
        $value = $plan['comparison'][$key] ?? null;
        if ($value !== null && $value !== '') {
            return (string) $value;
        }
        return 'Details on enquiry';
    }

    /**
     * Build the link to the hosting enquiry form with the plan preselected.
     * Every "Choose plan" / "Buy hosting" CTA on the site goes through this.
     */
    function hosting_enquiry_url(string $slug): string
    {
        return url('/hosting-enquiry.php?plan=' . rawurlencode($slug));
    }
}
