<?php
$orders = $data['orders'] ?? [];

if (!function_exists('formatPriceOrders')) {
    function formatPriceOrders(int|float $amount): string {
        return number_format((float)$amount, 0, ',', '.') . 'đ';
    }
}
?>

<div class="container">
    <nav class="main__breadcrumb" aria-label="breadcrumb">
        <ol class="breadcrumb mb-3">
            <li class="breadcrumb-item">
                <a class="breadcrumb__link" href="/">Trang chủ</a>
            </li>
            <li class="breadcrumb-item">
                <a class="breadcrumb__link" href="/order/my-orders">Đơn hàng của tôi</a>
            </li>
        </ol>
    </nav>

    <div class="orders">
        <div class="orders__header mb-4">
            <h1 class="orders__title">Đơn hàng của tôi</h1>
        </div>

        <?php if (empty($orders)): ?>
            <div class="orders-empty">
                <p class="orders-empty__text mb-0">Bạn chưa có đơn hàng nào.</p>
            </div>
        <?php else: ?>
            <div class="orders__list">
                <?php foreach ($orders as $order): ?>
                    <div class="order-card">
                        <div class="order-card__top">
                            <div class="order-card__meta">
                                <div class="order-card__code">
                                    <strong>Mã đơn:</strong>
                                    <?= htmlspecialchars($order['order_code'] ?? '') ?>
                                </div>

                                <div class="order-card__date">
                                    <strong>Ngày đặt:</strong>
                                    <?= htmlspecialchars($order['created_at'] ?? '') ?>
                                </div>
                            </div>

                            <div class="order-card__status-group">
                                <span class="order-card__status">
                                    <?= htmlspecialchars($order['status_label'] ?? '') ?>
                                </span>
                            </div>
                        </div>

                        <div class="order-card__info">
                            <div class="row g-3">
                                <div class="col-12 col-md-6">
                                    <div><strong>Người mua:</strong> <?= htmlspecialchars($order['buyer_name'] ?? '') ?></div>
                                    <div><strong>Điện thoại:</strong> <?= htmlspecialchars($order['buyer_phone'] ?? '') ?></div>
                                    <div><strong>Email:</strong> <?= htmlspecialchars($order['buyer_email'] ?? '') ?></div>
                                </div>

                                <div class="col-12 col-md-6">
                                    <div><strong>Địa chỉ:</strong> <?= htmlspecialchars($order['buyer_address'] ?? '') ?></div>
                                    <div><strong>Thanh toán:</strong> <?= htmlspecialchars($order['payment_method_label'] ?? '') ?></div>
                                    <div><strong>Trạng thái thanh toán:</strong> <?= htmlspecialchars($order['payment_status_label'] ?? '') ?></div>
                                </div>
                            </div>

                            <?php if (!empty($order['note'])): ?>
                                <div class="order-card__note mt-3">
                                    <strong>Ghi chú:</strong> <?= nl2br(htmlspecialchars($order['note'])) ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="order-card__items">
                            <?php foreach (($order['items'] ?? []) as $item): ?>
                                <div class="order-card__item">
                                    <div class="order-card__item-name">
                                        <?= htmlspecialchars($item['product_name'] ?? '') ?>
                                    </div>
                                    <div class="order-card__item-meta">
                                        <?= (int)($item['quantity'] ?? 0) ?> x <?= formatPriceOrders((int)($item['unit_price'] ?? 0)) ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <div class="order-card__bottom">
                            <div class="order-card__total">
                                <strong>Tổng cộng:</strong>
                                <span><?= formatPriceOrders((int)($order['total_amount'] ?? 0)) ?></span>
                            </div>

                            <?php if (!empty($order['can_confirm_received'])): ?>
                                <form method="POST" action="/order/confirm-received" class="order-card__confirm-form">
                                    <input type="hidden" name="_csrf" value="<?= htmlspecialchars(\App\Core\Csrf::token('orders')) ?>">
                                    <input type="hidden" name="order_id" value="<?= (int)($order['id'] ?? 0) ?>">

                                    <button type="submit" class="btn btn-success order-card__confirm-btn"
                                        onclick="return confirm('Xác nhận bạn đã nhận được đơn hàng này?')">
                                        Đã nhận hàng
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>