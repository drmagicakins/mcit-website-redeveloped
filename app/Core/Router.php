<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Router: maps METHOD + path pattern to a controller action.
 *
 * Patterns support {name} placeholders, e.g. /projects/{id}. Placeholders
 * are matched as URL segments and passed to the action as an associative
 * array of parameters. Route matching is deliberately strict — an
 * unknown path returns 404 rather than falling through to another page.
 */
final class Router
{
    /** @var array<int,array{method:string,pattern:string,regex:string,handler:callable,middleware:array}> */
    private array $routes = [];

    /**
     * @param string $method  GET|POST|PUT|PATCH|DELETE
     * @param string $pattern route without query string, e.g. /projects/{id}
     * @param array{0:class-string,1:string} $handler [Controller::class, 'method']
     * @param string[] $middleware names resolved by the Kernel
     */
    public function add(string $method, string $pattern, array $handler, array $middleware = [], string $name = ''): self
    {
        $regex = preg_replace('#\{([a-zA-Z_][a-zA-Z0-9_]*)\}#', '(?P<$1>[^/]+)', $pattern);
        $this->routes[] = [
            'method'     => strtoupper($method),
            'pattern'    => $pattern,
            'regex'      => '#^' . $regex . '$#',
            'handler'    => $handler,
            'middleware' => $middleware,
            'name'       => $name,
        ];
        return $this;
    }

    public function get(string $pattern, array $handler, array $middleware = [], string $name = ''): self
    {
        return $this->add('GET', $pattern, $handler, $middleware, $name);
    }

    public function post(string $pattern, array $handler, array $middleware = [], string $name = ''): self
    {
        return $this->add('POST', $pattern, $handler, $middleware, $name);
    }

    public function delete(string $pattern, array $handler, array $middleware = [], string $name = ''): self
    {
        return $this->add('DELETE', $pattern, $handler, $middleware, $name);
    }

    /**
     * Resolve a request to a route.
     *
     * @return array{handler:callable,middleware:array,params:array<string,string>}|null
     */
    public function match(string $method, string $path): ?array
    {
        $method = strtoupper($method);
        $pathMatchedOtherMethod = false;

        foreach ($this->routes as $route) {
            if (!preg_match($route['regex'], $path, $matches)) {
                continue;
            }
            // HEAD is served by the GET handler.
            $routeMethod = $route['method'];
            if (!($routeMethod === $method || ($method === 'HEAD' && $routeMethod === 'GET'))) {
                $pathMatchedOtherMethod = true;
                continue;
            }

            $params = [];
            foreach ($matches as $key => $value) {
                if (!is_int($key)) {
                    $params[$key] = $value;
                }
            }

            return [
                'handler'    => $route['handler'],
                'middleware' => $route['middleware'],
                'params'     => $params,
                'name'       => $route['name'],
            ];
        }

        return $pathMatchedOtherMethod ? ['methodNotAllowed' => true] : null;
    }
}
