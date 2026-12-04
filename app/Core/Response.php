<?php
declare(strict_types=1);

namespace App\Core;

/**
 * HTTP response. Controllers return a Response; the Kernel sends it.
 * Redirects use absolute paths so open-redirect attempts from user
 * supplied URLs never take effect (only internal "/..." targets work).
 */
final class Response
{
    public int $status = 200;
    /** @var array<string,string> */
    public array $headers = [];
    public string $body = '';

    public function __construct(int $status = 200, string $body = '')
    {
        $this->status = $status;
        $this->body   = $body;
    }

    public static function html(string $body, int $status = 200): self
    {
        return (new self($status, $body))->header('Content-Type', 'text/html; charset=UTF-8');
    }

    public static function json(mixed $data, int $status = 200): self
    {
        return (new self($status, json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?: '{}'))
            ->header('Content-Type', 'application/json; charset=UTF-8');
    }

    public static function redirect(string $path, int $status = 302): self
    {
        // Only internal paths are accepted: strip CR/LF (header injection)
        // and reject protocol-relative or absolute URLs (open redirect).
        $path = str_replace(["\r", "\n"], '', $path);
        if (preg_match('#^(https?:)?//#i', $path)) {
            $path = '/dashboard';
        }
        if ($path === '' || $path[0] !== '/') {
            $path = '/' . ltrim($path, '/');
        }
        return (new self($status))->header('Location', $path);
    }

    public static function download(string $content, string $filename, string $mime = 'application/octet-stream'): self
    {
        $safe = preg_replace('/[^A-Za-z0-9._-]/', '_', $filename) ?: 'download';

        return (new self(200, $content))
            ->header('Content-Type', $mime)
            ->header('Content-Disposition', 'attachment; filename="' . $safe . '"')
            ->header('X-Content-Type-Options', 'nosniff')
            ->header('Cache-Control', 'private, no-store');
    }

    public static function noContent(): self
    {
        return new self(204);
    }

    public function header(string $name, string $value): self
    {
        $this->headers[$name] = $value;
        return $this;
    }

    public function send(): void
    {
        if (!headers_sent()) {
            http_response_code($this->status);
            foreach ($this->headers as $name => $value) {
                header($name . ': ' . $value);
            }
        }
        echo $this->body;
    }
}
