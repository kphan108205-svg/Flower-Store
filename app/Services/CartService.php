<?php
namespace App\Services;

use App\Core\BaseService;
use App\Models\Product;
use App\Models\Cart;
use App\Models\CartItem;
use Google\Service\NetworkManagement\RerunConnectivityTestRequest;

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

    // public function getCartDetail(int $userId): array {
    //     if ($userId <= 0) {
    //         return [
    //             'cart' => null,
    //             'items' => [],
    //             'summary' => ['total' => 0]
    //         ];
    //     }

    //     $cart = $this->cartModel->findActiveCartByUserId($userId);

    //     if (!$cart) {
    //         return [
    //             'cart' => null,
    //             'items' => [],
    //             'summary' => [
    //                 'total' => 0,
    //             ],
    //         ];
    //     }

    //     $rawItems = $this->cartItemModel->getItemsByCartId((int)$cart['id']);
    //     $items = [];
    //     $total = 0;

    //     foreach ($rawItems as $item) {
    //         $priceOriginal = (int)($item['price_original'] ?? 0);
    //         $priceSale = (int)($item['price_sale'] ?? 0);
    //         $unitPrice = $priceSale > 0 ? $priceSale : $priceOriginal;

    //         $quantity = (int)($item['quantity'] ?? 0);
    //         $lineTotal = $unitPrice * $quantity;

    //         $items[] = [
    //             'id' => (int)($item['id'] ?? 0),
    //             'cart_id' => (int)($item['cart_id'] ?? 0),
    //             'product_id' => (int)($item['product_id'] ?? 0),
    //             'name' => $item['name'] ?? '',
    //             'slug' => $item['slug'] ?? '',
    //             'thumbnail' => $item['thumbnail'] ?? '',
    //             'quantity' => $quantity,
    //             'unit_price' => $unitPrice,
    //             'line_total' => $lineTotal,
    //         ];

    //         $total += $lineTotal;
    //     }

    //     return [
    //         'cart' => $cart,
    //         'items' => $items,
    //         'summary' => [
    //             'total' => $total,
    //         ],
    //     ];
    // }

    public function getCartDetail(int $userId): array {
        if ($userId <= 0) {
            return [
                'cart' => null,
                'items' => [],
                'summary' => [
                    'total' => 0,
                ],
            ];
        }

        $cart = $this->cartModel->findActiveCartByUserId($userId);

        if (!$cart) {
            return [
                'cart' => null,
                'items' => [],
                'summary' => [
                    'total' => 0,
                ],
            ];
        }

        $rawItems = $this->cartItemModel->getItemsByCartId((int)$cart['id']);
        $items = [];
        $total = 0;

        foreach ($rawItems as $item) {
            $priceOriginal = (int)($item['price_original'] ?? 0);
            $priceSale = (int)($item['price_sale'] ?? 0);
            $unitPrice = $priceSale > 0 ? $priceSale : $priceOriginal;

            $quantity = (int)($item['quantity'] ?? 0);
            $stockQty = (int)($item['stock_qty'] ?? 0);
            $status = (string)($item['status'] ?? '');

            $lineTotal = $unitPrice * $quantity;

            $isValid = true;
            $warningText = '';
            $maxQuantity = $stockQty;

            if ($status === 'hidden') {
                $isValid = false;
                $warningText = 'Sản phẩm hiện không còn kinh doanh!';
            } elseif ($stockQty <= 0 || $status === 'out_of_stock') {
                $isValid = false;
                $warningText = 'Sản phẩm đã hết hàng!';
            } elseif ($quantity > $stockQty) {
                $isValid = false;
                $warningText = 'Chỉ còn ' . number_format($stockQty, 0, ',', '.') . ' sản phẩm trong kho!';
            }

            $items[] = [
                'id' => (int)($item['id'] ?? 0),
                'cart_id' => (int)($item['cart_id'] ?? 0),
                'product_id' => (int)($item['product_id'] ?? 0),
                'name' => $item['name'] ?? '',
                'slug' => $item['slug'] ?? '',
                'thumbnail' => $item['thumbnail'] ?? '',
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'line_total' => $lineTotal,

                'is_valid' => $isValid,
                'warning_text' => $warningText,
                'max_quantity' => $maxQuantity,
            ];

            $total += $lineTotal;
        }

        return [
            'cart' => $cart,
            'items' => $items,
            'summary' => [
                'total' => $total,
            ],
        ];
    }


    public function addItem(array $input): array {
        $validationError = $this->validate($input, [
            'user_id'    => 'required|numeric|larger:0',
            'product_id' => 'required|numeric|larger:0',
            'quantity'   => 'required|numeric|larger:0',
        ]);

        if ($validationError) return $validationError;

        $data = $this->validatedData();

        $userId = (int)$data['user_id'];
        $productId = (int)($data['product_id']);
        $quantity = (int)($data['quantity']);

        $product = $this->productModel->findById($productId);
        if (!$product)
            return $this->fail('warning', 'Sản phẩm không tồn tại!');

        $status = (string)($product['status'] ?? '');
        $stockQty = (int)($product['stock_qty'] ?? 0);
        if ($stockQty <= 0 && $status !== 'selling')
            return $this->fail('warning', 'Sản phẩm đã hết hàng!'); 

        try {
            $this->begin();

            $cartId = $this->getOrCreateActiveCartId($userId);

            $existingItem = $this->cartItemModel->findByCartAndProduct($cartId, $productId);
            
            $currentQty = $existingItem ? (int)($existingItem['quantity']) : 0;
            $newQty = $currentQty + $quantity;

            if ($newQty > $stockQty) {
                $this->rollback();
                return $this->fail('warning','Số lượng trong giỏ vượt quá số lượng hiện có!');
            }

            if ($existingItem) {
                $updated = $this->cartItemModel->updateQuantity((int)($existingItem['id']), $newQty);

                if (!$updated) {
                    $this->rollback();
                    return $this->fail('danger', 'Không thể cập nhật sản phẩm trong giỏ hàng!');
                }
            } else {
                $itemId = $this->cartItemModel->create($cartId, $productId, $newQty);

                if ($itemId <= 0) {
                    $this->rollback();
                    return $this->fail('danger', 'Không thể thêm sản phẩm trong giỏ hàng!');
                }
            }

            $this->commit();

            return $this->success('Đã thêm sản phẩm vào giỏ hàng!');

        } catch (\Throwable $e) {
            $this->rollback();

            $this->logException($e);
            return $this->fail('danger', 'Không thể thêm sản phẩm vào giỏ hàng!');
        }
    }

    public function updateQuantity(array $input): array {
        $validationError = $this->validate($input, [
            'user_id'      => 'required|numeric|larger:0',
            'cart_item_id' => 'required|numeric|larger:0', 
            'quantity'     => 'required|numeric|larger:0',
        ]);

        if ($validationError) return $validationError;
    
        $data = $this->validatedData();
        $userId = (int)($data['user_id']);
        $cartItemId = (int)($data['cart_item_id']);
        $quantity = (int)($data['quantity']);

        $cart = $this->cartModel->findActiveCartByUserId($userId);
         if (!$cart)
            return $this->fail('warning', 'Giỏ hàng không tồn tại!');

        $item = $this->cartItemModel->findById($cartItemId);
        if (!$item)
            return $this->fail('warning', 'Sản phẩm trong giỏ không tồn tại!');

        if ((int)$item['cart_id'] !== (int)$cart['id'])
            return $this->fail('danger', 'Dữ liệu không hợp lệ!');

        $product = $this->productModel->findById((int)$item['product_id']);
        if (!$product)
            return $this->fail('warning', 'Sản phẩm không tồn tại!');

        $status = (string)($product['status'] ?? '');
        $stockQty = (int)($product['stock_qty'] ?? 0);
        if ($stockQty <= 0 && $status !== 'selling')
            return $this->fail('warning', 'Sản phẩm đã hết hàng!');

        if ($quantity > $stockQty)
            return $this->fail('warning', 'Số lượng vượt quá tồn kho hiện có!');
        

        try {
            $this->begin();

            $updated = $this->cartItemModel->updateQuantity($cartItemId, $quantity);

            if (!$updated) {
                $this->rollback();
                return $this->fail('danger', 'Không thể cập nhật số lượng sản phẩm!');
            }

            $this->commit();

            $priceOriginal = (int)($product['price_original'] ?? 0);
            $priceSale = (int)($product['price_sale'] ?? 0);
            $unitPrice = $priceSale > 0 ? $priceSale : $priceOriginal;
            $lineTotal = $unitPrice * $quantity;

            return $this->success('Cập nhật số lượng thành công.', [
                'cart_item_id' => $cartItemId,
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'line_total' => $lineTotal,
            ]);
        } catch (\Throwable $e) {
            $this->rollback();

            $this->logException($e);
            return $this->fail('danger', 'Không thể cập nhật số lượng sản phẩm.');
        }
    }

    public function removeSelectedItems(array $input): array {
        $validationError = $this->validate($input, ['user_id' => 'required|numeric|larger:0']);
        if ($validationError) return $validationError;

        $data = $this->validatedData();
        $userId = $data['user_id'];

        $cartItemIds = $input['cart_item_ids'] ?? [];
        if (!is_array($cartItemIds) || empty($cartItemIds))
            return $this->fail('warning', 'Vui lòng chọn ít nhất một sản phẩm!');

        $cartItemIds = array_values(array_unique(array_map('intval', $cartItemIds)));
        $cartItemIds = array_filter($cartItemIds, fn($id) => $id > 0);

        if (empty($cartItemIds))
            return $this->fail('warning', 'Dữ liệu sản phẩm không hợp lệ!');

        $cart = $this->cartModel->findActiveCartByUserId($userId);
        if (!$cart)
            return $this->fail('warning', 'Giỏ hàng không tồn tại!');

        $cartId = (int)$cart['id'];

        try {
            $this->begin();

            $deletedCount = 0;

            foreach ($cartItemIds as $cartItemId) {
                $item = $this->cartItemModel->findById($cartItemId);

                if (!$item) continue;
                if ((int)$item['cart_id'] !== $cartId) continue;

                if ($this->cartItemModel->deleteById($cartItemId))
                    $deletedCount++;
            }

            $this->commit();

            if ($deletedCount <= 0)
                return $this->fail('warning', 'Không có sản phẩm hợp lệ nào để xóa!');

            return $this->success("Đã xóa {$deletedCount} sản phẩm khỏi giỏ hàng!");
        } catch (\Throwable $e) {
            $this->rollback();

            $this->logException($e);
            return $this->fail('danger', 'Không thể xóa các sản phẩm đã chọn!');
        }
    }

    private function getOrCreateActiveCartId(int $userId): int {
        $cart = $this->cartModel->findActiveCartByUserId($userId);

        if ($cart) return (int)$cart['id'];

        return $this->cartModel->createForUser($userId);
    }
}