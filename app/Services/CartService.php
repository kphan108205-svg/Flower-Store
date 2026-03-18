<?php
namespace App\Services;

use App\Core\BaseService;
use App\Models\Product;
use App\Models\Cart;
use App\Models\CartItem;

final class CartService extends BaseService {
    private Product $productModel;
    private Cart $cartModel;
    private CartItem $cartItemModel;
    

    public function __construct() {
        parent::__construct();
        $this->productModel = new Product($this->pdo);
        $this->cartModel = new Cart($this->pdo);
        $this->cartItemModel = new CartItem($this->pdo);
    }

     public function addItem(array $input): array {
        $validationError = $this->validate($input, [
            'user_id'    => 'required|numeric|larger:0',
            'product_id' => 'required|numeric|larger:0',
            'quantity'   => 'required|numeric|larger:0',
        ]);

        if ($validationError)
            return $validationError;

        $data = $this->validatedData();

        $userId = (int)$data['user_id'];
        $productId = (int)$data['product_id'];
        $quantity = (int)$data['quantity'];

        $product = $this->productModel->findById($productId);

        $stockQty = (int)($product['stock_qty'] ?? 0);
        if ($stockQty <= 0)
            return $this->fail('warning', 'Sản phẩm đã hết hàng!');

        try {
            $this->begin();

            $cartId = $this->getOrCreateActiveCartId($userId);
            $existingItem = $this->cartItemModel->findByCartAndProduct($cartId, $productId);

            $currentQtyInCart = $existingItem ? (int)$existingItem['quantity'] : 0;
            $newQuantity = $currentQtyInCart + $quantity;

            if ($newQuantity > $stockQty) {
                $this->rollback();
                return $this->fail('warning', 'Số lượng sản phẩm không đủ!');
            }

            if ($existingItem) {
                $updated = $this->cartItemModel->updateQuantity((int)$existingItem['id'], $newQuantity);

                if (!$updated) {
                    $this->rollback();
                    return $this->fail('danger', 'Không thể cập nhật sản phẩm trong giỏ hàng!');
                }
            } else {
                $itemId = $this->cartItemModel->create($cartId, $productId, $quantity);

                if ($itemId <= 0) {
                    $this->rollback();
                    return $this->fail('danger', 'Không thể thêm sản phẩm vào giỏ hàng!');
                }
            }

            $this->commit();

            return $this->success('Đã thêm sản phẩm vào giỏ hàng!', [
                'cart_id' => $cartId,
            ]);
        } catch (\Throwable $e) {
            $this->rollback();

            $this->logException($e);
            return $this->fail('danger', 'Không thể thêm sản phẩm vào giỏ hàng!');
        }
    }

    public function getOrCreateActiveCartId(int $userId): int {
        $cart = $this->cartModel->findActiveCartByUserId($userId);

        if ($cart) {
            return (int)$cart['id'];
        }

        return $this->cartModel->createForUser($userId);
    }

    public function getCartDetail(array $input): array {
        $emptyCart = [
            'cart'    => null,
            'items'   => [], 
            'summary' => ['total' => 0],
        ];

        $validationError = $this->validate($input, ['user_id' => 'required|numeric|larger:0']);
        if ($validationError) return $validationError;

        $data = $this->validatedData();
        $userId = (int)($data['user_id']);

        $cart = $this->cartModel->findActiveCartByUserId($userId);

        if (!$cart) 
            return $emptyCart;

        $rawItems = $this->cartItemModel->getItemsByCartId((int)($cart['id']));
        $items = [];
        $total = 0;

        foreach ($rawItems as $item) {
            $priceOriginal = (float)($item['price_original'] ?? 0);
            $priceSale = (float)($item['price_sale'] ?? 0);
            $unitPrice = $priceSale > 0 ? $priceSale : $priceOriginal;

            $quantity = (int)($item['quantity'] ?? 0);
            $lineTotal = $unitPrice * $quantity;

            $items[] = [
                'id'             => (int)($item['id'] ?? 0),
                'cart_id'        => (int)($item['cart_id'] ?? 0),
                'product_id'     => (int)($item['product_id'] ?? 0),
                'name'           => $item['name'] ?? '',
                'slug'           => $item['slug'] ?? '',
                'thumbnail'      => $item['thumbnail'] ?? '',
                'quantity'       => $quantity,
                'price_original' => $priceOriginal,
                'price_sale'     => $priceSale,
                'unit_price'     => $unitPrice,
                'line_total'     => $lineTotal,
                'stock_qty'      => (int)($item['stock_qty'] ?? 0),
                'status'         => $item['status'] ?? '',
            ];

            $total += $lineTotal;
        }

        return [
            'cart' => $cart,
            'items' => $items,
            'summary' => ['total' => $total],
        ];
    }
}