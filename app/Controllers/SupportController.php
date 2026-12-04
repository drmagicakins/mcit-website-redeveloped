<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Repositories\ServiceRepository;
use App\Repositories\TicketRepository;
use App\Security\AuditLogger;
use App\Security\RateLimiter;
use App\Services\FileUploadService;
use App\Services\NotificationService;
use App\Validation\Validator;

/**
 * Support tickets (create, reply, status, attachments) and the knowledge
 * base. Tickets and attachments are only ever loaded for their owner.
 */
final class SupportController extends Controller
{
    public function index(Request $request): Response
    {
        $userId = $this->userId();
        $status = $request->string('status');
        $search = $request->string('q');

        return $this->view('support/index', [
            'pageTitle' => 'Support',
            'activeNav' => '/support',
            'tickets'   => (new TicketRepository())->allForUser($userId, ['status' => $status, 'search' => $search]),
            'status'    => $status,
            'search'    => $search,
        ]);
    }

    public function create(Request $request): Response
    {
        return $this->view('support/create', [
            'pageTitle'   => 'New support ticket',
            'activeNav'   => '/support',
            'breadcrumbs' => [
                ['label' => 'Support', 'href' => '/support'],
                ['label' => 'New ticket'],
            ],
            'services'    => (new ServiceRepository())->allForUser($this->userId()),
            'presetService' => $request->int('service_id'),
        ]);
    }

