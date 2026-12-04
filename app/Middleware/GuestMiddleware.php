<?php
declare(strict_types=1);

namespace App\Middleware;

use App\Core\Request;
use App\Core\Response;

/**
 * Only for guests. A signed-in customer hitting /login or /register is
 * sent to the dashboard instead of seeing the form again.
 */
final class GuestMiddleware implements MiddlewareInterface
{
    public function handle(Request $request, callable $next): Response
    {
        if (!empty($_SESSION['user_id'])) {
            return Response::redirect('/dashboard');
        }
        return $next($request);
    }
}
