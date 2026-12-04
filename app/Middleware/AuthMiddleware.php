<?php
declare(strict_types=1);

namespace App\Middleware;

use App\Core\Request;
use App\Core\Response;
use App\Repositories\CustomerRepository;
use App\Repositories\SessionRepository;
use App\Repositories\UserRepository;
use App\Security\AuthContext;

/**
 * Loads the authenticated user from the session on every request and
 * re-validates the identity against the database (so a suspended user is
 * locked out immediately, not at next login). Also validates the session
 * row for the device list and fingerprint binding.
 */
final class AuthMiddleware implements MiddlewareInterface
{
    public function handle(Request $request, callable $next): Response
    {
        $userId = (int) ($_SESSION['user_id'] ?? 0);
        if ($userId <= 0) {
            return $this->toLogin($request);
        }

        // Fingerprint binding — a stolen session used from a different
        // browser is rejected (the user re-authenticates).
        $expected = (string) ($_SESSION['_fp'] ?? '');
        $actual   = \App\Security\Authenticator::fingerprint();
        if ($expected !== '' && !hash_equals($expected, $actual)) {
            \App\Services\SessionService::destroy();
            flash('error', 'For your security, please sign in again.');
            return $this->toLogin($request);
        }

        $users = new UserRepository();
        $user  = $users->findById($userId);
        if (!$user || ($user['status'] ?? 'active') !== 'active') {
            \App\Services\SessionService::destroy();
            flash('error', 'Your account is no longer available. Please contact support.');
            return $this->toLogin($request);
        }

        // Session row: if it was revoked (logout elsewhere / admin), end it.
        $sessionRow = (int) ($_SESSION['_session_row'] ?? 0);
        $sessions   = new SessionRepository();
        if ($sessionRow > 0) {
            $row = $sessions->find($sessionRow);
            if (!$row || !empty($row['revoked_at'])) {
                \App\Services\SessionService::destroy();
                flash('error', 'This session was signed out. Please sign in again.');
                return $this->toLogin($request);
            }
            $sessions->touch($sessionRow, $request->ip());
        }

        AuthContext::set($user, (new CustomerRepository())->forUser($userId), $sessionRow ?: null);

        return $next($request);
    }

    private function toLogin(Request $request): Response
    {
        if ($request->isAjax()) {
            return Response::json(['ok' => false, 'message' => 'Please sign in to continue.', 'redirect' => '/login'], 401);
        }
        $intended = $request->path !== '/login' ? '?next=' . rawurlencode($request->path) : '';
        return Response::redirect('/login' . $intended);
    }
}
