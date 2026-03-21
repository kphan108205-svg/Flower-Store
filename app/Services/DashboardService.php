<?php
namespace App\Services;

use App\Core\BaseService;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;

final class DashboardService extends BaseService {
    private Order $orderModel;
    private Product $productModel;
    private User $userModel;

    public function __construct() {
        parent::__construct();

        $this->orderModel = new Order($this->pdo);
        $this->productModel = new Product($this->pdo);
        $this->userModel = new User($this->pdo);
    }

    public function getDashboardData(): array {
        return [
            'stats' => [
                'totalProducts'     => $this->productModel->countAllProducts(),
                'totalOrders'       => $this->orderModel->countAllOrders(),
                'totalUsers'         => $this->userModel->countAllUsers(),
                'totalRevenue'      => $this->orderModel->sumCompletedRevenue(),
            ],
            'monthlyRevenue'        => $this->orderModel->getMonthlyRevenue(6),
            'orderStatusStats'      => $this->orderModel->getOrderStatusStats(),
            'topSellingProducts'    => $this->productModel->getTopSellingProducts(5),
        ];
    }
}