<?php
namespace App\Controllers;

use App\Core\View;
use App\Core\Guard;

final class AdDashboardController {
    public function index(): void {
        if (!Guard::adminOnly()['check']) {
            header('Location: /');
            exit;
        }

        View::renderLayout(
            'pages.admin.dashboard',
            [],
            'layouts.admin.main',
            [
                'title' => 'Admin - Dashboard',
                'topbar-title' => 'Dashboard',
                'topbar-subtitle' => 'Tổng quan hệ thống',
            ],
        );
    }
}