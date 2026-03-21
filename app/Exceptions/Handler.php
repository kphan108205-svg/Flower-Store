<?php
namespace App\Exceptions;

use App\Core\AppLogger;
use App\Core\View;

final class Handler {
    public static function register(): void {
        set_exception_handler([self::class, 'handleException']);
        set_error_handler([self::class, 'handleError']);
    }

    public static function handleException(\Throwable $ex): void {
        $status = ($ex instanceof HttpException) ? $ex->getStatusCode() : 500;

        if ($status >= 500) {
            self::logError($ex, $status);
        }
        
        try {
            http_response_code($status);

            if ($status === 404) {
                // echo View::render('errors.404');
                header('Location: /');
                exit;
            }

            echo View::render('errors.500');
            exit;
            
        } catch (\Throwable $renderEx) {
            self::logError($renderEx, 500);
            self::fallback500();
        }
    }

    public static function handleError(int $severity, string $message, string $file, int $line): bool {
        throw new \ErrorException($message, 0, $severity, $file, $line);
    }  

    private static function logError(\Throwable $ex, int $status): void {
        AppLogger::instance()->error($ex->getMessage(), [
            'type'   => get_class($ex),
            'file'   => $ex->getFile(),
            'line'   => $ex->getLine(),
            'trace'  => $ex->getTraceAsString(),
            'status' => $status,
        ]);
    }

    public static function fallback500(): void {
        http_response_code(500);
        require __DIR__ . '/../Views/errors/500.php';
    }
}