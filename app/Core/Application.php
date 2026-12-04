<?php
declare(strict_types=1);

namespace App\Core;

use App\Services\View;

/**
 * Application kernel: wires services, dispatches the request through the
 * router and middleware pipeline, and renders errors safely.
 */
final class Application
{
    public readonly App $container;
    public readonly Router $router;

    public function __construct()
    {
        $this->container = App::get();
        $this->router    = new Router();
        $this->registerServices();
    }

    /** Route registration is deferred so CLI tools can bootstrap without
     *  the full HTTP stack. */
    private function loadRoutes(): void
    {
        if ($this->routesLoaded) {
            return;
        }
        $this->routesLoaded = true;
        RouterDefinitions::register($this->router);
    }

    private bool $routesLoaded = false;

    private function registerServices(): void
    {
        $c = $this->container;

        $c->bind(Database::class, static fn () => Database::pdo());
        $c->bind(View::class, static fn () => new View());
        $c->bind(\App\Services\AuthService::class, static fn () => new \App\Services\AuthService());
        $c->bind(\App\Services\SessionService::class, static fn () => new \App\Services\SessionService());
    }

    /** Run an incoming HTTP request and emit the response. */
    public function run(): void
    {
        $request  = Request::capture();
        $response = $this->handle($request);
        $response->send();
    }

    public function handle(Request $request): Response
    {
        $this->loadRoutes();
        try {
            $match = $this->router->match($request->method, $request->path);

            if ($match === null) {
                return $this->renderError(404, $request);
            }
            if (isset($match['methodNotAllowed'])) {
                return $this->renderError(405, $request);
            }

            $routeResult = [
                'handler'    => $match['handler'],
                'middleware' => $match['middleware'],
                'params'     => $match['params'],
            ];

            return $this->dispatch($request, $routeResult);
        } catch (HttpException $e) {
            return $this->renderError($e->getCode(), $request, $e->getMessage());
        } catch (\Throwable $e) {
            return $this->handleException($e, $request);
        }
    }

    private function dispatch(Request $request, array $route): Response
    {
        $middleware = new \App\Middleware\MiddlewarePipeline($this->container);
        return $middleware->handle($route['middleware'], $request, function (Request $request) use ($route): Response {
            [$class, $method] = $route['handler'];
            $controller = new $class($this->container);
            $params = array_map(static fn ($v) => is_string($v) ? urldecode($v) : $v, $route['params']);
            $result = $controller->{$method}($request, $params);

            if ($result instanceof Response) {
                return $result;
            }
            if (is_string($result)) {
                return Response::html($result);
            }
            return Response::html('');
        });
    }

    /**
     * Render a customer-facing error page. Error codes map to pages that
     * never expose stack traces, SQL or file paths.
     */
    public function renderError(int $status, Request $request, string $message = ''): Response
    {
        $view = null;
        try {
            $view = $this->container->make(View::class);
            $known = in_array($status, [403, 404, 405, 419, 429, 503], true);
            $body = $view->renderError($known ? $status : 500, $message);
        } catch (\Throwable) {
            $body = '<!doctype html><html><head><meta charset="utf-8"><title>Error</title></head><body style="font-family:system-ui;padding:3rem;text-align:center"><h1>' . $status . '</h1><p>Something went wrong.</p></body></html>';
        }

        return Response::html($body, $status);
    }

    private function handleException(\Throwable $e, Request $request): Response
    {
        // Log the full detail internally...
        $reference = 'ERR-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
        ErrorLog::report($e, $reference);

        // ...and show the customer only a safe reference.
        if ($request->isAjax()) {
            return Response::json([
                'ok'        => false,
                'message'   => 'Something went wrong. Please try again.',
                'reference' => $reference,
            ], 500);
        }

        try {
            return $this->container->make(View::class)->renderError(500, '', $reference);
        } catch (\Throwable) {
            $body = '<h1>Something went wrong.</h1><p>Reference: ' . $reference . '</p>';
        }

        return Response::html($body, 500);
    }
}
