<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Repositories\CatalogRepository;
use App\Repositories\ServiceRepository;
use App\Repositories\ServiceRequestRepository;
use App\Security\AuditLogger;
use App\Security\RateLimiter;
use App\Services\FileUploadService;
use App\Services\NotificationService;
use App\Validation\Validator;

/**
 * Owned services, the service catalogue, and "request a service" workflow.
 * Prices shown in checkout always come from the catalogue (never the browser).
 */
final class ServiceController extends Controller
{
    public function index(Request $request): Response
    {
        $userId  = $this->userId();
        $status  = $request->string('status');
        $all     = (new ServiceRepository())->allForUser($userId);
        $items   = $status !== '' ? array_values(array_filter($all, fn ($s) => $s['status'] === $status)) : $all;

        return $this->view('services/index', [
            'pageTitle' => 'Services',
            'activeNav' => '/services',
            'services'  => $items,
            'hasAny'    => $all !== [],
            'status'    => $status,
        ]);
    }

    public function show(Request $request, array $params): Response
    {
        $userId = $this->userId();
        $service = (new ServiceRepository())->findForUser((int) ($params['id'] ?? 0), $userId);
        if (!$service) {
            $this->abort(404, 'Service not found.');
        }

        return $this->view('services/show', [
            'pageTitle'   => $service['name'],
            'activeNav'   => '/services',
            'breadcrumbs' => [
                ['label' => 'Services', 'href' => '/services'],
                ['label' => $service['name']],
            ],
            'service' => $service,
        ]);
    }

    public function catalogue(Request $request): Response
    {
        $catalog    = new CatalogRepository();
        $categories = $catalog->categories();
        $plans      = $catalog->plans();

        // Group plans by category slug for clean rendering.
        $byCategory = [];
        foreach ($plans as $plan) {
            $byCategory[$plan['category_slug']][] = $plan;
        }

        return $this->view('services/catalogue', [
            'pageTitle'   => 'Service catalogue',
            'activeNav'   => '/services',
            'breadcrumbs' => [
                ['label' => 'Services', 'href' => '/services'],
                ['label' => 'Catalogue'],
            ],
            'categories' => $categories,
            'byCategory' => $byCategory,
        ]);
    }

    public function showRequest(Request $request): Response
    {
        return $this->view('services/request', [
            'pageTitle'   => 'Request a service',
            'activeNav'   => '/services',
            'breadcrumbs' => [
                ['label' => 'Services', 'href' => '/services'],
                ['label' => 'Request a service'],
            ],
            'categories' => (new CatalogRepository())->categories(),
        ]);
    }

    public function submitRequest(Request $request): Response
    {
        $userId = $this->userId();

        if (!RateLimiter::attempt('service-request:' . $userId, 8, 3600)) {
            flash('error', 'You have submitted several requests recently. Please wait before submitting another.');
            return $this->redirect('/services/request');
        }

        $data = [
            'category_id'        => $request->int('category_id'),
            'title'              => $request->string('title'),
            'description'        => $request->string('description'),
            'estimated_budget'   => $request->string('estimated_budget'),
            'preferred_deadline' => $request->string('preferred_deadline'),
        ];

        $v = Validator::make($data, [
            'category_id' => 'required|numeric',
            'title'       => 'required|max:190',
            'description' => 'required|min:20|max:5000',
        ], ['category_id' => 'Service category', 'title' => 'Project title', 'description' => 'Description']);

        $errors = $v->errors();
        $validCategoryIds = array_map(static fn ($c) => (int) $c['id'], (new CatalogRepository())->categories());
        if ($data['category_id'] > 0 && !in_array($data['category_id'], $validCategoryIds, true)) {
            $errors['category_id'] = 'Please choose a valid service category.';
        }
        $budget = null;
        if ($data['estimated_budget'] !== '') {
            $numeric = preg_replace('/[^0-9.]/', '', $data['estimated_budget']) ?? '';
            if (!is_numeric($numeric)) {
                $errors['estimated_budget'] = 'Enter a valid budget amount.';
            } else {
                $budget = (float) $numeric;
            }
        }
        $deadline = null;
        if ($data['preferred_deadline'] !== '') {
            $ts = strtotime($data['preferred_deadline']);
            if ($ts === false) {
                $errors['preferred_deadline'] = 'Enter a valid date.';
            } else {
                $deadline = date('Y-m-d H:i:s', $ts);
            }
        }

        if ($errors !== []) {
            return $this->withErrors($errors, [
                'category_id' => (string) $data['category_id'],
                'title' => $data['title'],
                'description' => $data['description'],
                'estimated_budget' => $data['estimated_budget'],
                'preferred_deadline' => $data['preferred_deadline'],
            ], '/services/request');
        }

        $repo = new ServiceRequestRepository();
        $code = $repo->nextCode();
        $requestId = $repo->create([
            'user_id'            => $userId,
            'request_code'       => $code,
            'category_id'        => $data['category_id'],
            'title'              => $data['title'],
            'description'        => $data['description'],
            'estimated_budget'   => $budget,
            'preferred_deadline' => $deadline,
            'status'             => 'submitted',
        ]);

        // Optional attachment (single file field named "attachment").
        $uploader = new FileUploadService();
        $file = $request->file('attachment');
        if ($file) {
            $this->storeRequestFile($uploader, $requestId, $userId, $file);
        }

        (new NotificationService())->notify($userId, 'service', [
            'title'          => 'Service request received',
            'body'           => "We received your request {$code}. Our team will review it and contact you shortly.",
            'url'            => '/service-requests/' . $requestId,
            'activity_label' => 'You submitted service request ' . $code,
        ]);
        AuditLogger::log('service.requested', ['user_id' => $userId, 'request_id' => $requestId, 'code' => $code]);

        flash_toast('success', 'Request received. View it under Service requests.');
        return $this->redirect('/service-requests/' . $requestId);
    }

