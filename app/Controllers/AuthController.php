<?php
namespace App\Controllers;

use App\Core\View;
use App\Core\Csrf;
use App\Services\AuthService;

final class AuthController {
    private AuthService $authService;
    private Csrf $csrf;

    public function __construct() {
        $this->authService = new AuthService();
        $this->csrf = new Csrf();
    }
    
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
        if (!($this->csrf->verify('register', $_POST['_csrf'] ?? ''))) {
            $_SESSION['flash_notification'] = [
                'type' => 'danger',
                'message' => 'Phiên làm việc không hợp lệ, vui lòng thử lại!',
            ];
            header('Location: /register');
            exit;
        }

        $result = $this->authService->register($_POST);

        if (!$result['check']) {
            $this->showRegister($result['old'], $result['notification']);
            return;
        }

        $_SESSION['flash_notification'] = $result['notification'];
        header('Location: /login');
        exit;
    }

    public function googleRegisterRedirect(): void {
        $url = $this->authService->googleRegisterAuthUrl();

        header('Location: ' . $url);
        exit;
    }

    public function googleRegisterCallback(): void {
        $info = $this->authService->handleGoogleRegisterCallback($_GET);

        if(!$info['check']) {
            $_SESSION['flash_notification'] = $info['notification'];
            header('Location: /register');
            exit;
        }

        $result = $this->authService->registerFromGoogle($info);

        $_SESSION['flash_notification'] = $result['notification'];

        if (!$result['check']) {
            header('Location: /register');
            exit;
        }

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
        if (!($this->csrf->verify('login', $_POST['_csrf'] ?? ''))) {
            $_SESSION['flash_notification'] = [
                'type' => 'danger',
                'message' => 'Phiên làm việc không hợp lệ, vui lòng thử lại!',
            ];
            header('Location: /login');
            exit;
        }

        $result = $this->authService->login($_POST);

        if (!$result['check']) {
            $this->showLogin($result['old'], $result['notification']);
            return;
        }

        $_SESSION['flash_notification'] = $result['notification'];
        header('Location: /');
        exit;
    }

    public function googleLoginRedirect(): void {
        $url = $this->authService->googleLoginAuthUrl();

        header('Location: ' . $url);
        exit;
    }

    public function googleLoginCallback(): void {
        $info = $this->authService->handleGoogleLoginCallback($_GET);

        if (!$info['check']) {
            $_SESSION['flash_notification'] = $info['notification'];
            header('Location: /login');
            exit;
        }

        $result = $this->authService->loginFromGoogle($info);

        $_SESSION['flash_notification'] = $result['notification'];

        if (!$result['check']) {
            header('Location: /login');
            exit;
        }

        header('Location: /');
        exit;
    }

    public function logout(): void {
        if (!($this->csrf->verify('logout', $_POST['_csrf'] ?? ''))) {
            $_SESSION['flash_notification'] = [
                'type' => 'danger',
                'message' => 'Phiên làm việc không hợp lệ, vui lòng thử lại!',
            ];
            header('Location: /');
            exit;
        }
        
        $result = $this->authService->logout();

        $_SESSION['flash_notification'] = $result['notification'];
        header('Location: /');
        exit;
    }
}