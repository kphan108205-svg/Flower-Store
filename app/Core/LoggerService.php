<?php
declare(strict_types=1);

namespace App\Core;

use Monolog\Logger;
use Monolog\Handler\StreamHandler;
use Monolog\Level;

final class LoggerService {
    private static ?Logger $logger = null;

    public static function instance(): Logger
    {
        if (self::$logger !== null) {
            return self::$logger;
        }

        $logPath = dirname(__DIR__, 2) . '/storage/logs/app.log';

        $logger = new Logger('Flower-Store');
        $logger->pushHandler(new StreamHandler($logPath, Level::Debug));

        self::$logger = $logger;

        return $logger;
    }
}