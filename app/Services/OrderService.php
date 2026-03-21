<?php
namespace App\Services;

use App\Core\BaseService;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;

final class OrderService extends BaseService {
    private Cart $cartModel;
    private CartItem $cartItemModel;
    private Order $orderModel;
    private OrderItem $orderItemModel;
    private Product $productModel;
    
    public function __construct() {
        parent::__construct();
        $this->cartModel = new Cart($this->pdo);
        $this->cartItemModel = new CartItem($this->pdo);
        $this->orderModel = new Order($this->pdo);
        $this->orderItemModel = new OrderItem($this->pdo);
        $this->productModel = new Product($this->pdo);
    }

     public function getPaginatedAdminOrders(array $filters = [], int $page = 1, int $limit = 10): array {
        $page = max(1, $page);
        $offset = ($page - 1) * $limit;

        $totalItems = $this->orderModel->countAdminOrders($filters);
        $orders = $this->orderModel->getAdminOrdersPaginated($filters, $limit, $offset);

        foreach ($orders as &$order) {
            $orderId = (int)($order['id'] ?? 0);

            $order['items'] = $this->orderItemModel->getItemsByOrderId($orderId);
            $order['status_label'] = $this->mapOrderStatusLabel((string)($order['status'] ?? ''));
            $order['payment_method_label'] = $this->mapPaymentMethodLabel((string)($order['payment_method'] ?? ''));
            $order['payment_status_label'] = $this->mapPaymentStatusLabel((string)($order['payment_status'] ?? ''));
            $order['can_update_status'] = ((string)($order['status'] ?? '') === 'pending');
        }
        unset($order);

        return [
            'orders'       => $orders,
            'totalItems'   => $totalItems,
            'currentPage'  => $page,
            'itemsPerPage' => $limit,
        ];
    }

    public function getAdminOrderDetail(int $orderId): ?array {
        if ($orderId <= 0) return null;

        $order = $this->orderModel->findById($orderId);

        if (!$order) return null;

        $order['items'] = $this->orderItemModel->getItemsByOrderId($orderId);
        $order['status_label'] = $this->mapOrderStatusLabel((string)($order['status'] ?? ''));
        $order['payment_method_label'] = $this->mapPaymentMethodLabel((string)($order['payment_method'] ?? ''));
        $order['payment_status_label'] = $this->mapPaymentStatusLabel((string)($order['payment_status'] ?? ''));

        return $order;
    }

    public function updateStatus(array $input): array {
        $validationError = $this->validate($input, [
            'order_id' => 'required|numeric|larger:0',
            'status'   => 'required',
        ]);

        if ($validationError) return $validationError;

        $data = $this->validatedData();

        $orderId = (int)$data['order_id'];
        $newStatus = (string)$data['status'];

        $order = $this->orderModel->findById($orderId);

        if (!$order)
            return $this->fail('warning', 'Đơn hàng không tồn tại!');

        $currentStatus = (string)($order['status'] ?? '');

        if ($currentStatus !== 'pending')
            return $this->fail('warning', 'Chỉ đơn hàng đang chờ xử lý mới được cập nhật!');

        try {
            $this->begin();

            if ($newStatus === 'cancelled') {
                $orderItems = $this->orderItemModel->getItemsByOrderId($orderId);

                foreach ($orderItems as $item) {
                    $restored = $this->productModel->increaseStock(
                        (int)($item['product_id'] ?? 0),
                        (int)($item['quantity'] ?? 0)
                    );

                    if (!$restored) {
                        $this->rollback();
                        return $this->fail('danger', 'Đã có lỗi xảy ra, vui lòng thực hiện lại sau!');
                    }
                }
            }

            $updated = $this->orderModel->updateStatus($orderId, $newStatus);

            if (!$updated) {
                $this->rollback();
                return $this->fail('danger', 'Không thể cập nhật trạng thái đơn hàng!');
            }

            $this->commit();

            $message = $newStatus === 'shipping'
                ? 'Đã chuyển đơn hàng sang trạng thái đang giao!'
                : 'Đã hủy đơn hàng!';

            return $this->success($message);
        } catch (\Throwable $e) {
            $this->rollback();

            $this->logException($e);
            return $this->fail('danger', 'Không thể cập nhật trạng thái đơn hàng!');
        }
    }

