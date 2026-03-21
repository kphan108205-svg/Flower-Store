<?php
namespace App\Controllers;

use App\Core\BaseController;
use App\Core\View;
use App\Services\OrderService;

final class AdOrderController extends BaseController {
    private OrderService $orderService;

    public function __construct() {
        $this->orderService = new OrderService();
        $this->requireAdmin();
    }

    public function showOrders(): void {
        $filters = $this->getOrderFilters();

        $currentPage = $this->getCurrentPage();
        $itemsPerPage = 10;

        $result = $this->orderService->getPaginatedAdminOrders($filters, $currentPage, $itemsPerPage);
        $paginator = $this->makePaginator($result['totalItems'], $result['itemsPerPage'], $result['currentPage'], '/admin/orders');

        View::renderLayout(
            'pages.admin.order',
            [
                'orders'    => $result['orders'],
                'filters'   => $filters,
                'paginator' => $paginator,
            ],
            'layouts.admin.main',
            [
                'title'           => 'Quản lý đơn hàng',
                'topbar-title'    => 'Đơn hàng',
                'topbar-subtitle' => 'Theo dõi trạng thái đơn hàng',
            ],
        );
    }

    public function showDetail(): void {
        $orderId = (int)($_GET['id'] ?? 0);

        if ($orderId <= 0)
            $this->flashAndRedirect(['type' => 'warning', 'message' => 'Đơn hàng không tồn tại!', ], '/admin/orders');

        $order = $this->orderService->getAdminOrderDetail($orderId);

        if (!$order)
            $this->flashAndRedirect(['type' => 'warning', 'message' => 'Đơn hàng không tồn tại.', ], '/admin/orders');

        View::renderLayout(
            'pages.admin.order-detail',
            [
                'order' => $order,
            ],
            'layouts.admin.main',
            [
                'title'           => 'Quản lý đơn hàng',
                'topbar-title'    => 'Chi tiết đơn hàng',
                'topbar-subtitle' => 'Thông tin chi tiết của đơn hàng',
            ]
        );
    }

    public function updateStatus(): void {
        if (!$this->verifyCsrf('admin_orders', $_POST['_csrf'] ?? ''))
            $this->redirect('/admin/orders');

        $result = $this->orderService->updateStatus([
            'order_id' => (int)($_POST['order_id'] ?? 0),
            'status' => trim((string)($_POST['status'] ?? '')),
        ]);

        $this->flashAndRedirect($result['notification'], '/admin/orders');
    }

    private function getOrderFilters(): array {
        return [
            'keyword'        => trim($_GET['keyword'] ?? ''),
            'payment_status' => trim($_GET['payment_status'] ?? ''),
            'status'         => trim($_GET['status'] ?? ''),
        ];
    }
}