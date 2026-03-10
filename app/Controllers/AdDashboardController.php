<?php
namespace App\Controllers;

use App\Core\View;
use App\Core\Guard;

final class AdDashboardController {
    public function __construct() {
        if (!Guard::adminOnly()['check']) {
            header('Location: /');
            exit;
        }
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