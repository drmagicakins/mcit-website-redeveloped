<?php
/**
 * MCIT Client Area — global helper functions.
 * ---------------------------------------------------------------------
 * Small, dependency-free helpers used inside views and controllers.
 * All output helpers escape by default; only explicit *Raw functions
 * emit unescaped HTML, and those are only ever fed trusted templates.
 */

declare(strict_types=1);

if (!function_exists('e')) {
    /** Escape for HTML output. Use this for EVERY value echoed into a view. */
    function e(mixed $value): string
    {
        return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('url')) {
    /** Internal application URL, rooted at the app base path. */
    function url(string $path = '/'): string
    {
        $path = trim($path);
        if ($path === '' || $path === '#') {
            return '#';
        }
        if ($path[0] === '#') {
            return $path;
        }
        return '/' . ltrim($path, '/');
    }
}

if (!function_exists('assets')) {
    /** Static asset URL with cache-busting version. Directory-relative so the app
     *  also works when served from a sub-path during development. */
    function assets(string $path): string
    {
        $root  = base_path_for_assets();
        $clean = strtok($path, '?') ?: $path;
        $file  = PUBLIC_PATH . '/assets/' . ltrim($clean, '/');
        $ver   = is_file($file) ? filemtime($file) : null;
        return ($root ? '/' . trim($root, '/') : '') . '/assets/' . ltrim($path, '/') . ($ver ? '?v=' . $ver : '');
    }
}

if (!function_exists('base_path_for_assets')) {
    function base_path_for_assets(): string
    {
        $dir = str_replace('\\', '/', dirname((string) ($_SERVER['SCRIPT_NAME'] ?? '/index.php')));
        return $dir === '/' || $dir === '.' ? '' : $dir;
    }
}

if (!function_exists('app_url')) {
    function app_url(string $path = '/'): string
    {
        return absolute_url($path);
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token(): string
    {
        return App\Security\Csrf::token();
    }
}

if (!function_exists('csrf_field')) {
    function csrf_field(): string
    {
        return '<input type="hidden" name="' . CSRF_FIELD . '" value="' . e(csrf_token()) . '">';
    }
};

if (!function_exists('old')) {
    /** Previously submitted form value (flashed back after validation failure). */
    function old(string $key, mixed $default = ''): string
    {
        return (string) ($_SESSION['_old'][$key] ?? $default);
    }
}

if (!function_exists('errors')) {
    /** @return array<string,string> */
    function errors(): array
    {
        return (array) ($_SESSION['_errors'] ?? []);
    }
}

if (!function_exists('error_for')) {
    function error_for(string $key): string
    {
        return (string) (errors()[$key] ?? '');
    }
}

if (!function_exists('auth_user')) {
    function auth_user(): ?array
    {
        return App\Services\AuthService::user();
    }
}

if (!function_exists('flash')) {
    function flash(string $key, mixed $value = null): mixed
    {
        if ($value !== null) {
            $_SESSION['_flash'][$key] = $value;
            return null;
        }
        $out = $_SESSION['_flash'][$key] ?? null;
        unset($_SESSION['_flash'][$key]);
        return $out;
    }
}

if (!function_exists('flash_toast')) {
    function flash_toast(string $type, string $message): void
    {
        $_SESSION['_flash']['toasts'][] = ['type' => $type, 'message' => $message];
    }
}

if (!function_exists('pull_toasts')) {
    /** @return array<int,array{type:string,message:string}> */
    function pull_toasts(): array
    {
        $toasts = (array) ($_SESSION['_flash']['toasts'] ?? []);
        unset($_SESSION['_flash']['toasts']);
        return $toasts;
    }
}

if (!function_exists('money')) {
    /** Format an amount in the application currency (naira). */
    function money(float|int|string|null $amount, bool $withSymbol = true): string
    {
        $value  = number_format((float) ($amount ?? 0), 2);
        $symbol = APP_CURRENCY_SYMBOL;
        // Drop trailing .00 for whole amounts — cleaner in tables.
        if (str_ends_with($value, '.00')) {
            $value = substr($value, 0, -3);
        }
        return $withSymbol ? $symbol . $value : $value;
    }
}

if (!function_exists('date_fmt')) {
    function date_fmt(?string $date, string $format = 'd M Y'): string
    {
        if (!$date || $date === '0000-00-00 00:00:00' || $date === '0000-00-00') {
            return '—';
        }
        $ts = strtotime($date);
        return $ts === false ? '—' : date($format, $ts);
    }
}

if (!function_exists('datetime_fmt')) {
    function datetime_fmt(?string $date): string
    {
        return date_fmt($date, 'd M Y, H:i');
    }
}

if (!function_exists('time_ago')) {
    function time_ago(?string $date): string
    {
        if (!$date) {
            return '—';
        }
        $ts = strtotime($date);
        if ($ts === false) {
            return '—';
        }
        $diff = time() - $ts;
        if ($diff < 60) {
            return 'Just now';
        }
        if ($diff < 3600) {
            $m = (int) floor($diff / 60);
            return $m . ' min ago';
        }
        if ($diff < 86400) {
            $h = (int) floor($diff / 3600);
            return $h . ' hour' . ($h === 1 ? '' : 's') . ' ago';
        }
        if ($diff < 172800) {
            return 'Yesterday';
        }
        if ($diff < 604800) {
            $d = (int) floor($diff / 86400);
            return $d . ' days ago';
        }
        return date_fmt($date);
    }
}

if (!function_exists('cs')) {
    /** Read a value from an array with a default. */
    function cs(array $arr, string $key, mixed $default = null): mixed
    {
        return $arr[$key] ?? $default;
    }
}

if (!function_exists('initials')) {
    function initials(?string $name): string
    {
        $name = trim((string) $name);
        if ($name === '') {
            return 'MC';
        }
        $parts = preg_split('/\s+/', $name) ?: [];
        $first = mb_substr($parts[0] ?? '', 0, 1);
        $last  = count($parts) > 1 ? mb_substr((string) end($parts), 0, 1) : '';
        return mb_strtoupper($first . $last);
    }
}

if (!function_exists('nl2p')) {
    /** Escape then convert newlines to paragraphs. */
    function nl2p(?string $text): string
    {
        $safe = e($text);
        $paras = preg_split('/\n{2,}/', trim($safe)) ?: [];
        return implode('', array_map(static fn ($p) => '<p>' . nl2br($p) . '</p>', $paras));
    }
}

if (!function_exists('settings')) {
    /** Read an application setting (cached per request). */
    function settings(string $key, mixed $default = null): mixed
    {
        return App\Services\Settings::get($key, $default);
    }
}

if (!function_exists('greeting')) {
    /** Time-of-day greeting in the configured application timezone. */
    function greeting(): string
    {
        $hour = (int) date('G');
        if ($hour < 12) {
            return 'Good morning';
        }
        if ($hour < 17) {
            return 'Good afternoon';
        }
        return 'Good evening';
    }
}

if (!function_exists('truncate')) {
    function truncate(?string $text, int $length = 120): string
    {
        $text = trim((string) $text);
        if (mb_strlen($text) <= $length) {
            return $text;
        }
        return rtrim(mb_substr($text, 0, $length - 1)) . '…';
    }
}

if (!function_exists('human_bytes')) {
    function human_bytes(int|float|null $bytes): string
    {
        $bytes = (float) ($bytes ?? 0);
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $i = 0;
        while ($bytes >= 1024 && $i < count($units) - 1) {
            $bytes /= 1024;
            $i++;
        }
        return number_format($bytes, $bytes >= 100 || $i === 0 ? 0 : 1) . ' ' . $units[$i];
    }
}

if (!function_exists('percent')) {
    function percent(float|int $used, float|int $total): int
    {
        $total = (float) $total;
        if ($total <= 0) {
            return 0;
        }
        return max(0, min(100, (int) round(((float) $used / $total) * 100)));
    }
}

if (!function_exists('status_label')) {
    function status_label(string $status): string
    {
        return App\Support\Status::label($status);
    }
}

if (!function_exists('status_badge')) {
    /** Render a consistent, colour-and-icon status badge (never colour alone). */
    function status_badge(string $status, ?string $label = null): string
    {
        $slug  = App\Support\Status::tone($status);
        $icon  = App\Support\Status::icon($status);
        $label = $label ?? App\Support\Status::label($status);
        return '<span class="badge badge--' . e($slug) . '"><span class="badge__dot" aria-hidden="true">' . $icon . '</span>' . e($label) . '</span>';
    }
}

if (!function_exists('can')) {
    function can(string $ability): bool
    {
        return App\Security\Gate::allows($ability);
    }
}

if (!function_exists('str_random')) {
    function str_random(int $bytes = 32): string
    {
        return bin2hex(random_bytes($bytes));
    }
}

if (!function_exists('client_ip')) {
    function client_ip(): string
    {
        return (string) ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0');
    }
}
