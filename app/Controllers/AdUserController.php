<?php
namespace App\Controllers;

use App\Core\BaseController;
use App\Core\View;
use App\Services\UserService;
use JasonGrimes\Paginator;

final class AdUserController extends BaseController {
    private UserService $userService;

    public function __construct() {
        $this->userService = new UserService();
        $this->requireAdmin();
    }

    public function showUsers(): void {
        $filters = $this->getUserFilters();

        $currentPage = max(1, (int)($_GET['page'] ?? 1));
        $itemsPerPage = 10;

        $result = $this->userService->getPaginatedUsers($filters, $currentPage, $itemsPerPage);

        $urlPattern = '/admin/users?page=(:num)';

        if ($filters['keyword'] !== '') {
            $urlPattern .= '&keyword=' . urlencode($filters['keyword']);
        }

        if ($filters['role'] !== '') {
            $urlPattern .= '&role=' . urlencode($filters['role']);
        }

        if ($filters['status'] !== '') {
            $urlPattern .= '&status=' . urlencode($filters['status']);
        }

        $paginator = new Paginator(
            $result['totalItems'],
            $result['itemsPerPage'],
            $result['currentPage'],
            $urlPattern
        );

        View::renderLayout(
            'pages.admin.user',
            [
                'users'     => $result['users'],
                'filters'   => $filters,
                'paginator' => $paginator,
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

    private function getUserFilters(): array {
        return [
            'keyword' => trim($_GET['keyword'] ?? ''),
            'role'    => trim($_GET['role'] ?? ''),
            'status'  => trim($_GET['status'] ?? ''),
        ];
    }
}