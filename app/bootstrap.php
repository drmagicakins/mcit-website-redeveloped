<?php
/**
 * MCIT Client Area — application bootstrap.
 * ---------------------------------------------------------------------
 * The single entry point used by public/index.php, CLI scripts and
 * tests. Establishes paths, environment, autoloading and error handling.
 * It deliberately performs NO side effects on the HTTP response (headers,
 * sessions) — that belongs to the Kernel, so CLI tools can reuse it.
 */

declare(strict_types=1);

// Paths first (config constants depend on them).
if (!defined('APP_ROOT')) {
    define('APP_ROOT', dirname(__DIR__));
}
foreach ([
    'APP_PATH'      => '/app',
    'RESOURCE_PATH' => '/resources',
    'STORAGE_PATH'  => '/storage',
    'PUBLIC_PATH'   => '/public',
] as $const => $suffix) {
    if (!defined($const)) {
        define($const, APP_ROOT . $suffix);
    }
}

require APP_PATH . '/Core/Env.php';
mcit_load_env(APP_ROOT . '/config/.env');
require APP_ROOT . '/config/app.php';
require APP_PATH . '/Core/Autoloader.php';

// Ensure runtime directories exist (safe to call repeatedly).
foreach ([STORAGE_PATH, LOG_PATH, UPLOAD_PATH, STORAGE_PATH . '/private', STORAGE_PATH . '/cache'] as $dir) {
    if (!is_dir($dir)) {
        @mkdir($dir, 0770, true);
    }
}

// Shared helper functions (e(), url(), csrf_field(), settings(), money()...)
require APP_PATH . '/Helpers/functions.php';

// Inline SVG icon set (defines icon()); needed by page views as well as layouts.
require RESOURCE_PATH . '/views/partials/icons.php';

return new App\Core\Application();
// End of bootstrap.