    public function getCheckoutDetail(int $userId, array $cartItemIds): array {
        if ($userId <= 0 || empty($cartItemIds)) {
            return [
                'items'   => [],
                'summary' => ['total' => 0],
            ];
        }

        $cart = $this->cartModel->findActiveCartByUserId($userId);
        if (!$cart) {
            return [
                'items'   => [],
                'summary' => ['total' => 0],
            ];
        }

        $rawItems = $this->cartItemModel->getSelectedItemsByCartId($cart['id'], $cartItemIds);
        $items = [];
        $total = 0;

        foreach ($rawItems as $item) {
            if (!in_array((int)($item['id'] ?? 0), $cartItemIds, true)) continue;

            $priceOriginal = (int)($item['price_original'] ?? 0);
            $priceSale = (int)($item['price_sale'] ?? 0);
            $unitPrice = $priceSale > 0 ? $priceSale : $priceOriginal;
            
            $quantity = (int)($item['quantity'] ?? 0);
            $lineTotal = $unitPrice * $quantity;

            $items[] = [
                'id'         => (int)($item['id'] ?? 0),
                'cart_id'    => (int)($item['cart_id'] ?? 0),
                'product_id' => (int)($item['product_id'] ?? 0),
                'name'       => $item['name'] ?? '',
                'slug'       => $item['slug'] ?? '',
                'thumbnail'  => $item['thumbnail'] ?? '',
                'quantity'   => $quantity,
                'unit_price' => $unitPrice,
                'line_total' => $lineTotal, 
            ];

            $total += $lineTotal;
        }

        return [
            'items'   => $items,
            'summary' => ['total' => $total],
        ];
    }

    public function placeOrder(array $input, array $cartItemIds): array {
        $validationError = $this->validate($input, [
            'user_id'           => 'required|numeric|larger:0',
            'buyer_name'        => 'required',
            'buyer_phone'       => 'required|phone',
            'buyer_email'       => 'required|email',
            'buyer_address'     => 'required',
            'payment_method'    => 'required'
        ]);
        
        if ($validationError) return $validationError;

        $data = $this->validatedData();
        $userId = (int)($data['user_id']);
        $buyerName = $data['buyer_name'];
        $buyerPhone = $data['buyer_phone'];
        $buyerEmail = $data['buyer_email'];
        $buyerAddress = $data['buyer_address'];
        $paymentMethod = $data['payment_method']; 
        $note = trim((string)($input['note'] ?? ''));

        $selectedIds = array_values(array_unique(array_map('intval', $cartItemIds)));
        $selectedIds = array_filter($selectedIds, fn($id) => $id > 0);
        if (empty($selectedIds))
            return $this->fail('warning', 'Vui lòng chọn ít nhất một sản phẩm để đặt hàng!');

        $cart = $this->cartModel->findActiveCartByUserId($userId);
        if (!$cart)
            return $this->fail('warning', 'Giỏ hàng không tồn tại!');

        $selectedItems = $this->cartItemModel->getSelectedItemsByCartId((int)($cart['id']), $selectedIds);
        if (empty($selectedItems))
            return $this->fail('warning', 'Không có sản phẩm hợp lệ!');

        $orderItems = [];
        $totalAmount = 0;

        foreach ($selectedItems as $item) {
            $status = (string)($item['status'] ?? '');
            $stockQty = (int)($item['stock_qty'] ?? 0);
            $quantity = (int)($item['quantity'] ?? 0);

            if ($status === 'hidden')
                return $this->fail('warning', 'Có sản phẩm không còn kinh doanh, vui lòng kiểm tra lại giỏ hàng!');
        
            if ($status === 'out_of_stock' || $stockQty <= 0)
                return $this->fail('warning', 'Có sản phẩm đã hết hàng, vui lòng kiểm tra lại giỏ hàng!');

            if ($quantity > $stockQty) 
                return $this->fail('warning', 'Có sản phẩm không còn đủ số lượng, vui lòng kiểm tra lại giỏ hàng!');

            $priceOriginal = (int)($item['price_original'] ?? 0);
            $priceSale = (int)($item['price_sale'] ?? 0);
            $unitPrice = $priceSale > 0 ? $priceSale : $priceOriginal;

            $orderItems[] = [
                'cart_item_id' => (int)($item['id'] ?? 0),
                'product_id'   => (int)($item['product_id'] ?? 0),
                'product_name' => (string)($item['name'] ?? ''),
                'unit_price'   => $unitPrice,
                'quantity'     => $quantity,
            ];

            $totalAmount += $unitPrice * $quantity;
        }

        $orderCode = $this->generateOrderCode();

        try {
            $this->begin();

            $orderId = $this->orderModel->create([
                'order_code'     => $orderCode,
                'user_id'        => $userId,
                'buyer_name'     => $buyerName,
                'buyer_phone'    => $buyerPhone,
                'buyer_email'    => $buyerEmail,
                'buyer_address'  => $buyerAddress,
                'note'           => $note,
                'status'         => 'pending',
                'payment_method' => $paymentMethod,
                'payment_status' => 'unpaid',
                'total_amount'    => $totalAmount,
            ]);

            if ($orderId <= 0) {
                $this->rollback();
                return $this->fail('danger', 'Không thể tạo đơn hàng, vui lòng thử lại sau!');
            }

            foreach ($orderItems as $item) {
                $created = $this->orderItemModel->create([
                    'order_id'     => $orderId,
                    'product_id'   => $item['product_id'],
                    'product_name' => $item['product_name'],
                    'unit_price'   => $item['unit_price'],
                    'quantity'     => $item['quantity'],
                ]);

                if (!$created) {
                    $this->rollback();
                    return $this->fail('danger', 'Đã có lỗi xảy ra, vui lòng thử lại sau!');
                }

                $decreased = $this->productModel->decreaseStock($item['product_id'], $item['quantity']);
                if (!$decreased) {
                    $this->rollback();
                    return $this->fail('danger', 'Đã có lỗi xảy ra, vui lòng thử lại sau!');
                }

                $deleted = $this->cartItemModel->deleteById((int)($item['cart_item_id']));
                if (!$deleted) {
                    $this->rollback();
                    return $this->fail('danger', 'Đã có lỗi xảy ra, vui lòng thử lại sau!');
                }
            }

            $this->commit();

            return $this->success('Đặt hàng thành công!', [
                'order_id'   => $orderId,
                'order_code' => $orderCode,
            ]);
        } catch (\Throwable $e) {
            $this->rollback();

            $this->logException($e);
            return $this->fail('danger', 'Đặt hàng thất bại, vui lòng thử lại sau!');
        }
    }

