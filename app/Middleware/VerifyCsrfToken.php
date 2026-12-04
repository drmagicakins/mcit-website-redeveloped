<?php
declare(strict_types=1);

namespace App\Middleware;

use App\Core\Request;
use App\Core\Response;
use App\Security\Csrf;

/**
 * Rejects any state-changing request whose CSRF token is missing or wrong.
 *
 * The token may arrive as a hidden form field (CSRF_FIELD) or, for fetch/
 * AJAX requests, in the `X-CSRF-Token` header. Idempotent methods
 * (GET/HEAD/OPTIONS) pass straight through.
 */
final class VerifyCsrfToken implements MiddlewareInterface
{
    private const SAFE_METHODS = ['GET', 'HEAD', 'OPTIONS'];

    public function handle(Request $request, callable $next): Response
    {
        if (in_array($request->method, self::SAFE_METHODS, true)) {
            return $next($request);
        }

        $token = $request->string(CSRF_FIELD);
        if ($token === '') {
            $token = $request->header('X-CSRF-Token');
        }

        if (!Csrf::check($token)) {
            if ($request->isAjax()) {
                return Response::json(
                    ['ok' => false, 'message' => 'Your session expired. Please refresh the page.'],
                    419
                );
            }

            flash_toast('error', 'Your session expired. Please try again.');
            $referer = (string) ($_SERVER['HTTP_REFERER'] ?? '');
            $target  = $referer !== '' ? (parse_url($referer, PHP_URL_PATH) ?: '/dashboard') : '/dashboard';
            return Response::redirect($target !== '' ? $target : '/dashboard');
        }

        return $next($request);
    }
}
