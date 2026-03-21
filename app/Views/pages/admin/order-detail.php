<?php
$order = $data['order'] ?? null;

if (!function_exists('formatPriceAdminOrderDetail')) {
    function formatPriceAdminOrderDetail(int|float $amount): string
    {
        return number_format((float)$amount, 0, ',', '.') . 'đ';
    }
}
?>

<div class="container-fluid">
    <?php if (!$order): ?>
        <section class="admin-section">
            <div class="admin-card">
                <div class="admin-card__body text-center py-5 text-muted">
                    Không tìm thấy đơn hàng.
                </div>
            </div>
        </section>
    <?php else: ?>
        <section class="admin-section">
            <div class="row g-3">
                <div class="col-12 col-xl-8">
                    <div class="admin-card">
                        <div class="admin-card__header">
                            <div class="admin-card__title">Thông tin đơn hàng</div>
                            <div class="admin-card__actions">
                                <?php
                                $status = (string)($order['status'] ?? '');
                                $statusClass = match ($status) {
                                    'pending'   => 'admin-badge--warning',
                                    'shipping'  => 'admin-badge--info',
                                    'completed' => 'admin-badge--success',
                                    'cancelled' => 'admin-badge--danger',
                                    default     => 'admin-badge--secondary',
                                };
                                ?>
                                <span class="admin-badge <?= $statusClass ?>">
                                    <?= htmlspecialchars($order['status_label'] ?? '') ?>
                                </span>
                            </div>
                        </div>

                        <div class="admin-card__body">
                            <div class="admin-info">
                                <div class="admin-info__title">Thông tin người mua</div>

                                <div class="admin-info__item">
                                    <div class="admin-info__label">Mã đơn</div>
                                    <div class="admin-info__value">
                                        #<?= htmlspecialchars($order['order_code'] ?? '') ?>
                                    </div>
                                </div>

                                <div class="admin-info__item">
                                    <div class="admin-info__label">Họ tên</div>
                                    <div class="admin-info__value">
                                        <?= htmlspecialchars($order['buyer_name'] ?? '') ?>
                                    </div>
                                </div>

                                <div class="admin-info__item">
                                    <div class="admin-info__label">Email</div>
                                    <div class="admin-info__value">
                                        <?= htmlspecialchars($order['buyer_email'] ?? '') ?>
                                    </div>
                                </div>

                                <div class="admin-info__item">
                                    <div class="admin-info__label">SĐT</div>
                                    <div class="admin-info__value">
                                        <?= htmlspecialchars($order['buyer_phone'] ?? '') ?>
                                    </div>
                                </div>

                                <div class="admin-info__item">
                                    <div class="admin-info__label">Địa chỉ</div>
                                    <div class="admin-info__value">
                                        <?= htmlspecialchars($order['buyer_address'] ?? '') ?>
                                    </div>
                                </div>

                                <div class="admin-info__item">
                                    <div class="admin-info__label">Ghi chú</div>
                                    <div class="admin-info__value">
                                        <?= !empty($order['note']) ? nl2br(htmlspecialchars($order['note'])) : 'Không có' ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-xl-4">
                    <div class="admin-card admin-summary h-100">
                        <div class="admin-card__header">
                            <div class="admin-card__title">Tóm tắt đơn hàng</div>
                        </div>

                        <div class="admin-card__body">
                            <div class="admin-summary__row">
                                <div class="admin-summary__label">Ngày đặt</div>
                                <div class="admin-summary__value">
                                    <?= htmlspecialchars($order['created_at'] ?? '') ?>
                                </div>
                            </div>

                            <div class="admin-summary__row">
                                <div class="admin-summary__label">Thanh toán</div>
                                <div class="admin-summary__value">
                                    <?= htmlspecialchars($order['payment_method_label'] ?? '') ?>
                                </div>
                            </div>

                            <div class="admin-summary__row">
                                <div class="admin-summary__label">TT thanh toán</div>
                                <div class="admin-summary__value">
                                    <?= htmlspecialchars($order['payment_status_label'] ?? '') ?>
                                </div>
                            </div>

                            <hr class="admin-divider" />

                            <div class="admin-summary__total">
                                <div class="admin-summary__total-label">Tổng cộng</div>
                                <div class="admin-summary__total-value">
                                    <?= formatPriceAdminOrderDetail((int)($order['total_amount'] ?? 0)) ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="admin-section">
            <div class="admin-card">
                <div class="admin-card__header">
                    <div class="admin-card__title">Sản phẩm trong đơn</div>
                </div>

                <div class="admin-card__body">
                    <div class="table-responsive admin-table">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>Sản phẩm</th>
                                    <th>Đơn giá</th>
                                    <th>Số lượng</th>
                                    <th class="text-end">Thành tiền</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach (($order['items'] ?? []) as $item): ?>
                                    <tr>
                                        <td>
                                            <div class="admin-item">
                                                <div class="admin-item__thumb">
                                                    <img src="<?= htmlspecialchars($item['thumbnail'] ?? '') ?>" alt="<?= htmlspecialchars($item['product_name'] ?? '') ?>">
                                                </div>

                                                <div class="admin-item__meta">
                                                    <div class="admin-item__name">
                                                        <?= htmlspecialchars($item['product_name'] ?? '') ?>
                                                    </div>
                                                    <div class="admin-item__sku">
                                                        Mã SP: <?= (int)($item['product_id'] ?? 0) ?>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="divider divider-mx-5"></div>
                                        </td>
                                        <td>
                                            <?= formatPriceAdminOrderDetail((int)($item['unit_price'] ?? 0)) ?>
                                        </td>
                                        <td>
                                            <?= (int)($item['quantity'] ?? 0) ?>
                                        </td>
                                        <td class="text-end">
                                            <?= formatPriceAdminOrderDetail((int)($item['unit_price'] ?? 0) * (int)($item['quantity'] ?? 0)) ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>

                                <?php if (empty($order['items'])): ?>
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-4">
                                            Không có sản phẩm trong đơn.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>
    <?php endif; ?>
</div>