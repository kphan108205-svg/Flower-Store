<?php
declare(strict_types=1);

namespace App\Exceptions;

use App\Core\LoggerService;

final class Handler {
    public static function register(): void {
        set_exception_handler([self::class, 'handleException']);
        set_error_handler([self::class, 'handleError']);
    }

    public static function handleException(\Throwable $e): void {
        LoggerService::instance()->error($e->getMessage(), [
            'type' => get_class($e),
            'file' => $e->getFile(),
            'line' => $e->getLine(),
            'trace' => $e->getTraceAsString(),
        ]);
        
        http_response_code(500);

        $debug = filter_var($_ENV['APP_DEBUG'] ?? false, FILTER_VALIDATE_BOOLEAN);

        if ($debug) {
            echo "<h1>500 - Exception</h1>";
            echo "<pre>" . htmlspecialchars((string)$e, ENT_QUOTES, 'UFT-8') . "</pre>";
        }

        echo "Internal Server Error";
    }

    public static function handleError(int $severity, string $message, string $file, int $line): bool {
        throw new \ErrorException($message, 0, $severity, $file, $line);
    }  
}