    public function requests(Request $request): Response
    {
        return $this->view('services/requests', [
            'pageTitle'   => 'Service requests',
            'activeNav'   => '/services',
            'breadcrumbs' => [
                ['label' => 'Services', 'href' => '/services'],
                ['label' => 'Requests'],
            ],
            'requests' => (new ServiceRequestRepository())->allForUser($this->userId()),
        ]);
    }

    public function requestDetail(Request $request, array $params): Response
    {
        $userId = $this->userId();
        $repo = new ServiceRequestRepository();
        $req = $repo->findForUser((int) ($params['id'] ?? 0), $userId);
        if (!$req) {
            $this->abort(404, 'Service request not found.');
        }

        return $this->view('services/request-detail', [
            'pageTitle'   => $req['request_code'],
            'activeNav'   => '/services',
            'breadcrumbs' => [
                ['label' => 'Services', 'href' => '/services'],
                ['label' => 'Requests', 'href' => '/service-requests'],
                ['label' => $req['request_code']],
            ],
            'req'   => $req,
            'items' => $repo->items((int) $req['id']),
            'files' => $repo->files((int) $req['id']),
        ]);
    }

    public function approveRequest(Request $request, array $params): Response
    {
        $userId = $this->userId();
        $repo = new ServiceRequestRepository();
        $req  = $repo->findForUser((int) ($params['id'] ?? 0), $userId);
        if (!$req) {
            $this->abort(404, 'Service request not found.');
        }
        if ($req['status'] !== 'quoted') {
            flash('error', 'This request is not awaiting your approval.');
            return $this->redirect('/service-requests/' . (int) $req['id']);
        }

        $repo->approve((int) $req['id'], $userId);
        (new NotificationService())->notify($userId, 'service', [
            'title'          => 'Quote approved',
            'body'           => "Thank you — you approved the quote for {$req['request_code']}. An invoice will follow shortly.",
            'url'            => '/service-requests/' . (int) $req['id'],
            'activity_label' => 'You approved quote for ' . $req['request_code'],
        ]);
        AuditLogger::log('service_request.approved', ['user_id' => $userId, 'request_id' => (int) $req['id']]);

        flash_toast('success', 'Quote approved. We\'ll prepare your invoice next.');
        return $this->redirect('/service-requests/' . (int) $req['id']);
    }

    private function storeRequestFile(FileUploadService $uploader, int $requestId, int $userId, array $file): void
    {
        try {
            $meta = $uploader->store($file, 'requests');
            (new ServiceRequestRepository())->addFile([
                'request_id'    => $requestId,
                'user_id'       => $userId,
                'original_name' => $meta['original_name'],
                'stored_name'   => $meta['stored_name'],
                'mime_type'     => $meta['mime_type'],
                'file_size'     => $meta['file_size'],
            ]);
        } catch (\RuntimeException $e) {
            flash_toast('warning', 'Request saved, but one attachment was skipped: ' . $e->getMessage());
        }
    }
}
