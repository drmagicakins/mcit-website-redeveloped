<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Repositories\InvoiceRepository;
use App\Repositories\PaymentRepository;
use App\Security\AuditLogger;

/**
 * Invoices: customer list, invoice document, printable PDF and receipt.
 * Ownership is enforced by findForUser; every access is audit-logged.
 */
final class InvoiceController extends Controller
{
    public function index(Request $request): Response
    {
        $userId  = $this->userId();
        $status  = $request->string('status');
        $search  = $request->string('q');
        $repo    = new InvoiceRepository();

        return $this->view('invoices/index', [
            'pageTitle' => 'Invoices',
            'activeNav' => '/invoices',
            'invoices'  => $repo->allForUser($userId, ['status' => $status, 'search' => $search]),
            'status'    => $status,
            'search'    => $search,
            'counts'    => $repo->counts($userId),
        ]);
    }

    public function show(Request $request, array $params): Response
    {
        $userId = $this->userId();
        $repo   = new InvoiceRepository();
        $invoice = $repo->findForUser((int) ($params['id'] ?? 0), $userId);
        if (!$invoice) {
            $this->abort(404, 'Invoice not found.');
        }
        AuditLogger::log('invoice.viewed', ['user_id' => $userId, 'invoice_id' => (int) $invoice['id']]);

        return $this->view('invoices/show', [
            'pageTitle'   => $invoice['invoice_number'],
            'activeNav'   => '/invoices',
            'breadcrumbs' => [
                ['label' => 'Invoices', 'href' => '/invoices'],
                ['label' => $invoice['invoice_number']],
            ],
            'invoice'  => $invoice,
            'items'    => $repo->items((int) $invoice['id']),
            'payments' => (new PaymentRepository())->successfulForInvoice((int) $invoice['id']),
            'download' => (bool) $request->bool('download'),
        ]);
    }

    public function pdf(Request $request, array $params): Response
    {
        $userId  = $this->userId();
        $invoice = (new InvoiceRepository())->findForUser((int) ($params['id'] ?? 0), $userId);
        if (!$invoice) {
            $this->abort(404, 'Invoice not found.');
        }
        $items = (new InvoiceRepository())->items((int) $invoice['id']);

        // Serve a clean, print-optimised HTML document the browser can save
        // as PDF (Print → Save as PDF). No external PDF library is bundled.
        AuditLogger::log('invoice.pdf', ['user_id' => $userId, 'invoice_id' => (int) $invoice['id']]);

        $html = $this->container->make(\App\Services\View::class)->renderPartial('invoices/print', [
            'invoice' => $invoice,
            'items'   => $items,
        ]);
        return Response::html($html)->header('Content-Disposition', 'inline; filename="' . $invoice['invoice_number'] . '.html"');
    }

    public function receipt(Request $request, array $params): Response
    {
        $userId  = $this->userId();
        $invoice = (new InvoiceRepository())->findForUser((int) ($params['id'] ?? 0), $userId);
        if (!$invoice) {
            $this->abort(404, 'Invoice not found.');
        }
        $payments = (new PaymentRepository())->successfulForInvoice((int) $invoice['id']);
        if ($payments === []) {
            flash('error', 'A receipt is available once this invoice is paid.');
            return $this->redirect('/invoices/' . (int) $invoice['id']);
        }

        return $this->view('invoices/receipt', [
            'pageTitle'   => 'Receipt — ' . $invoice['invoice_number'],
            'activeNav'   => '/invoices',
            'breadcrumbs' => [
                ['label' => 'Invoices', 'href' => '/invoices'],
                ['label' => $invoice['invoice_number'], 'href' => '/invoices/' . (int) $invoice['id']],
                ['label' => 'Receipt'],
            ],
            'invoice'  => $invoice,
            'payment'  => $payments[0],
            'items'    => (new InvoiceRepository())->items((int) $invoice['id']),
        ]);
    }
}
