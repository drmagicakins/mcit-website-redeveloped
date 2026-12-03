<?php
/**
 * Router for PHP's built-in development server ONLY.
 * ----------------------------------------------------------------------
 * Apache deployments ignore this file entirely (routing is handled by
 * .htaccess + ErrorDocument). It exists so `php -S` behaves like the real
 * site: real files are served, unknown paths return the 404 page with a
 * genuine 404 status instead of falling back to the homepage.
 *
 * Start the local server with the router:
 *   php -S 127.0.0.1:8765 router.php
 */

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$path = urldecode($path);
$root = __DIR__;

// Never serve these folders over the built-in server.
if (preg_match('#^/(includes|storage|tools|backups|tmp|\.git)(/|$)#', $path)) {
    http_response_code(404);
    require $root . '/404.php';
    return true;
}

// A real file (asset, php page, sitemap, robots…) — let the server handle it.
$file = realpath($root . $path);
if ($file && is_file($file) && strpos(str_replace('\\', '/', $file), str_replace('\\', '/', $root)) === 0) {
    if (substr($file, -4) === '.php') {
        require $file;
        return true;
    }
    return false; // static file: built-in server serves it
}

// A directory that has an index.php (e.g. "/") — serve it.
if ($file && is_dir($file)) {
    $index = rtrim($file, '/\\') . '/index.php';
    if (is_file($index)) {
        require $index;
        return true;
    }
}

// Everything else is a genuine 404.
http_response_code(404);
require $root . '/404.php';
return true;
