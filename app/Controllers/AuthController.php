<?php
namespace App\Controllers;

use App\Core\BaseController;
use App\Core\View;
use App\Core\Auth;
use App\Services\AuthService;

final class AuthController extends BaseController {
    private AuthService $authService;

    public function __construct() {
        $this->authService = new AuthService();
    }
    
    public function showRegister(array $old = [], array $notification = []): void {
        $this->requireGuest();

        View::renderLayout(
            'pages.user.register',
            [
                'old'          => $old,
                'notification' => $notification,
            ],
            'layouts.user.main',
            [
                'title'    => 'Đăng ký tài khoản',
                'scripts'  => ['/assets/js/auth-password.js'],
                'showChat' => false,
            ]
        );
    }

    public function register(): void {
        if (!$this->verifyCsrf('register', $_POST['_csrf'] ?? '')) {
            $this->showRegister($_POST);
            return;
        }

        $result = $this->authService->register($_POST);

        if (!$result['check']) {
            $this->showRegister($result['old'], $result['notification']);
            return;
        }

        $this->flashAndRedirect($result['notification'], '/login');
    }

    public function googleRegisterRedirect(): void {
        $url = $this->authService->googleRegisterAuthUrl();
        $this->redirect($url);
    }

    public function googleRegisterCallback(): void {
        $info = $this->authService->handleGoogleRegisterCallback($_GET);

        if(!$info['check'])
            $this->flashAndRedirect($info['notification'], '/register');
        
        $result = $this->authService->registerFromGoogle($info);

        if (!$result['check'])
            $this->flashAndRedirect($result['notification'], '/register');

        $this->flashAndRedirect($result['notification'], '/login');
    }

    public function showLogin(array $old = [], array $notification = []): void {
        $this->requireGuest();

        View::renderLayout(
            'pages.user.login',
            [
                'old'          => $old,
                'notification' => $notification,
            ],
            'layouts.user.main',
            [
                'title'    => 'Đăng nhập tài khoản',
                'scripts'  => ['/assets/js/auth-password.js'],
                'showChat' => false,
            ]
        );
    }

    public function login(): void {
        if (!$this->verifyCsrf('login', $_POST['_csrf'] ?? '')) {
            $this->showRegister($_POST);
            return;
        }

        $result = $this->authService->login($_POST);

        if (!$result['check']) {
            $this->showLogin($result['old'], $result['notification']);
            return;
        }

        $redirect = Auth::isAdmin() ? '/admin/dashboard' : '/';
        $this->flashAndRedirect($result['notification'], $redirect);
    }

    public function googleLoginRedirect(): void {
        $url = $this->authService->googleLoginAuthUrl();
        $this->redirect($url);
    }

    public function googleLoginCallback(): void {
        $info = $this->authService->handleGoogleLoginCallback($_GET);

        if (!$info['check'])
            $this->flashAndRedirect($info['notification'], '/login');

        $result = $this->authService->loginFromGoogle($info);

        if (!$result['check'])
            $this->flashAndRedirect($result['notification'], '/login');

        $redirect = Auth::isAdmin() ? '/admin/dashboard' : '/';
        $this->flashAndRedirect($result['notification'], $redirect);
    }

    public function logout(): void {
        if (!$this->verifyCsrf('logout', $_POST['_csrf'] ?? ''))
            $this->redirect('/');
        
        $result = $this->authService->logout();

        $this->flashAndRedirect($result['notification'], '/');
    }
}