<?php
declare(strict_types=1);

namespace App\Exceptions;

use Exception;

class HttpException extends Exception {
    protected int $statusCode;

    public function __construct(int $statusCode, string $message = '') {
        parent::__construct($message, $statusCode);
        $this->statusCode = $statusCode;
    }

    public function getStatusCode(): int {
        return $this->statusCode;
    }
}