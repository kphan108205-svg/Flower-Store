<?php
namespace App\Controllers;

use App\Core\BaseController;
use App\Core\View;

final class AdDashboardController extends BaseController {
    public function __construct() {
        $this->requireAdmin();
    }

    public function index(): void {
        View::renderLayout(
            'pages.admin.dashboard',
            [],
            'layouts.admin.main',
            [
                'title'           => 'Admin - Dashboard',
                'topbar-title'    => 'Dashboard',
                'topbar-subtitle' => 'Tổng quan hệ thống',
            ],
        );
    }
}