    public function store(Request $request): Response
    {
        $userId = $this->userId();
        if (!RateLimiter::attempt('ticket:' . $userId, 10, 3600)) {
            flash('error', 'You have opened several tickets recently. Please wait before opening another.');
            return $this->redirect('/support/new');
        }

        $data = [
            'subject'  => $request->string('subject'),
            'service_id' => $request->int('service_id'),
            'priority' => $request->string('priority', 'normal'),
            'message'  => $request->string('message'),
        ];

        $v = Validator::make($data, [
            'subject'  => 'required|min:5|max:190',
            'priority' => 'required|in:low,normal,high,urgent',
            'message'  => 'required|min:20|max:8000',
        ], ['message' => 'Description']);

        $errors = $v->errors();
        if ($data['service_id'] > 0 && !(new ServiceRepository())->findForUser($data['service_id'], $userId)) {
            $errors['service_id'] = 'That service is not on your account.';
        }
        if ($errors !== []) {
            return $this->withErrors($errors, [
                'subject' => $data['subject'], 'priority' => $data['priority'],
                'message' => $data['message'], 'service_id' => (string) $data['service_id'],
            ], '/support/new');
        }

        $repo = new TicketRepository();
        $code = $repo->nextCode();
        $slaHours = (int) settings('support.ticket_sla_hours', 24);
        $ticketId = $repo->create([
            'user_id'     => $userId,
            'ticket_code' => $code,
            'subject'     => $data['subject'],
            'service_id'  => $data['service_id'] > 0 ? $data['service_id'] : null,
            'priority'    => $data['priority'],
            'status'      => 'open',
            'sla_hours'   => $slaHours > 0 ? $slaHours : null,
        ]);

        $user = $this->user();
        $authorName = trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? '')) ?: 'Customer';
        $messageId = $repo->addMessage([
            'ticket_id'   => $ticketId,
            'user_id'     => $userId,
            'author_role' => 'customer',
            'author_name' => $authorName,
            'body'        => $data['message'],
        ]);

        $this->handleAttachments($request, $repo, $ticketId, $messageId, $userId);

        (new NotificationService())->notify($userId, 'support', [
            'title'          => 'Support ticket ' . $code . ' created',
            'body'           => 'We received your request and will respond as soon as possible.',
            'url'            => '/support/tickets/' . $ticketId,
            'activity_label' => 'You opened support ticket ' . $code,
        ]);
        AuditLogger::log('ticket.created', ['user_id' => $userId, 'ticket_id' => $ticketId]);

        flash_toast('success', 'Ticket created. Our team will be in touch.');
        return $this->redirect('/support/tickets/' . $ticketId);
    }

    public function show(Request $request, array $params): Response
    {
        $userId = $this->userId();
        $repo   = new TicketRepository();
        $ticket = $repo->findForUser((int) ($params['id'] ?? 0), $userId);
        if (!$ticket) {
            $this->abort(404, 'Ticket not found.');
        }

        $attachments = [];
        foreach ($repo->attachments((int) $ticket['id']) as $att) {
            $attachments[(int) ($att['ticket_message_id'] ?? 0)][] = $att;
        }

        return $this->view('support/show', [
            'pageTitle'   => $ticket['ticket_code'],
            'activeNav'   => '/support',
            'breadcrumbs' => [
                ['label' => 'Support', 'href' => '/support'],
                ['label' => $ticket['ticket_code']],
            ],
            'ticket'      => $ticket,
            'messages'    => $repo->messages((int) $ticket['id']),
            'attachments' => $attachments,
            'slaNote'     => settings('support.ticket_sla_note', ''),
        ]);
    }

    public function reply(Request $request, array $params): Response
    {
        $userId = $this->userId();
        $repo   = new TicketRepository();
        $ticket = $repo->findForUser((int) ($params['id'] ?? 0), $userId);
        if (!$ticket) {
            $this->abort(404, 'Ticket not found.');
        }
        if (in_array($ticket['status'], ['closed'], true)) {
            flash('error', 'This ticket is closed. Reopen it to continue the conversation.');
            return $this->redirect('/support/tickets/' . (int) $ticket['id']);
        }

        if (!RateLimiter::attempt('ticket-reply:' . $userId, 30, 3600)) {
            flash('error', 'Too many replies in a short time. Please wait a moment.');
            return $this->redirect('/support/tickets/' . (int) $ticket['id']);
        }

        $body = trim($request->string('body'));
        $file = $request->file('attachment');
        if ($body === '' && !$file) {
            flash('error', 'Please type a reply or attach a file.');
            return $this->redirect('/support/tickets/' . (int) $ticket['id']);
        }

        $user = $this->user();
        $authorName = trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? '')) ?: 'Customer';
        $messageId = $repo->addMessage([
            'ticket_id'   => (int) $ticket['id'],
            'user_id'     => $userId,
            'author_role' => 'customer',
            'author_name' => $authorName,
            'body'        => $body !== '' ? $body : '(attachment)',
        ]);
        $this->handleAttachments($request, $repo, (int) $ticket['id'], $messageId, $userId);

        // A customer reply moves an open/waiting ticket back to in-progress.
        $newStatus = in_array($ticket['status'], ['open', 'waiting', 'waiting_customer'], true) ? 'in_progress' : $ticket['status'];
        $repo->touch((int) $ticket['id'], $newStatus);
        AuditLogger::log('ticket.replied', ['user_id' => $userId, 'ticket_id' => (int) $ticket['id']]);

        flash_toast('success', 'Reply sent.');
        return $this->redirect('/support/tickets/' . (int) $ticket['id']);
    }

    public function changeStatus(Request $request, array $params): Response
    {
        $userId = $this->userId();
        $repo   = new TicketRepository();
        $ticket = $repo->findForUser((int) ($params['id'] ?? 0), $userId);
        if (!$ticket) {
            $this->abort(404, 'Ticket not found.');
        }

        $action = $request->string('action');
        $map = ['close' => 'closed', 'reopen' => 'open', 'resolve' => 'resolved'];
        if (!isset($map[$action])) {
            flash('error', 'Unknown action.');
            return $this->redirect('/support/tickets/' . (int) $ticket['id']);
        }
        // Only allow reopening resolved/closed tickets, and closing open ones.
        if ($action === 'reopen' && !in_array($ticket['status'], ['resolved', 'closed'], true)) {
            flash('error', 'This ticket is already open.');
            return $this->redirect('/support/tickets/' . (int) $ticket['id']);
        }

        $repo->setStatus((int) $ticket['id'], $map[$action]);
        AuditLogger::log('ticket.status_changed', ['user_id' => $userId, 'ticket_id' => (int) $ticket['id'], 'to' => $map[$action]]);
        flash_toast('success', 'Ticket updated.');
        return $this->redirect('/support/tickets/' . (int) $ticket['id']);
    }

    public function downloadAttachment(Request $request, array $params): Response
    {
        $userId = $this->userId();
        $repo   = new TicketRepository();
        $ticket = $repo->findForUser((int) ($params['id'] ?? 0), $userId);
        if (!$ticket) {
            $this->abort(404, 'Attachment not found.');
        }
        $att = $repo->findAttachment((int) ($params['attachmentId'] ?? 0), (int) $ticket['id']);
        if (!$att) {
            $this->abort(404, 'Attachment not found.');
        }
        $path = FileUploadService::absolutePath((string) $att['stored_name']);
        if (!$path || !is_file($path)) {
            $this->abort(404, 'This file is no longer available.');
        }
        AuditLogger::log('ticket.attachment_downloaded', ['user_id' => $userId, 'attachment_id' => (int) $att['id']]);
        return Response::download((string) file_get_contents($path), (string) $att['original_name'], (string) ($att['mime_type'] ?: 'application/octet-stream'));
    }

    public function messages(Request $request): Response
    {
        // Unified inbox across open support conversations (project messages are
        // surfaced on each project page). Keep it simple: list open tickets.
        return $this->view('support/messages', [
            'pageTitle' => 'Messages',
            'activeNav' => '/messages',
            'tickets'   => (new TicketRepository())->allForUser($this->userId()),
        ]);
    }

    public function knowledgeBase(Request $request): Response
    {
        $articles = [];
        try {
            $stmt = \App\Core\Database::pdo()->query("SELECT * FROM knowledge_articles WHERE is_published = 1 ORDER BY category, title");
            $articles = $stmt->fetchAll();
        } catch (\Throwable) {
            $articles = [];
        }
        $byCategory = [];
        foreach ($articles as $a) {
            $byCategory[$a['category']][] = $a;
        }

        return $this->view('support/knowledge-base', [
            'pageTitle'   => 'Knowledge base',
            'activeNav'   => '/knowledge-base',
            'byCategory'  => $byCategory,
        ]);
    }

    private function handleAttachments(Request $request, TicketRepository $repo, int $ticketId, int $messageId, int $userId): void
    {
        $uploader = new FileUploadService();
        $files = $request->file('attachment');
        if (!$files) {
            return;
        }
        // Support both a single file and an array of files.
        $single = isset($files['name']) && is_array($files['name']);
        $list = $single
            ? array_map(static fn ($i) => [
                'name' => $files['name'][$i], 'type' => $files['type'][$i], 'tmp_name' => $files['tmp_name'][$i],
                'error' => $files['error'][$i], 'size' => $files['size'][$i],
            ], array_keys($files['name']))
            : [$files];

        foreach ($list as $file) {
            if ((int) ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
                continue;
            }
            try {
                $meta = $uploader->store($file, 'tickets/' . $ticketId);
                $repo->addAttachment([
                    'ticket_id'         => $ticketId,
                    'ticket_message_id' => $messageId,
                    'user_id'           => $userId,
                    'original_name'     => $meta['original_name'],
                    'stored_name'       => $meta['stored_name'],
                    'mime_type'         => $meta['mime_type'],
                    'file_size'         => $meta['file_size'],
                ]);
            } catch (\RuntimeException $e) {
                flash_toast('warning', 'One attachment was skipped: ' . $e->getMessage());
            }
        }
    }
}