    public function getMyOrdersPaginated(int $userId, int $page = 1, int $limit = 3): array {
        if ($userId <= 0) {
            return [
                'orders'       => [],
                'totalItems'   => 0,
                'currentPage'  => 1,
                'itemsPerPage' => $limit,
            ];
        }

        $page = max(1, $page);
        $offset = ($page - 1) * $limit;

        $totalItems = $this->orderModel->countOrdersByUserId($userId);
        $orders = $this->orderModel->getOrdersByUserIdPaginated($userId, $limit, $offset);

        foreach ($orders as &$order) {
            $order['items'] = $this->orderItemModel->getItemsByOrderId((int)($order['id'] ?? 0));
            $order['status_label'] = $this->mapOrderStatusLabel((string)($order['status'] ?? ''));
            $order['payment_method_label'] = $this->mapPaymentMethodLabel((string)($order['payment_method'] ?? ''));
            $order['payment_status_label'] = $this->mapPaymentStatusLabel((string)($order['payment_status'] ?? ''));

            $status = (string)($order['status'] ?? '');
            $paymentMethod = (string)($order['payment_method'] ?? '');
            $paymentStatus = (string)($order['payment_status'] ?? '');

            $order['can_cancel'] = ($status === 'pending');
            $order['can_pay_now'] = ($status === 'shipping' && $paymentMethod === 'banking' && $paymentStatus === 'unpaid');
            $order['can_confirm_received'] = ($status === 'shipping' && ($paymentMethod === 'cod' || ($paymentMethod === 'banking' && in_array($paymentStatus, ['unpaid', 'paid'], true))));
        }
        unset($order);

        return [
            'orders'       => $orders,
            'totalItems'   => $totalItems,
            'currentPage'  => $page,
            'itemsPerPage' => $limit,
        ];
    }

