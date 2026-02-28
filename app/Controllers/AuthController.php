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

    public function googleRegisterRedirect(): void {
        $service = new AuthService();
        $url = $service->googleRegisterAuthUrl();

        header('Location: ' . $url, true, 302);
        exit;
    }

    public function googleRegisterCallback(): void {
        $service = new \App\Services\AuthService();
        $result = $service->handleGoogleRegisterCallback($_GET);

        $_SESSION['flash_errors'] = $result['errors'] ?? null;

        if (empty($result['check'])) {
            header('Location: /register', true, 302);
            exit;
        }

        header('Location: /login', true, 302);
        exit;
    }
}