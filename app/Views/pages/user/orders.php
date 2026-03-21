<?php
$orders = $data['orders'] ?? [];
$paginator = $data['paginator'] ?? null;

if (!function_exists('formatPriceOrders')) {
    function formatPriceOrders(int|float $amount): string
    {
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
            <div>
                <h1 class="orders__title">Đơn hàng của tôi</h1>
                <p class="orders__subtitle mb-0">Theo dõi trạng thái đơn hàng và thông tin thanh toán.</p>
            </div>
        </div>

        <?php if (empty($orders)): ?>
            <div class="orders-empty">
                <p class="orders-empty__text mb-0">Bạn chưa có đơn hàng nào.</p>
            </div>
        <?php else: ?>
            <div class="orders__list">
                <?php foreach ($orders as $order): ?>
                    <?php
                    $status = (string)($order['status'] ?? '');
                    $statusClass = match ($status) {
                        'pending'   => 'order-card__status--pending',
                        'shipping'  => 'order-card__status--shipping',
                        'completed' => 'order-card__status--completed',
                        'cancelled' => 'order-card__status--cancelled',
                        default     => '',
                    };

                    $paymentStatus = (string)($order['payment_status'] ?? '');
                    $paymentStatusClass = match ($paymentStatus) {
                        'paid'   => 'order-card__payment-status--paid',
                        'unpaid' => 'order-card__payment-status--unpaid',
                        default  => '',
                    };
                    ?>

                    <div class="order-card">
                        <div class="order-card__top">
                            <div class="order-card__meta">
                                <div class="order-card__code">
                                    <span class="order-card__meta-label">Mã đơn</span>
                                    <strong>#<?= htmlspecialchars($order['order_code'] ?? '') ?></strong>
                                </div>

                                <div class="order-card__date">
                                    <span class="order-card__meta-label">Ngày đặt</span>
                                    <strong><?= htmlspecialchars($order['created_at'] ?? '') ?></strong>
                                </div>
                            </div>

                            <div class="order-card__badges">
                                <span class="order-card__status <?= $statusClass ?>">
                                    <?= htmlspecialchars($order['status_label'] ?? '') ?>
                                </span>

                                <span class="order-card__payment-status <?= $paymentStatusClass ?>">
                                    <?= htmlspecialchars($order['payment_status_label'] ?? '') ?>
                                </span>
                            </div>
                        </div>

                        <div class="order-card__body">
                            <div class="row g-4">
                                <div class="col-12 col-lg-7">
                                    <div class="order-card__section">
                                        <h3 class="order-card__section-title">Thông tin người mua</h3>

                                        <div class="order-card__info-grid">
                                            <div class="order-card__info-item">
                                                <span class="order-card__info-label">Người mua</span>
                                                <span class="order-card__info-value"><?= htmlspecialchars($order['buyer_name'] ?? '') ?></span>
                                            </div>

                                            <div class="order-card__info-item">
                                                <span class="order-card__info-label">Điện thoại</span>
                                                <span class="order-card__info-value"><?= htmlspecialchars($order['buyer_phone'] ?? '') ?></span>
                                            </div>

                                            <div class="order-card__info-item">
                                                <span class="order-card__info-label">Email</span>
                                                <span class="order-card__info-value"><?= htmlspecialchars($order['buyer_email'] ?? '') ?></span>
                                            </div>

                                            <div class="order-card__info-item">
                                                <span class="order-card__info-label">Thanh toán</span>
                                                <span class="order-card__info-value"><?= htmlspecialchars($order['payment_method_label'] ?? '') ?></span>
                                            </div>

                                            <div class="order-card__info-item order-card__info-item--full">
                                                <span class="order-card__info-label">Địa chỉ</span>
                                                <span class="order-card__info-value"><?= htmlspecialchars($order['buyer_address'] ?? '') ?></span>
                                            </div>
                                        </div>

                                        <?php if (!empty($order['note'])): ?>
                                            <div class="order-card__note">
                                                <div class="order-card__info-label">Ghi chú</div>
                                                <div class="order-card__note-text"><?= nl2br(htmlspecialchars($order['note'])) ?></div>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <div class="col-12 col-lg-5">
                                    <div class="order-card__section overflow-scroll">
                                        <h3 class="order-card__section-title">Sản phẩm trong đơn</h3>

                                        <div class="order-card__items">
                                            <?php foreach (($order['items'] ?? []) as $item): ?>
                                                <div class="order-card__item">
                                                    <div class="order-card__item-thumbnail">
                                                        <img
                                                            src="<?= htmlspecialchars($item['thumbnail'] ?? '') ?>"
                                                            alt="<?= htmlspecialchars($item['product_name'] ?? '') ?>">
                                                    </div>

                                                    <div class="order-card__item-content">
                                                        <div class="order-card__item-name">
                                                            <?= htmlspecialchars($item['product_name'] ?? '') ?>
                                                        </div>

                                                        <div class="order-card__item-meta">
                                                            <?= (int)($item['quantity'] ?? 0) ?> x <?= formatPriceOrders((int)($item['unit_price'] ?? 0)) ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>

                                        <div class="order-card__summary">
                                            <div class="order-card__summary-row order-card__summary-row--total">
                                                <span>Tổng cộng</span>
                                                <strong><?= formatPriceOrders((int)($order['total_amount'] ?? 0)) ?></strong>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="order-card__bottom">
                            <div class="d-flex gap-2 flex-wrap">
                                <?php if (!empty($order['can_pay_now'])): ?>
                                    <a href="/order/pay?id=<?= (int)($order['id'] ?? 0) ?>" class="btn btn-primary order-card__confirm-btn">
                                        Thanh toán ngay
                                    </a>
                                <?php endif; ?>

                                <?php if (!empty($order['can_confirm_received'])): ?>
                                    <form method="POST" action="/order/confirm-received" class="order-card__confirm-form">
                                        <input type="hidden" name="_csrf" value="<?= htmlspecialchars(\App\Core\Csrf::token('orders')) ?>">
                                        <input type="hidden" name="order_id" value="<?= (int)($order['id'] ?? 0) ?>">

                                        <button
                                            type="submit"
                                            class="btn btn-success order-card__confirm-btn"
                                            onclick="return confirm('Xác nhận bạn đã nhận được đơn hàng này?')">
                                            Đã nhận hàng
                                        </button>
                                    </form>
                                <?php endif; ?>

                                <?php if (!empty($order['can_cancel'])): ?>
                                    <form method="POST" action="/order/cancel" class="order-card__confirm-form">
                                        <input type="hidden" name="_csrf" value="<?= htmlspecialchars(\App\Core\Csrf::token('orders')) ?>">
                                        <input type="hidden" name="order_id" value="<?= (int)($order['id'] ?? 0) ?>">

                                        <button
                                            type="submit"
                                            class="btn btn-outline-danger order-card__confirm-btn"
                                            onclick="return confirm('Bạn có chắc muốn hủy đơn hàng này?')">
                                            Hủy đơn hàng
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <?php if (!empty($order) && $paginator): ?>
                <div class="pagination-wrap">
                    <?= $paginator ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>