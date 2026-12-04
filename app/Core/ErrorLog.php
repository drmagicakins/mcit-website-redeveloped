<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Writes internal error detail to /storage/logs and never to the browser.
 */
final class ErrorLog
{
    public static function report(\Throwable $e, string $reference): void
    {
        $line = sprintf(
            "[%s] %s %s | %s: %s in %s:%d\n%s\n",
            date('c'),
            $reference,
            $e instanceof HttpException ? 'HTTP' . $e->getCode() : get_class($e),
            get_class($e),
            $e->getMessage(),
            $e->getFile(),
            $e->getLine(),
            $e->getTraceAsString()
        );
        self::write('error.log', $line);
    }

    public static function write(string $file, string $line): void
    {
        if (!is_dir(LOG_PATH)) {
            @mkdir(LOG_PATH, 0770, true);
        }
        @file_put_contents(LOG_PATH . '/' . $file, $line, FILE_APPEND | LOCK_EX);
    }
}
