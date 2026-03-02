<?php
namespace App\Controllers;

use App\Core\View;
use App\Services\AuthService;

final class AuthController {
    public function showRegister(array $old = [], array $notification = [], array $new = []): void {
        View::renderLayout(
            'pages.user.register',
            [
                'old' => $old,
                'notification' => $notification,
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
        \App\Core\Csrf::verify('register', $_POST['_csrf'] ?? '');

        $service = new AuthService();
        $result = $service->register($_POST);

        if (!$result['check']) {
            $this->showRegister($result['old'], $result['notification']);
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

    public function showLogin(array $old = [], array $notification = []): void {
        View::renderLayout(
            'pages.user.login',
            [
                'old' => $old,
                'notification' => $notification,
            ],
            'layouts.user.main',
            [
                'title' => 'Đăng nhập tài khoản',
                'scripts' => ['assets/js/showPass.js'],
                'showChat' => false,
            ]
        );
    }

    public function login(): void {
        \App\Core\Csrf::verify('login', $_POST['_csrf'] ?? '');

        $service = new AuthService();
        $result = $service->login($_POST);

        if (!$result['check']) {
            $this->showLogin($result['old'], $result['notification']);
            return;
        }

        $_SESSION['flash_notification'] = $result['notification'];
        header('Location: /');
        exit;
    }

    public function googleLoginRedirect(): void {
        $service = new AuthService();

        $url = $service->googleLoginAuthUrl();

        header('Location: ' . $url);
        exit;
    }

    public function googleLoginCallback(): void {
        $service = new AuthService();

        $info = $service->handleGoogleLoginCallback($_GET);

        if (!$info['check']) {
            $_SESSION['flash_notification'] = $info['notification'];
            header('Location: /login');
            exit;
        }

        $result = $service->loginFromGoogle($info);

        $_SESSION['flash_notification'] = $result['notification'];

        if (!$result['check']) {
            header('Location: /login');
            exit;
        }

        header('Location: /');
        exit;
    }

    public function logout(): void {
        \App\Core\Csrf::verify('logout', $_POST['_csrf'] ?? '');
        
        $service = new AuthService();
        $result = $service->logout();

        $_SESSION['flash_notification'] = $result['notification'];
        header('Location: /');
        exit;
    }
}