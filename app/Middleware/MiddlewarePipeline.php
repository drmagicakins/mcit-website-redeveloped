<?php
declare(strict_types=1);

namespace App\Middleware;

use App\Core\App;
use App\Core\Request;
use App\Core\Response;

/**
 * Chains middleware around a controller action. Each middleware may
 * return a Response early (e.g. redirect to login) or call $next.
 */
final class MiddlewarePipeline
{
    public function __construct(private App $container)
    {
    }

    public function handle(array $names, Request $request, callable $destination): Response
    {
        $next = $destination;
        // Build the chain inside-out so the first middleware wraps the last.
        foreach (array_reverse($names) as $name) {
            $middleware = $this->resolve($name);
            $inner = $next;
            $next = static fn (Request $req): Response => $middleware->handle($req, $inner);
        }
        return $next($request);
    }

    private function resolve(string $name): MiddlewareInterface
    {
        return match ($name) {
            'guest'       => new GuestMiddleware(),
            'auth'        => new AuthMiddleware(),
            'verified'    => new VerifiedMiddleware(),
            'csrf'        => new VerifyCsrfToken(),
            'guest_or_verified' => new GuestOrAuthMiddleware(),
            default       => throw new \RuntimeException('Unknown middleware: ' . $name),
        };
    }
}
