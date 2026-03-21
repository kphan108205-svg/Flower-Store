<?php
$orders = $data['orders'] ?? [];
$paginator = $data['paginator'] ?? null;

if (!function_exists('formatPriceAdminOrders')) {
    function formatPriceAdminOrders(int|float $amount): string
    {
        return number_format((float)$amount, 0, ',', '.') . 'đ';
    }
}
?>

<div class="container-fluid">
    <section class="admin-section">
        <div class="admin-card">
            <div class="admin-card__header">
                <div class="admin-card__title">Danh sách đơn hàng</div>
            </div>

            <div class="admin-card__body">
                <?php if (empty($orders)): ?>
                    <div class="text-center py-5 text-muted">
                        Chưa có đơn hàng nào.
                    </div>
                <?php else: ?>
                    <div class="table-responsive admin-table">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>Mã đơn</th>
                                    <th>Khách hàng</th>
                                    <th>Ngày đặt</th>
                                    <th>Tổng tiền</th>
                                    <th>Thanh toán</th>
                                    <th>TT thanh toán</th>
                                    <th>Trạng thái đơn</th>
                                    <th>Cập nhật trạng thái</th>
                                    <th class="text-end">Hành động</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($orders as $order): ?>
                                    <?php
                                    $status = (string)($order['status'] ?? '');
                                    $statusClass = match ($status) {
                                        'pending'   => 'admin-badge--warning',
                                        'shipping'  => 'admin-badge--info',
                                        'completed' => 'admin-badge--success',
                                        'cancelled' => 'admin-badge--danger',
                                        default     => 'admin-badge--secondary',
                                    };

                                    $paymentStatus = (string)($order['payment_status'] ?? '');
                                    $paymentStatusClass = match ($paymentStatus) {
                                        'paid'   => 'admin-badge--success',
                                        'unpaid' => 'admin-badge--danger',
                                        default  => 'admin-badge--secondary',
                                    };
                                    ?>
                                    <tr>
                                        <td>
                                            #<?= htmlspecialchars($order['order_code'] ?? '') ?>
                                        </td>

                                        <td>
                                            <div class="admin-table__primary">
                                                <?= htmlspecialchars($order['buyer_name'] ?? '') ?>
                                            </div>
                                            <div class="admin-table__sub">
                                                <?= htmlspecialchars($order['buyer_phone'] ?? '') ?>
                                            </div>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($order['created_at'] ?? '') ?>
                                        </td>

                                        <td>
                                            <?= formatPriceAdminOrders((int)($order['total_amount'] ?? 0)) ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($order['payment_method_label'] ?? '') ?>
                                        </td>

                                        <td>
                                            <span class="admin-badge <?= $paymentStatusClass ?>">
                                                <?= htmlspecialchars($order['payment_status_label'] ?? '') ?>
                                            </span>
                                        </td>

                                        <td>
                                            <span class="admin-badge <?= $statusClass ?>">
                                                <?= htmlspecialchars($order['status_label'] ?? '') ?>
                                            </span>
                                        </td>

                                        <td>
                                            <?php $currentStatus = (string)($order['status'] ?? ''); ?>

                                            <?php if ($currentStatus === 'pending'): ?>
                                                <form method="POST" action="/admin/orders/update-status" class="admin-order-status-form d-flex gap-2 align-items-center">
                                                    <input type="hidden" name="_csrf" value="<?= htmlspecialchars(\App\Core\Csrf::token('admin_orders')) ?>">
                                                    <input type="hidden" name="order_id" value="<?= (int)($order['id'] ?? 0) ?>">

                                                    <select name="status" class="form-select admin-form__control admin-order-status-select">
                                                        <option value="" selected>-- Chọn --</option>
                                                        <option value="shipping">Đang giao</option>
                                                        <option value="cancelled">Đã hủy</option>
                                                    </select>
                                                </form>
                                            <?php else: ?>
                                                <select class="form-select admin-form__control" disabled>
                                                    <?php if ($currentStatus === 'shipping'): ?>
                                                        <option selected>Đang giao</option>
                                                    <?php elseif ($currentStatus === 'completed'): ?>
                                                        <option selected>Hoàn thành</option>
                                                    <?php elseif ($currentStatus === 'cancelled'): ?>
                                                        <option selected>Đã hủy</option>
                                                    <?php else: ?>
                                                        <option selected><?= htmlspecialchars($order['status_label'] ?? '') ?></option>
                                                    <?php endif; ?>
                                                </select>
                                            <?php endif; ?>
                                        </td>

                                        <td class="text-end">
                                            <a class="btn btn-sm btn-outline-secondary admin-btn admin-btn--ghost" href="/admin/orders/detail?id=<?= (int)($order['id'] ?? 0) ?>">
                                                Xem chi tiết
                                            </a>
                                        </td>
                                    </tr>

                                    <tr class="collapse" id="adminOrderItems<?= (int)$order['id'] ?>">
                                        <td colspan="9">
                                            <div class="p-3 bg-light rounded">
                                                <div class="row g-3 mb-3">
                                                    <div class="col-12 col-md-6">
                                                        <div><strong>Email:</strong> <?= htmlspecialchars($order['buyer_email'] ?? '') ?></div>
                                                        <div><strong>Địa chỉ:</strong> <?= htmlspecialchars($order['buyer_address'] ?? '') ?></div>
                                                    </div>
                                                    <div class="col-12 col-md-6">
                                                        <div><strong>Ghi chú:</strong> <?= htmlspecialchars($order['note'] ?? '') ?: 'Không có' ?></div>
                                                    </div>
                                                </div>

                                                <div class="table-responsive">
                                                    <table class="table table-sm align-middle mb-0">
                                                        <thead>
                                                            <tr>
                                                                <th>Sản phẩm</th>
                                                                <th>Số lượng</th>
                                                                <th>Đơn giá</th>
                                                                <th>Thành tiền</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php foreach (($order['items'] ?? []) as $item): ?>
                                                                <tr>
                                                                    <td><?= htmlspecialchars($item['product_name'] ?? '') ?></td>
                                                                    <td><?= (int)($item['quantity'] ?? 0) ?></td>
                                                                    <td><?= formatPriceAdminOrders((int)($item['unit_price'] ?? 0)) ?></td>
                                                                    <td><?= formatPriceAdminOrders((int)($item['unit_price'] ?? 0) * (int)($item['quantity'] ?? 0)) ?></td>
                                                                </tr>
                                                            <?php endforeach; ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <?php if (!empty($orders) && $paginator): ?>
                        <div class="admin-pagination-wrap">
                            <?= $paginator ?>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>
</div>
<script>
    (() => {
        const forms = document.querySelectorAll('.admin-order-status-form');

        forms.forEach((form) => {
            const select = form.querySelector('.admin-order-status-select');
            if (!select) return;

            let isSubmitting = false;

            select.addEventListener('change', () => {
                const value = select.value;

                if (!value) return;
                if (isSubmitting) return;

                let confirmText = '';

                if (value === 'shipping') {
                    confirmText = 'Xác nhận chuyển đơn sang trạng thái "Đang giao"?';
                } else if (value === 'cancelled') {
                    confirmText = 'Xác nhận HỦY đơn hàng này?';
                }

                if (!confirm(confirmText)) {
                    select.value = '';
                    return;
                }

                isSubmitting = true;

                form.submit();
            });
        });
    })();
</script>