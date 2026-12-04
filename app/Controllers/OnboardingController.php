<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Repositories\CustomerRepository;
use App\Repositories\ServiceRepository;
use App\Repositories\ProjectRepository;

/**
 * First-run readiness checklist and the optional guided tour state.
 * Onboarding is skippable; completion is a convenience, never a gate.
 */
final class OnboardingController extends Controller
{
    public function index(Request $request): Response
    {
        $userId  = $this->userId();
        $profile = $this->profile();

        $hasCompany   = !empty($profile['company_name']);
        $hasServices  = (new ServiceRepository())->allForUser($userId) !== [];
        $hasProject   = (new ProjectRepository())->allForUser($userId) !== [];
        $profileDone  = !empty($this->user()['first_name']);

        $steps = [
            ['key' => 'profile',  'title' => 'Complete your profile',     'desc' => 'Add your name and contact details.',        'href' => '/profile',            'done' => $profileDone],
            ['key' => 'company',  'title' => 'Add company information',   'desc' => 'Tell us about your organisation.',          'href' => '/profile#company',    'done' => $hasCompany],
            ['key' => 'service',  'title' => 'Choose your first service', 'desc' => 'Browse the catalogue or request a service.', 'href' => '/services/catalogue', 'done' => $hasServices],
            ['key' => 'project',  'title' => 'Start your project',        'desc' => 'Request a service to begin a project.',      'href' => '/services/request',   'done' => $hasProject],
        ];

        return $this->view('onboarding/index', [
            'pageTitle'  => 'Getting started',
            'activeNav'  => '/dashboard',
            'steps'      => $steps,
            'doneCount'  => count(array_filter($steps, static fn ($s) => $s['done'])),
            'tourDone'   => !empty($profile['tour_completed']),
            'completed'  => !empty($profile['onboarding_completed_at']),
        ]);
    }

    public function complete(Request $request): Response
    {
        (new CustomerRepository())->completeOnboarding($this->userId());
        flash_toast('success', 'Onboarding complete. Welcome to MCIT!');
        return $this->redirect('/dashboard');
    }

    public function skip(Request $request): Response
    {
        (new CustomerRepository())->completeOnboarding($this->userId());
        flash_toast('info', 'You can restart onboarding any time from Help.');
        return $this->redirect('/dashboard');
    }

    public function tourComplete(Request $request): Response
    {
        (new CustomerRepository())->markTourComplete($this->userId());
        return $this->json(['ok' => true]);
    }
}
