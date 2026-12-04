<?php
declare(strict_types=1);

namespace App\Core;

use App\Security\AuthContext;

/**
 * Base controller. Provides the pieces every controller needs: rendering
 * to a layout, JSON responses, current-user shortcuts and authorization
 * helpers — so no controller ever exposes internals directly.
 */
abstract class Controller
{
    public function __construct(protected App $container)
    {
    }

    /**
     * Render a view inside the authenticated app shell.
     *
     * @param array<string,mixed> $data
     */
    protected function view(string $view, array $data = [], string $layout = 'app'): Response
    {
        $data['pageTitle']   = $data['pageTitle'] ?? APP_NAME;
        $data['currentPath'] = $data['currentPath'] ?? (parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
        $data['breadcrumbs'] = $data['breadcrumbs'] ?? [];
        $data['activeNav']   = $data['activeNav'] ?? $data['currentPath'];

        $html = $this->container->make(\App\Services\View::class)->render($view, $data, $layout);
        return Response::html($html);
    }

    /** Render a guest page (login, register, etc.). */
    protected function guestView(string $view, array $data = []): Response
    {
        $data['pageTitle'] = $data['pageTitle'] ?? APP_NAME;
        $html = $this->container->make(\App\Services\View::class)->render($view, $data, 'guest');
        return Response::html($html);
    }

    protected function json(array $data, int $status = 200): Response
    {
        return Response::json($data, $status);
    }

    protected function redirect(string $path, int $status = 302): Response
    {
        return Response::redirect($path, $status);
    }

    protected function back(string $fallback = '/dashboard'): Response
    {
        $referer = (string) ($_SERVER['HTTP_REFERER'] ?? '');
        $path = $referer !== '' ? (parse_url($referer, PHP_URL_PATH) ?: '') : '';
        return Response::redirect($path !== '' ? $path : $fallback);
    }

    protected function userId(): int
    {
        return AuthContext::id();
    }

    protected function user(): array
    {
        return AuthContext::user() ?? [];
    }

    protected function profile(): array
    {
        return AuthContext::profile() ?? [];
    }

    /** Flash validation errors and old input, then redirect back. */
    protected function withErrors(array $errors, array $old = [], string $target = ''): Response
    {
        $_SESSION['_errors'] = $errors;
        unset($old[CSRF_FIELD], $old['password'], $old['password_confirmation'], $old['current_password'], $old['new_password']);
        $_SESSION['_old'] = $old;
        return Response::redirect($target !== '' ? $target : '/dashboard');
    }

    protected function requireVerified(): void
    {
        if (!AuthContext::isVerified()) {
            throw new HttpException(403, 'Please verify your email address to continue.');
        }
    }

    protected function abort(int $status, string $message = ''): never
    {
        throw new HttpException($status, $message);
    }
}
