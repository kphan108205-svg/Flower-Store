<?php
namespace App\Controllers;

use App\Core\BaseController;
use App\Core\View;
use App\Core\Auth;
use App\Services\OrderService;

final class OrderController extends BaseController {
    private OrderService $orderService;
    
    public function __construct() {
        $this->orderService = new OrderService();
        $this->requireAuth('/login');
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

        $this->flashAndRedirect($result['notification'], '/cart');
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
}