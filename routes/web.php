<?php
use App\Controllers\HomeController;
use App\Controllers\AuthController;
use App\Controllers\ProfileController;

use App\Controllers\DashboardController;

$router->get('/', [HomeController::class, 'index']);
$router->get('/register', [AuthController::class, 'showRegister']);
$router->post('/register', [AuthController::class, 'register']);
$router->get('/login', [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'login']);
$router->post('/logout', [AuthController::class, 'logout']);
$router->get('/register/google', [AuthController::class, 'googleRegisterRedirect']);
$router->get('/register/google/callback', [AuthController::class, 'googleRegisterCallback']);
$router->get('/login/google', [AuthController::class, 'googleLoginRedirect']);
$router->get('/login/google/callback', [AuthController::class, 'googleLoginCallback']);
$router->get('/profile', [ProfileController::class, 'showProfile']);
$router->post('/profile', [ProfileController::class, 'updateProfile']);
$router->post('/profile/update-avatar', [ProfileController::class, 'updateAvatar']);
$router->post('/profile/change-password', [ProfileController::class, 'updatePassword']);

$router->get('/admin/dashboard', [DashboardController::class, 'index']);