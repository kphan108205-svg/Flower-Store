<?php
namespace App\Controllers;

use App\Core\BaseController;
use App\Core\View;
use App\Services\UserService;

final class AdUserController extends BaseController {
    private UserService $userService;

    public function __construct() {
        $this->userService = new UserService();
        $this->requireAdmin();
    }

    public function showUsers(): void {
        View::renderLayout(
            'pages.admin.user',
            [
                'users' => $this->userService->getAllUsers(),
            ],
            'layouts.admin.main',
            [
                'title'           => 'Quản lý tài khoản',
                'topbar-title'    => 'Tài khoản',
                'topbar-subtitle' => 'Quản lý tài khoản người dùng và phân quyền',
            ],
        );
    }

    public function lock(): void {
        if (!$this->verifyCsrf('admin_users', $_POST['_csrf'] ?? ''))
            $this->redirect('/admin/users');

        $result = $this->userService->lock($_POST);
        $this->flashAndRedirect($result['notification'], '/admin/users');
    }
    
    public function unlock(): void {
        if (!$this->verifyCsrf('admin_users', $_POST['_csrf'] ?? ''))
            $this->redirect('/admin/users');

        $result = $this->userService->unlock($_POST);
        $this->flashAndRedirect($result['notification'], '/admin/users');
    }
}