<?php
declare(strict_types=1);

namespace App\Core;

/**
 * HTTP request wrapper. Controllers never read $_GET/$_POST directly;
 * they ask the request so that input handling (trimming, type coercion)
 * is consistent and testable.
 */
final class Request
{
    public function __construct(
        public readonly string $method,
        public readonly string $path,
        private array $query,
        private array $body,
        private array $server,
        private array $files
    ) {
    }

    public static function capture(): self
    {
        $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
        // Method override for forms that cannot send PUT/PATCH/DELETE.
        if ($method === 'POST' && isset($_POST['_method'])) {
            $override = strtoupper((string) $_POST['_method']);
            if (in_array($override, ['PUT', 'PATCH', 'DELETE'], true)) {
                $method = $override;
            }
        }

        $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $path = rawurldecode($path);
        if (strlen($path) > 1) {
            $path = rtrim($path, '/');
        }

        return new self($method, $path === '' ? '/' : $path, $_GET, $_POST, $_SERVER, $_FILES);
    }

    public function isPost(): bool
    {
        return $this->method === 'POST';
    }

    public function isGet(): bool
    {
        return $this->method === 'GET';
    }

    /** Read a scalar input value (query or body). */
    public function input(string $key, mixed $default = null): mixed
    {
        $value = $this->body[$key] ?? $this->query[$key] ?? $default;
        if (is_string($value)) {
            $value = trim($value);
        }
        return $value;
    }

    public function string(string $key, string $default = ''): string
    {
        $value = $this->input($key, $default);
        return is_scalar($value) ? (string) $value : $default;
    }

    public function int(string $key, int $default = 0): int
    {
        $value = filter_var($this->input($key, $default), FILTER_VALIDATE_INT);
        return $value === false ? $default : (int) $value;
    }

    public function bool(string $key): bool
    {
        $value = $this->input($key);
        return in_array($value, ['1', 1, true, 'true', 'on', 'yes'], true);
    }

    /** @return array<int,string> */
    public function csv(string $key): array
    {
        $value = $this->input($key, []);
        if (!is_array($value)) {
            $value = explode(',', (string) $value);
        }
        return array_values(array_filter(array_map(static fn ($v) => trim((string) $v), $value), static fn ($v) => $v !== ''));
    }

    public function all(): array
    {
        return array_merge($this->query, $this->body);
    }

    /** @return array<string,mixed>|null */
    public function file(string $key): ?array
    {
        $file = $this->files[$key] ?? null;
        if (!is_array($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        return $file;
    }

    public function header(string $name): string
    {
        $key = 'HTTP_' . strtoupper(str_replace('-', '_', $name));
        return (string) ($this->server[$key] ?? '');
    }

    public function ip(): string
    {
        // Trust proxies only if configured; otherwise the direct peer address.
        return (string) ($this->server['REMOTE_ADDR'] ?? '0.0.0.0');
    }

    public function userAgent(): string
    {
        return substr((string) ($this->server['HTTP_USER_AGENT'] ?? ''), 0, 500);
    }

    public function isSecure(): bool
    {
        if (!empty($this->server['HTTPS']) && $this->server['HTTPS'] !== 'off') {
            return true;
        }
        return (int) ($this->server['SERVER_PORT'] ?? 80) === 443;
    }

    public function isAjax(): bool
    {
        return strtolower($this->header('X-Requested-With')) === 'xmlhttprequest'
            || str_contains(strtolower($this->header('Accept')), 'application/json');
    }
}
