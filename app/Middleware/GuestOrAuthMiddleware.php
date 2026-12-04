<?php
declare(strict_types=1);

namespace App\Middleware;

use App\Core\Request;
use App\Core\Response;
use App\Repositories\CustomerRepository;
use App\Repositories\UserRepository;
use App\Security\AuthContext;

/**
 * For pages that are usable while logged in but must be reachable by
 * guests too (e.g. the verification notice). Loads the user if present,
 * otherwise proceeds as a guest.
 */
final class GuestOrAuthMiddleware implements MiddlewareInterface
{
    public function handle(Request $request, callable $next): Response
    {
        $userId = (int) ($_SESSION['user_id'] ?? 0);
        if ($userId > 0) {
            $user = (new UserRepository())->findById($userId);
            if ($user && ($user['status'] ?? 'active') === 'active') {
                AuthContext::set($user, (new CustomerRepository())->forUser($userId), (int) ($_SESSION['_session_row'] ?? 0) ?: null);
            }
        }
        return $next($request);
    }
}
