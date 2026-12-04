<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;

/**
 * Public legal placeholders. These are structured pages, not invented legal
 * text — MCIT supplies the official documents and they replace the content.
 */
final class LegalController extends Controller
{
    public function terms(Request $request): Response
    {
        return $this->legal('Terms of Service', 'terms', [
            'These are the terms that govern your use of MCIT services and the Client Area.',
        ]);
    }

    public function privacy(Request $request): Response
    {
        return $this->legal('Privacy Policy', 'privacy', [
            'This policy explains what personal information MCIT collects and how it is used.',
        ]);
    }

    public function refund(Request $request): Response
    {
        return $this->legal('Refund Policy', 'refund', [
            'This policy explains when and how refunds are considered for MCIT services.',
        ]);
    }

    public function serviceAgreement(Request $request): Response
    {
        return $this->legal('Service Agreement', 'service-agreement', [
            'This agreement covers the scope, delivery and support of MCIT services.',
        ]);
    }

    private function legal(string $title, string $slug, array $intro): Response
    {
        return $this->view('legal/show', [
            'pageTitle'   => $title,
            'currentPath' => '/legal/' . $slug,
            'activeNav'   => '/settings',
            'title'       => $title,
            'slug'        => $slug,
            'intro'       => $intro,
        ], 'guest');
    }
}
