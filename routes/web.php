<?php
use App\Controllers\HomeController;
use App\Controllers\AuthController;

$router->get('/', [HomeController::class, 'index']);
$router->get('/register', [AuthController::class, 'showRegister']);
$router->post('/register', [AuthController::class, 'register']);