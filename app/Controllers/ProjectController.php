<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Repositories\InvoiceRepository;
use App\Repositories\ProjectRepository;
use App\Security\AuditLogger;
use App\Services\FileUploadService;
use App\Services\NotificationService;

/**
 * Customer view of projects: stages, updates, two-way messaging, and
 * authorised file upload/download. A project is only ever loaded for its
 * owner (findForUser), never by bare id.
 */
final class ProjectController extends Controller
{
    public function index(Request $request): Response
    {
        $userId = $this->userId();
        $status = $request->string('status');
        $all    = (new ProjectRepository())->allForUser($userId);
        $items  = $status !== '' ? array_values(array_filter($all, fn ($p) => $p['status'] === $status)) : $all;

        return $this->view('projects/index', [
            'pageTitle' => 'Projects',
            'activeNav' => '/projects',
            'projects'  => $items,
            'hasAny'    => $all !== [],
            'status'    => $status,
        ]);
    }

    public function show(Request $request, array $params): Response
    {
        $userId  = $this->userId();
        $repo    = new ProjectRepository();
        $project = $repo->findForUser((int) ($params['id'] ?? 0), $userId);
        if (!$project) {
            $this->abort(404, 'Project not found.');
        }

        $pid = (int) $project['id'];

        return $this->view('projects/show', [
            'pageTitle'   => $project['name'],
            'activeNav'   => '/projects',
            'breadcrumbs' => [
                ['label' => 'Projects', 'href' => '/projects'],
                ['label' => $project['name']],
            ],
            'project'  => $project,
            'stages'   => $repo->stages($pid),
            'tasks'    => $repo->tasks($pid),
            'updates'  => $repo->updates($pid),
            'messages' => $repo->messages($pid),
            'files'    => $repo->files($pid),
            'invoices' => (new InvoiceRepository())->allForUser($userId),
        ]);
    }

    public function sendMessage(Request $request, array $params): Response
    {
        $userId  = $this->userId();
        $repo    = new ProjectRepository();
        $project = $repo->findForUser((int) ($params['id'] ?? 0), $userId);
        if (!$project) {
            $this->abort(404, 'Project not found.');
        }

        $body = trim($request->string('body'));
        if ($body === '') {
            flash('error', 'Please type a message before sending.');
            return $this->back('/projects/' . (int) $project['id']);
        }
        if (mb_strlen($body) > 5000) {
            flash('error', 'Your message is too long (maximum 5,000 characters).');
            return $this->back('/projects/' . (int) $project['id']);
        }

        $repo->addMessage((int) $project['id'], $userId, 'customer', $body);
        $repo->touchUpdate((int) $project['id']);
        AuditLogger::log('project.message_sent', ['user_id' => $userId, 'project_id' => (int) $project['id']]);

        if ($request->isAjax()) {
            return $this->json(['ok' => true]);
        }
        return $this->redirect('/projects/' . (int) $project['id']);
    }

    public function uploadFile(Request $request, array $params): Response
    {
        $userId  = $this->userId();
        $repo    = new ProjectRepository();
        $project = $repo->findForUser((int) ($params['id'] ?? 0), $userId);
        if (!$project) {
            $this->abort(404, 'Project not found.');
        }

        $file = $request->file('file');
        if (!$file) {
            flash('error', 'Please choose a file to upload.');
            return $this->back('/projects/' . (int) $project['id']);
        }

        try {
            $meta = (new FileUploadService())->store($file, 'projects/' . (int) $project['id']);
        } catch (\RuntimeException $e) {
            flash('error', $e->getMessage());
            return $this->back('/projects/' . (int) $project['id']);
        }

        $repo->addFile([
            'project_id'       => (int) $project['id'],
            'user_id'          => $userId,
            'original_name'    => $meta['original_name'],
            'stored_name'      => $meta['stored_name'],
            'mime_type'        => $meta['mime_type'],
            'file_size'        => $meta['file_size'],
            'uploaded_by_role' => 'customer',
        ]);
        $repo->touchUpdate((int) $project['id']);
        AuditLogger::log('project.file_uploaded', ['user_id' => $userId, 'project_id' => (int) $project['id']]);

        flash_toast('success', 'File uploaded successfully.');
        return $this->redirect('/projects/' . (int) $project['id']);
    }

    public function downloadFile(Request $request, array $params): Response
    {
        $userId  = $this->userId();
        $repo    = new ProjectRepository();
        $project = $repo->findForUser((int) ($params['id'] ?? 0), $userId);
        if (!$project) {
            $this->abort(404, 'File not found.');
        }

        $file = $repo->findFile((int) ($params['fileId'] ?? 0), (int) $project['id']);
        if (!$file) {
            $this->abort(404, 'File not found.');
        }

        $path = FileUploadService::absolutePath((string) $file['stored_name']);
        if (!$path || !is_file($path)) {
            $this->abort(404, 'This file is no longer available.');
        }

        AuditLogger::log('project.file_downloaded', ['user_id' => $userId, 'file_id' => (int) $file['id']]);
        return Response::download((string) file_get_contents($path), (string) $file['original_name'], (string) ($file['mime_type'] ?: 'application/octet-stream'));
    }
}
