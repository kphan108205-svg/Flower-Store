<?php
namespace App\Controllers;

use App\Core\BaseController;
use App\Core\View;
use App\Services\DashboardService;

final class AdDashboardController extends BaseController {
    private DashboardService $dashboardService;
    public function __construct() {
        $this->dashboardService = new DashboardService();
        $this->requireAdmin();
    }

    public function index(): void {
        $dashboardData = $this->dashboardService->getDashboardData();
        dump($dashboardData);
        View::renderLayout(
            'pages.admin.dashboard',
            [
                'stats'              => $dashboardData['stats'],
                'monthlyRevenue'     => $dashboardData['monthlyRevenue'],
                'orderStatusStats'   => $dashboardData['orderStatusStats'],
                'topSellingProducts' => $dashboardData['topSellingProducts'],
            ],
            'layouts.admin.main',
            [
                'title'           => 'Admin - Dashboard',
                'topbar-title'    => 'Dashboard',
                'topbar-subtitle' => 'Tổng quan hệ thống',
            ],
        );
    }
}