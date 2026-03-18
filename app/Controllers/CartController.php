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
        $result = $this->cartService->getCartDetail(['user_id' => Auth::id()]);

        View::renderLayout(
            'pages.user.cart',
            [
                'cart' => $result['cart'],
                'items' => $result['items'],
                'summary' => $result['summary'],
            ],
            'layouts.user.main',
            [
                'title'    => 'Giỏ hàng',
                'showChat' => false,
                'scripts'  => ['/assets/js/qty-button.js'],
            ],
        );
    }

    public function addToCart(): void {
        if (!$this->verifyCsrf('cart', $_POST['_csrf'] ?? ''))
            $this->redirect('/products');

        $productId = (int)($_POST['product_id'] ?? 0);
        $productSignature = (string)($_POST['product_signature'] ?? '');

        if (!\App\Core\Signer::verifyProductId($productId, $productSignature)) {
            $this->flashAndRedirect(['type' => 'danger', 'message' => 'Dữ liệu sản phẩm không hợp lệ!'], '/products');
        }

        $_POST['user_id'] = Auth::id();
        
        $result = $this->cartService->addItem($_POST);
        $redirectUrl = $_SERVER['HTTP_REFERER'] ?? '/products';
        $this->flashAndRedirect($result['notification'], $redirectUrl);
    }
}