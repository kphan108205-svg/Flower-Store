<?php
declare(strict_types=1);

ob_start();

$app = require __DIR__ . '/../bootstrap/app.php';
$app->run();    

ob_end_flush();