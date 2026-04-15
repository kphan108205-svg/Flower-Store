<?php
namespace App\Controllers;

use App\Core\BaseController;
use App\Core\View;
use App\Core\Auth;
use App\Services\OrderService;
use App\Services\PaymentService;
use App\Models\Order;

final class OrderController extends BaseController {
    private OrderService $orderService;
    
    public function __construct() {
        $this->orderService = new OrderService();
        $this->requireAuth();
    }

    public function showOrder(): void {
        $userId = Auth::id();
        $cartItemIds = $_SESSION['checkout_cart_item_ids'] ?? [];

        if (!is_array($cartItemIds) || empty($cartItemIds))
            $this->flashAndRedirect(['type' => 'warning', 'message' => 'Vui lòng chọn ít nhất một sản phẩm để đặt hàng!'], '/cart');

        $checkoutData = $this->orderService->getCheckoutDetail($userId, $cartItemIds);

        View::renderLayout(
            'pages.user.order',
            [
                'orderItems' => $checkoutData['items'],
                'summary'    => $checkoutData['summary'],
            ],
            'layouts.user.main',
            [
                'title' => 'Đặt hàng',
            ],
        );
    }

    public function placeOrder(): void {
        if (!$this->verifyCsrf('order', $_POST['_csrf'] ?? ''))
            $this->redirect('/order');
    
        $userId = Auth::id();
        $cartItemIds = $_SESSION['checkout_cart_item_ids'] ?? [];

        if (!is_array($cartItemIds) || empty($cartItemIds))
            $this->flashAndRedirect(['type' => 'warning', 'message' => 'Không có sản phẩm nào để đặt hàng!'], '/cart');

        $_POST['user_id'] = $userId;
        $result = $this->orderService->placeOrder($_POST, $cartItemIds);

        if (!$result['check'])
            $this->flashAndRedirect($result['notification'], '/order');

        unset($_SESSION['checkout_cart_item_ids']);

        $this->flashAndRedirect($result['notification'], '/order/my-orders');
    }

    public function prepareOrder(): void {
        if (!$this->verifyCsrf('cart', $_POST['_csrf'] ?? ''))
            $this->redirect('/cart');

        $cartItemIds = $_POST['cart_item_ids'] ?? [];

        if (!is_array($cartItemIds) || empty($cartItemIds))
            $this->flashAndRedirect(['type' => 'warning', 'message' => 'Vui lòng chọn ít nhất một sản phẩm để đặt hàng!'], '/cart');

        $_SESSION['checkout_cart_item_ids'] = array_values(array_unique(array_map('intval', $cartItemIds)));
        $this->redirect('/order');
    }

    public function showMyOrders(): void {
        $userId = Auth::id();

        $currentPage = $this->getCurrentPage();
        $itemsPerPage = 3;  

        $result = $this->orderService->getMyOrdersPaginated($userId, $currentPage, $itemsPerPage);
        $paginator = $this->makePaginator($result['totalItems'], $result['itemsPerPage'], $result['currentPage'], '/order/my-orders');

        View::renderLayout(
            'pages.user.orders',
            [
                'orders'    => $result['orders'],
                'paginator' => $paginator,
            ],
            'layouts.user.main',
            [
                'title' => 'Đơn hàng của tôi',
            ]
        );
    }

    public function confirmReceived(): void {
        if (!$this->verifyCsrf('orders', $_POST['_csrf'] ?? ''))
            $this->redirect('/order/my-orders');

        $result = $this->orderService->confirmReceived([
            'user_id'  => Auth::id(),
            'order_id' => (int)($_POST['order_id'] ?? 0),
        ]);

        $this->flashAndRedirect( $result['notification'], '/order/my-orders');
    }

    public function cancelOrder(): void {
        if (!$this->verifyCsrf('orders', $_POST['_csrf'] ?? ''))
            $this->redirect('/order/my-orders');

        $result = $this->orderService->cancelOrder([
            'user_id'  => Auth::id(),
            'order_id' => (int)($_POST['order_id'] ?? 0),
        ]);

        $this->flashAndRedirect($result['notification'], '/order/my-orders');
    }

    public function pay(): void {
        $orderId = (int)($_GET['id'] ?? 0);

        if ($orderId <= 0)
            $this->flashAndRedirect(['type' => 'warning', 'message' => 'Đơn hàng không tồn tại!'], '/order/my-orders');
        

        $orderModel = new Order(\App\Core\Database::pdo());
        $order = $orderModel->findByIdAndUserId($orderId, Auth::id());

        if (!$order)
            $this->flashAndRedirect(['type' => 'warning', 'message' => 'Đơn hàng không tồn tại!'], '/order/my-orders');

        if ((string)($order['payment_method'] ?? '') !== 'banking')
            $this->flashAndRedirect(['type' => 'warning', 'message' => 'Đơn hàng này không dùng phương thức chuyển khoản!'], '/order/my-orders');

        if ((string)($order['status'] ?? '') !== 'shipping')
            $this->flashAndRedirect(['type' => 'warning', 'message' => 'Chỉ có thể thanh toán khi đơn hàng đang giao!'], '/order/my-orders');

        if ((string)($order['payment_status'] ?? '') === 'paid')
            $this->flashAndRedirect(['type' => 'info', 'message' => 'Đơn hàng này đã được thanh toán!'], '/order/my-orders');
        
        $paymentService = new PaymentService();
        $checkoutUrl = $paymentService->createPaymentLink($order);

        if ($checkoutUrl === '')
            $this->flashAndRedirect(['type' => 'warning', 'message' => 'Liên kết thanh toán đã tồn tại, vui lòng thử lại sau!'], '/order/my-orders');

        $this->redirect($checkoutUrl);
    }
}