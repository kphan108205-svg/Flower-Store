<?php
namespace App\Controllers;

use App\Core\View;
use App\Services\AuthService;

final class AuthController {

    public function showRegister(): void {
        View::renderLayout(
            'pages.user.register',
            [
                'old' => [],
                'errors' => [],
            ],
            'layouts.user.main',
            [
                'title' => 'Đăng ký tài khoản',
                'scripts' => ['assets/js/showPass.js'],
                'showChat' => false,
            ]
        );
    }

    public function register(): void {
        $service = new AuthService();
        $result = $service->register($_POST);

        if (!$result['check']) {
            View::renderLayout(
                'pages.user.register',
                [
                    'old' => $result['old'],
                    'errors' => $result['errors'],
                ],
                'layouts.user.main',
                [
                    'title' => 'Đăng ký tài khoản',
                    'scripts' => ['assets/js/showPass.js'],
                    'showChat' => false,
                ],
            );
            return;
        }

        // Login
    }
}