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
                'notification' => [],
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
        \App\Core\Csrf::verify('register', $_POST['_csrf']);

        $service = new AuthService();
        $result = $service->register($_POST);

        if (!$result['check']) {
            View::renderLayout(
                'pages.user.register',
                [
                    'old' => $result['old'],
                    'notification' => $result['notification'],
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

        $_SESSION['flash_notification'] = $result['notification'];
        header('Location: /login');
        exit;
    }

    public function googleRegisterRedirect(): void {
        $service = new AuthService();

        $url = $service->googleRegisterAuthUrl();

        header('Location: ' . $url);
        exit;
    }

    public function googleRegisterCallback(): void {
        $service = new AuthService();

        $info = $service->handleGoogleRegisterCallback($_GET);

        if(!$info['check']) {
            $_SESSION['flash_notification'] = $info['notification'];
            header('Location: /register');
            exit;
        }

        $result = $service->registerFromGoogle($info);

        if (!$result['check']) {
            $_SESSION['flash_notification'] = $result['notification'];
            header('Location: /register');
            exit;
        }

        $_SESSION['flash_notification'] = $result['notification'];
        header('Location: /login');
        exit;
    }
}