<?php
declare(strict_types=1);

namespace App\Core;

/**
 * HttpException carries an HTTP status code (403, 404, 429, ...) so a
 * controller or middleware can abort with a friendly error page via throw.
 */
class HttpException extends \RuntimeException
{
    public function __construct(int $status, string $message = '')
    {
        parent::__construct($message, $status);
    }
}
