<?php
namespace App\Controllers;

use App\Core\BaseController;
use App\Core\View;
use App\Core\Auth;
use App\Services\CartService;

final class CartController extends BaseController {
    private CartService $cartService;
    
    public function __construct() {
        $this->cartService = new CartService();
        $this->requireAuth('/login');
    }

    public function showCart(): void {
        $cartData = $this->cartService->getCartDetail(Auth::id());

        View::renderLayout(
            'pages.user.cart',
            [
                'cart'      => $cartData['cart'],
                'cartItems' => $cartData['items'],
                'summary'   => $cartData['summary'],
            ],
            'layouts.user.main',
            [
                'title'    => 'Giỏ hàng',
                'showChat' => false,
                'scripts'  => ['/assets/js/cart-helper.js'],
            ],
        );
    }

    public function addToCart(): void {
        if (!$this->verifyCsrf('cart', $_POST['_csrf'] ?? ''))
            $this->redirect('/cart');

        $productId = (int)($_POST['product_id'] ?? 0);
        $productSignature = (string)($_POST['product_signature'] ?? '');

        if (!\App\Core\Signer::verifyProductId($productId, $productSignature))
            $this->flashAndRedirect(['type' => 'danger', 'message' => 'Dữ liệu sản phẩm không hợp lệ!'], '/products');

        $_POST['user_id'] = Auth::id();

        $result = $this->cartService->addItem($_POST);
        $redirectUrl = $_SERVER['HTTP_REFERER'] ?? '/products';
        $this->flashAndRedirect($result['notification'], $redirectUrl);
    }
    
    public function updateQuantity(): void {
        header('Content-Type: application/json; charset=utf-8');

        if (!$this->verifyCsrf('cart', $_POST['_csrf'] ?? '')) {
            echo json_encode([
                'check'      => false,
                'message'    => 'Phiên làm việc không hợp lệ, vui lòng thử lại!',
                'csrf_token' => \App\Core\Csrf::token('cart'), 
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $userId = Auth::id();
        $result = $this->cartService->updateQuantity([
            'user_id'      => $userId,
            'cart_item_id' => (int)($_POST['cart_item_id'] ?? 0),
            'quantity'     => (int)($_POST['quantity'] ?? 0),
        ]);

        $notification = $result['notification'] ?? [
            'type'    => 'danger',
            'message' => 'Có lỗi xảy ra.',
        ];

        if (!($result['check'] ?? false)) {
            echo json_encode([
                'check'      => false,
                'message' => $notification['message'] ?? 'Có lỗi xảy ra!',
                'csrf_token' => \App\Core\Csrf::token('cart'),
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        echo json_encode([
            'check'        => true,
            'message'      => $notification['message'] ?? 'Cập nhật thành công!',
            'cart_item_id' => (int)($result['cart_item_id'] ?? 0),
            'quantity'     => (int)($result['quantity'] ?? 0),
            'unit_price'   => (int)($result['unit_price'] ?? 0),
            'line_total'   => (int)($result['line_total'] ?? 0),
            'csrf_token'   => \App\Core\Csrf::token('cart'),
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    public function removeSelected(): void {
        if (!$this->verifyCsrf('cart', $_POST['_csrf'] ?? ''))
            $this->redirect('/cart');

        $userId = Auth::id();
        
        $result = $this->cartService->removeSelectedItems([
            'user_id'       => $userId,
            'cart_item_ids' => $_POST['cart_item_ids'] ?? [],
        ]);

        $this->flashAndRedirect($result['notification'], '/cart');
    }
}