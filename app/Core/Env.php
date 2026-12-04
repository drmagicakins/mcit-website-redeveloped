<?php
/**
 * MCIT Client Area — environment loader.
 * ---------------------------------------------------------------------
 * Loads key=value pairs from /config/.env into getenv()/$_ENV so that
 * credentials are never duplicated in PHP source. Existing process
 * environment variables (set by the web server or hosting panel) always
 * win over the file, so production can set values without a .env file.
 *
 * The .env file is git-ignored. config/.env.example documents every key.
 */

declare(strict_types=1);

function mcit_load_env(string $file): void
{
    if (!is_file($file) || !is_readable($file)) {
        return;
    }

    $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || $line[0] === '#' || strpos($line, '=') === false) {
            continue;
        }

        [$key, $value] = explode('=', $line, 2);
        $key   = trim($key);
        $value = trim($value);

        if ($key === '') {
            continue;
        }

        // Strip optional surrounding quotes.
        $len = strlen($value);
        if ($len >= 2) {
            $first = $value[0];
            $last  = $value[$len - 1];
            if (($first === '"' && $last === '"') || ($first === "'" && $last === "'")) {
                $value = substr($value, 1, -1);
            }
        }

        // Process environment takes precedence.
        if (getenv($key) !== false) {
            continue;
        }

        putenv($key . '=' . $value);
        $_ENV[$key]    = $value;
        $_SERVER[$key] = $value;
    }
}
