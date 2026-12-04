<?php
declare(strict_types=1);

namespace App\Services;

use App\Services\AuthService as Auth;

/**
 * PHP view renderer. Views are plain PHP templates under
 * /resources/views. They receive data via extract() but also have
 * access to the global helpers (e(), url(), money()...).
 *
 * A layout is rendered around the page: the page is captured into
 * $content, then the layout file is included. Neither ever contains
 * business logic — controllers pass ready-to-display data.
 */
final class View
{
    private static array $shared = [];

    public static function share(string $key, mixed $value): void
    {
        self::$shared[$key] = $value;
    }

    public static function shared(): array
    {
        return self::$shared + [
            'authUser'    => Auth::user(),
            'navCounts'   => (function () {
                try { return \App\Support\NavBadges::counts(); } catch (\Throwable) { return []; }
            })(),
            'appName'     => APP_NAME,
        ];
    }

    /**
     * Render a page inside a layout.
     *
     * @param string $view   view path relative to /resources/views, e.g. "dashboard/index"
     * @param array  $data   variables for the view
     * @param string $layout layout name, e.g. "app" or "guest"
     */
    public function render(string $view, array $data = [], string $layout = 'app'): string
    {
        $data += self::shared();

        $content = $this->renderFile($view, $data);
        $data['content'] = $content;

        return $this->renderFile('layouts/' . $layout, $data);
    }

    /** Render a standalone partial/view without a layout. */
    public function renderPartial(string $view, array $data = []): string
    {
        return $this->renderFile($view, $data + self::shared());
    }

    /** Backwards-compatible alias used by the kernel for error pages. */
    public function renderRaw(string $view, array $data = []): string
    {
        return $this->renderFile($view, $data + self::shared());
    }

    /**
     * Render a centred error page (used by the kernel).
     */
    public function renderError(int $status, string $message = '', ?string $reference = null): string
    {
        $file = RESOURCE_PATH . '/views/errors/' . $status . '.php';
        if (!is_file($file)) {
            $file = RESOURCE_PATH . '/views/errors/generic.php';
        }

        ob_start();
        extract([
            'status'    => $status,
            'message'   => $message,
            'reference' => $reference,
            'authUser'  => null,
        ], EXTR_SKIP);
        include $file;
        return (string) ob_get_clean();
    }

    /**
     * @param array<string,mixed> $data
     */
    private function renderFile(string $view, array $data): string
    {
        $file = RESOURCE_PATH . '/views/' . ltrim($view, '/');
        if (!str_ends_with($file, '.php')) {
            $file .= '.php';
        }
        if (!is_file($file)) {
            throw new \RuntimeException('View not found: ' . $view);
        }

        ob_start();
        extract($data, EXTR_SKIP);
        try {
            include $file;
        } finally {
            $output = ob_get_clean();
        }
        return (string) $output;
    }

    /** @return never */
    public function fail(string $message): void
    {
        throw new \RuntimeException($message);
    }
}
