<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Core\Request;
use App\Core\Response;

/**
 * Global search across the customer's own services, projects, invoices,
 * domains, tickets and documents. Every query is scoped by user_id — a
 * customer can never see another customer's results. Results are grouped
 * by section for both the HTML page and the JSON endpoint.
 */
final class SearchController extends Controller
{
    public function index(Request $request): Response
    {
        $q = trim($request->string('q'));
        return $this->view('search/index', [
            'pageTitle' => $q !== '' ? 'Search: ' . $q : 'Search',
            'activeNav' => '/search',
            'query'     => $q,
            'groups'    => $q !== '' ? $this->search($this->userId(), $q) : [],
        ]);
    }

    public function api(Request $request): Response
    {
        $q = trim($request->string('q'));
        if (mb_strlen($q) < 2) {
            return $this->json(['ok' => true, 'query' => $q, 'groups' => []]);
        }
        return $this->json(['ok' => true, 'query' => $q, 'groups' => $this->search($this->userId(), $q)]);
    }

    /**
     * @return array<string,array{label:string,items:array<int,array{title:string,meta:string,href:string}>}>
     */
    private function search(int $userId, string $q): array
    {
        $db = Database::pdo();
        $like = '%' . str_replace(['%', '_'], ['\\%', '\\_'], $q) . '%';
        $limit = 6;
        $out = [];

        // Services
        $stmt = $db->prepare('SELECT id, name, service_code, status FROM customer_services WHERE user_id = ? AND deleted_at IS NULL AND (name LIKE ? OR service_code LIKE ?) LIMIT ' . $limit);
        $stmt->execute([$userId, $like, $like]);
        $items = [];
        foreach ($stmt->fetchAll() as $r) {
            $items[] = ['title' => $r['name'], 'meta' => $r['service_code'] . ' · ' . ucfirst($r['status']), 'href' => '/services/' . (int) $r['id']];
        }
        if ($items) { $out['Services'] = ['label' => 'Services', 'items' => $items]; }

        // Projects
        $stmt = $db->prepare('SELECT id, name, project_code, status FROM projects WHERE user_id = ? AND deleted_at IS NULL AND (name LIKE ? OR project_code LIKE ?) LIMIT ' . $limit);
        $stmt->execute([$userId, $like, $like]);
        $items = [];
        foreach ($stmt->fetchAll() as $r) {
            $items[] = ['title' => $r['name'], 'meta' => $r['project_code'] . ' · ' . ucfirst(str_replace('_', ' ', $r['status'])), 'href' => '/projects/' . (int) $r['id']];
        }
        if ($items) { $out['Projects'] = ['label' => 'Projects', 'items' => $items]; }

        // Invoices / billing
        $stmt = $db->prepare('SELECT id, invoice_number, description, total, status FROM invoices WHERE user_id = ? AND (invoice_number LIKE ? OR description LIKE ?) LIMIT ' . $limit);
        $stmt->execute([$userId, $like, $like]);
        $items = [];
        foreach ($stmt->fetchAll() as $r) {
            $items[] = ['title' => $r['invoice_number'], 'meta' => $r['description'] . ' · ' . money($r['total']), 'href' => '/invoices/' . (int) $r['id']];
        }
        if ($items) { $out['Billing'] = ['label' => 'Billing', 'items' => $items]; }

        // Domains
        $stmt = $db->prepare('SELECT id, domain_name, status FROM domains WHERE user_id = ? AND deleted_at IS NULL AND domain_name LIKE ? LIMIT ' . $limit);
        $stmt->execute([$userId, $like]);
        $items = [];
        foreach ($stmt->fetchAll() as $r) {
            $items[] = ['title' => $r['domain_name'], 'meta' => ucfirst($r['status']), 'href' => '/domains/' . (int) $r['id']];
        }
        if ($items) { $out['Domains'] = ['label' => 'Domains', 'items' => $items]; }

        // Tickets
        $stmt = $db->prepare('SELECT id, ticket_code, subject, status FROM support_tickets WHERE user_id = ? AND deleted_at IS NULL AND (subject LIKE ? OR ticket_code LIKE ?) LIMIT ' . $limit);
        $stmt->execute([$userId, $like, $like]);
        $items = [];
        foreach ($stmt->fetchAll() as $r) {
            $items[] = ['title' => $r['subject'], 'meta' => $r['ticket_code'] . ' · ' . ucfirst($r['status']), 'href' => '/support/tickets/' . (int) $r['id']];
        }
        if ($items) { $out['Support'] = ['label' => 'Support', 'items' => $items]; }

        // Documents
        $stmt = $db->prepare('SELECT id, title, category FROM documents WHERE user_id = ? AND deleted_at IS NULL AND is_downloadable = 1 AND title LIKE ? LIMIT ' . $limit);
        $stmt->execute([$userId, $like]);
        $items = [];
        foreach ($stmt->fetchAll() as $r) {
            $items[] = ['title' => $r['title'], 'meta' => ucfirst($r['category']), 'href' => '/download/document/' . (int) $r['id']];
        }
        if ($items) { $out['Documents'] = ['label' => 'Documents', 'items' => $items]; }

        return $out;
    }
}
