<?php
declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use App\Core\Router;
use App\Core\Request;
use App\Core\Application;
use App\Exceptions\Handler;

Handler::register();

$router = new Router();
$request = new Request();

require __DIR__ . '/../routes/web.php';

$app = new Application($router, $request);
return $app;