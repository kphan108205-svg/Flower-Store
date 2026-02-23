<?php
declare(strict_types=1);

session_start();

// ini_set('display_errors', '1');
// error_reporting(E_ALL);

$app = require __DIR__ . '/../bootstrap/app.php';

\App\Core\LoggerService::instance()->info('Test logger: app is running');

$app->run();    