<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Repositories\DocumentRepository;
use App\Security\AuditLogger;
use App\Services\FileUploadService;

/**
 * Customer documents (contracts, quotations, invoices, receipts, reports).
 * Downloads are authorised per-user and streamed from private storage —
 * the file is never directly web-accessible.
 */
final class DocumentController extends Controller
{
    public function index(Request $request): Response
    {
        $userId   = $this->userId();
        $category = $request->string('category');
        $repo     = new DocumentRepository();

        return $this->view('documents/index', [
            'pageTitle' => 'Documents',
            'activeNav' => '/documents',
            'documents' => $repo->allForUser($userId, $category),
            'categories' => $repo->categoriesForUser($userId),
            'category'  => $category,
        ]);
    }

    public function download(Request $request, array $params): Response
    {
        $userId = $this->userId();
        $doc = (new DocumentRepository())->findForUser((int) ($params['id'] ?? 0), $userId);
        if (!$doc) {
            $this->abort(404, 'Document not found.');
        }
        $path = FileUploadService::absolutePath((string) $doc['stored_name']);
        if (!$path || !is_file($path)) {
            $this->abort(404, 'This document is no longer available.');
        }
        AuditLogger::log('document.downloaded', ['user_id' => $userId, 'document_id' => (int) $doc['id']]);
        return Response::download((string) file_get_contents($path), (string) $doc['original_name'], (string) ($doc['mime_type'] ?: 'application/octet-stream'));
    }
}
