<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Repositories\NotificationRepository;

/**
 * Notification centre. Notifications are strictly per-user; marking read is
 * scoped to the owner in the repository.
 */
final class NotificationController extends Controller
{
    public function index(Request $request): Response
    {
        $userId = $this->userId();
        $type   = $request->string('type');
        $repo   = new NotificationRepository();

        return $this->view('notifications/index', [
            'pageTitle'    => 'Notifications',
            'activeNav'    => '/notifications',
            'notifications' => $repo->allForUser($userId, 100, $type !== '' ? $type : null),
            'type'         => $type,
            'unread'       => $repo->unreadCount($userId),
        ]);
    }

    public function markRead(Request $request, array $params): Response
    {
        (new NotificationRepository())->markRead((int) ($params['id'] ?? 0), $this->userId());
        if ($request->isAjax()) {
            return $this->json(['ok' => true]);
        }
        return $this->back('/notifications');
    }

    public function markAllRead(Request $request): Response
    {
        (new NotificationRepository())->markAllRead($this->userId());
        if ($request->isAjax()) {
            return $this->json(['ok' => true]);
        }
        flash_toast('success', 'All notifications marked as read.');
        return $this->redirect('/notifications');
    }
}
