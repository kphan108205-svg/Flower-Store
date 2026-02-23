<?php
declare(strict_types=1);

namespace App\Exceptions;

use App\Core\LoggerService;
use App\Core\View;

final class Handler {
    public static function register(): void {
        set_exception_handler([self::class, 'handleException']);
        set_error_handler([self::class, 'handleError']);
    }

    public static function handleException(\Throwable $e): void {
        $status = ($e instanceof HttpException) ? $e->getStatusCode() : 500;
        http_response_code($status);

        if ($status >= 500) {
            LoggerService::instance()->error($e->getMessage(), [
                'type' => get_class($e),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
                'status' => $status,
        ]);
        }
        
        if ($status === 404) {
            View::render('errors.404');
            exit;
        }

        View::render('errors.500');
        exit;
    }

    public static function handleError(int $severity, string $message, string $file, int $line): bool {
        throw new \ErrorException($message, 0, $severity, $file, $line);
    }  
}