    public function confirmReceived(array $input): array {
        $validationError = $this->validate($input, [
            'user_id'  => 'required|numeric|larger:0',
            'order_id' => 'required|numeric|larger:0',
        ]);

        if ($validationError) return $validationError;

        $data = $this->validatedData();

        $userId = (int)$data['user_id'];
        $orderId = (int)$data['order_id'];

        $order = $this->orderModel->findByIdAndUserId($orderId, $userId);

        if (!$order)
            return $this->fail('warning', 'Đơn hàng không tồn tại!');

        $status = (string)($order['status'] ?? '');
        $paymentMethod = (string)($order['payment_method'] ?? '');
        $paymentStatus = (string)($order['payment_status'] ?? '');

        if ($status !== 'shipping')
            return $this->fail('warning', 'Chỉ có thể xác nhận khi đơn đang giao!');

        if ($paymentMethod === 'banking' && $paymentStatus !== 'paid')
            return $this->fail('warning', 'Vui lòng thanh toán trước khi xác nhận đơn hàng!');

        try {
            $this->begin();

            if ($paymentMethod === 'cod' && $paymentStatus !== 'paid') {
                $updatedPayment = $this->orderModel->updatePaymentStatusByOrderCode( (string)($order['order_code'] ?? ''), 'paid');

                if (!$updatedPayment) {
                    $this->rollback();
                    return $this->fail('danger', 'Không thể cập nhật trạng thái thanh toán!');
                }
            }

            $updated = $this->orderModel->updateStatus($orderId, 'completed');

            if (!$updated) {
                $this->rollback();
                return $this->fail('danger', 'Không thể cập nhật trạng thái đơn hàng!');
            }
            $this->commit();

            return $this->success('Xác nhận đã nhận hàng thành công!');
        } catch (\Throwable $e) {
            $this->rollback();

            $this->logException($e);
            return $this->fail('danger', 'Đã có lỗi xảy ra, vui lòng thử lại sau!');
        }
    }

    public function cancelOrder(array $input): array {
        $validationError = $this->validate($input, [
            'user_id' => 'required|numeric|larger:0',
            'order_id' => 'required|numeric|larger:0',
        ]);

        if ($validationError) return $validationError;

        $data = $this->validatedData();

        $userId = (int)$data['user_id'];
        $orderId = (int)$data['order_id'];

        $order = $this->orderModel->findByIdAndUserId($orderId, $userId);

        if (!$order)
            return $this->fail('warning', 'Đơn hàng không tồn tại!');

        if ((string)$order['status'] !== 'pending')
            return $this->fail('warning', 'Chỉ có thể hủy đơn khi đơn đang chờ xử lý!');

        $orderItems = $this->orderItemModel->getItemsByOrderId($orderId);

        try {
            $this->begin();

            foreach ($orderItems as $item) {
                $restored = $this->productModel->increaseStock(
                    (int)($item['product_id'] ?? 0),
                    (int)($item['quantity'] ?? 0)
                );

                if (!$restored) {
                    $this->rollback();
                    return $this->fail('danger', 'Đã có lỗi xảy ra, vui lòng thực hiện lại sau!');
                }
            }

            $updated = $this->orderModel->updateStatus($orderId, 'cancelled');

            if (!$updated) {
                $this->rollback();
                return $this->fail('danger', 'Không thể cập nhật trạng thái đơn hàng!');
            }

            $this->commit();

            return $this->success('Hủy đơn hàng thành công!');
        } catch (\Throwable $e) {
            $this->rollback();

            $this->logException($e);
            return $this->fail('danger', 'Không thể hủy đơn hàng!');
        }
    }

    private function mapOrderStatusLabel(string $status): string {
        return match ($status) {
            'pending'   => 'Chờ xử lý',
            'shipping'  => 'Đang giao',
            'completed' => 'Hoàn thành',
            'cancelled' => 'Đã hủy',
            default     => 'Không xác định',
        };
    }

    private function mapPaymentMethodLabel(string $paymentMethod): string {
        return match ($paymentMethod) {
            'cod'     => 'Thanh toán khi nhận hàng',
            'banking' => 'Chuyển khoản ngân hàng',
            default   => 'Không xác định',
        };
    }

    private function mapPaymentStatusLabel(string $paymentStatus): string {
        return match ($paymentStatus) {
            'unpaid' => 'Chưa thanh toán',
            'paid'   => 'Đã thanh toán',
            default  => 'Không xác định',
        };
    }

    private function generateOrderCode(): string {
        return 'OD' . date('YmdHis') . random_int(10, 99);
    }
}