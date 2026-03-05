<?php
namespace App\Core;

use Monolog\Logger;
use Monolog\Handler\StreamHandler;
use Monolog\Formatter\LineFormatter;
use Monolog\Level;

final class AppLogger {
    private static ?Logger $logger = null;

    public static function instance(): Logger {
        if (self::$logger !== null) {
            return self::$logger;
        }

        $logPath = __DIR__ . '/../../storage/logs/app.log';
        $logger = new Logger('Flower-Store');

        $handler = new StreamHandler($logPath, Level::Debug);

        $output = "[%datetime%] %channel%.%level_name%: %message%\n%context%\n%extra%\n" . str_repeat('-', 50) . "\n";

        $formatter = new LineFormatter($output, 'Y-m-d H:i:s', true, true);
        $formatter->includeStacktraces(true);

        $handler->setFormatter($formatter);
        $logger->pushHandler($handler);

        self::$logger = $logger;

        return $logger;
    }
}