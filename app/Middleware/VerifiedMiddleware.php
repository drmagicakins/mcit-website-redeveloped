<?php
declare(strict_types=1);

namespace App\Middleware;

use App\Core\Request;
use App\Core\Response;
use App\Security\AuthContext;

/**
 * Requires an email-verified account for the protected area. Unverified
 * customers are sent to the verification notice with a reminder.
 */
final class VerifiedMiddleware implements MiddlewareInterface
{
    public function handle(Request $request, callable $next): Response
    {
        if (!AuthContext::check()) {
            return Response::redirect('/login');
        }

        if (!AuthContext::isVerified()) {
            if ($request->isAjax()) {
                return Response::json(['ok' => false, 'message' => 'Please verify your email address to continue.', 'redirect' => '/verify-email'], 403);
            }
            return Response::redirect('/verify-email');
        }

        return $next($request);
    }
}
