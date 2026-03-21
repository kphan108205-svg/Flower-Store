<?php
$stats = $data['stats'] ?? [
    'totalProducts' => 0,
    'totalOrders'   => 0,
    'totalUsers'    => 0,
    'totalRevenue'  => 0,
];

$monthlyRevenue = $data['monthlyRevenue'] ?? [];

$orderStatusStats = $data['orderStatusStats'] ?? [
    'pending'   => 0,
    'shipping'  => 0,
    'completed' => 0,
    'cancelled' => 0,
];

$topSellingProducts = $data['topSellingProducts'] ?? [];

$revenueLabels = array_map(
    fn(array $item): string => date('m/Y', strtotime(($item['month_key'] ?? date('Y-m')) . '-01')),
    $monthlyRevenue
);

$revenueValues = array_map(
    fn(array $item): float => (float)($item['revenue'] ?? 0),
    $monthlyRevenue
);

$orderCounts = array_map(
    fn(array $item): int => (int)($item['total_orders'] ?? 0),
    $monthlyRevenue
);
?>
<div class="container-fluid">
    <section class="admin-section">
        <div class="row g-3">
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="admin-card admin-stat">
                    <div class="admin-stat__icon">
                        <i class="fa-solid fa-box"></i>
                    </div>
                    <div class="admin-stat__body">
                        <div class="admin-stat__label">Tổng sản phẩm</div>
                        <div class="admin-stat__value">
                            <?= number_format((int)($stats['totalProducts'] ?? 0)) ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="admin-card admin-stat">
                    <div class="admin-stat__icon">
                        <i class="fa-solid fa-clipboard-list"></i>
                    </div>
                    <div class="admin-stat__body">
                        <div class="admin-stat__label">Tổng đơn</div>
                        <div class="admin-stat__value">
                            <?= number_format((int)($stats['totalOrders'] ?? 0)) ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="admin-card admin-stat">
                    <div class="admin-stat__icon">
                        <i class="fa-solid fa-sack-dollar"></i>
                    </div>
                    <div class="admin-stat__body">
                        <div class="admin-stat__label">Doanh thu</div>
                        <div class="admin-stat__value">
                            <?= number_format((int)($stats['totalRevenue'] ?? 0), 0, ',', '.') ?>đ
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="admin-card admin-stat">
                    <div class="admin-stat__icon">
                        <i class="fa-solid fa-user-plus"></i>
                    </div>
                    <div class="admin-stat__body">
                        <div class="admin-stat__label">Người dùng</div>
                        <div class="admin-stat__value">
                            <?= number_format((int)($stats['totalUsers'] ?? 0)) ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="admin-section">
        <div class="row g-3">
            <div class="col-12 col-xl-8">
                <div class="admin-card h-100">
                    <div class="admin-card__header">
                        <div class="admin-card__title">Doanh thu 6 tháng gần nhất</div>
                    </div>
                    <div class="admin-card__body">
                        <div style="position: relative; height: 320px;">
                            <canvas id="revenueChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-xl-4">
                <div class="admin-card h-100">
                    <div class="admin-card__header">
                        <div class="admin-card__title">Tình trạng đơn hàng</div>
                    </div>
                    <div class="admin-card__body">
                        <div class="admin-kpi">
                            <div class="admin-kpi__item">
                                <div class="admin-kpi__label">Chờ xử lý</div>
                                <div class="admin-kpi__value">
                                    <span class="admin-badge admin-badge--warning">
                                        <?= (int)($orderStatusStats['pending'] ?? 0) ?>
                                    </span>
                                </div>
                            </div>
                            <div class="admin-kpi__item">
                                <div class="admin-kpi__label">Đang giao</div>
                                <div class="admin-kpi__value">
                                    <span class="admin-badge admin-badge--info">
                                        <?= (int)($orderStatusStats['shipping'] ?? 0) ?>
                                    </span>
                                </div>
                            </div>
                            <div class="admin-kpi__item">
                                <div class="admin-kpi__label">Hoàn tất</div>
                                <div class="admin-kpi__value">
                                    <span class="admin-badge admin-badge--success">
                                        <?= (int)($orderStatusStats['completed'] ?? 0) ?>
                                    </span>
                                </div>
                            </div>
                            <div class="admin-kpi__item">
                                <div class="admin-kpi__label">Hủy</div>
                                <div class="admin-kpi__value">
                                    <span class="admin-badge admin-badge--danger">
                                        <?= (int)($orderStatusStats['cancelled'] ?? 0) ?>
                                    </span>
                                </div>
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
                <div class="admin-card__title">Sản phẩm bán chạy</div>
                <div class="admin-card__actions">
                    <a class="btn btn-primary admin-btn admin-btn--primary" href="/admin/products">Xem tất cả</a>
                </div>
            </div>

            <div class="admin-card__body">
                <div class="table-responsive admin-table">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th style="width: 70px;">#</th>
                                <th>Sản phẩm</th>
                                <th style="width: 180px;">Giá hiển thị</th>
                                <th style="width: 160px;">Lượt mua</th>
                                <th style="width: 160px;">Đã bán</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($topSellingProducts)): ?>
                                <?php foreach ($topSellingProducts as $index => $product): ?>
                                    <?php
                                    $displayPrice = (
                                        !empty($product['price_sale'])
                                        && (float)$product['price_sale'] > 0
                                        && (float)$product['price_sale'] < (float)$product['price_original']
                                    )
                                        ? (float)$product['price_sale']
                                        : (float)($product['price_original'] ?? 0);

                                    $thumbnail = !empty($product['thumbnail'])
                                        ? $product['thumbnail']
                                        : '/assets/image/product/default.jpg';
                                    ?>
                                    <tr>
                                        <td>
                                            <strong><?= $index + 1 ?></strong>
                                        </td>

                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                <img
                                                    src="<?= htmlspecialchars($thumbnail) ?>"
                                                    alt="<?= htmlspecialchars($product['name'] ?? '') ?>"
                                                    style="width: 56px; height: 56px; object-fit: cover; border-radius: 12px;" />
                                                <div>
                                                    <div class="fw-semibold">
                                                        <?= htmlspecialchars($product['name'] ?? '') ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <?= number_format($displayPrice, 0, ',', '.') ?>đ
                                        </td>

                                        <td>
                                            <span class="badge text-bg-primary">
                                                <?= number_format((int)($product['total_orders'] ?? 0)) ?> đơn
                                            </span>
                                        </td>

                                        <td>
                                            <span class="badge text-bg-success">
                                                <?= number_format((int)($product['total_quantity_sold'] ?? 0)) ?> sản phẩm
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">
                                        Chưa có dữ liệu bán hàng.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const revenueLabels = <?= json_encode($revenueLabels, JSON_UNESCAPED_UNICODE) ?>;
    const revenueValues = <?= json_encode($revenueValues) ?>;
    const orderCounts = <?= json_encode($orderCounts) ?>;

    const revenueChartEl = document.getElementById('revenueChart');

    if (revenueChartEl) {
        new Chart(revenueChartEl, {
            data: {
                labels: revenueLabels,
                datasets: [{
                        type: 'bar',
                        label: 'Doanh thu',
                        data: revenueValues,
                        borderWidth: 1,
                        borderRadius: 8,
                        yAxisID: 'y'
                    },
                    {
                        type: 'line',
                        label: 'Số đơn',
                        data: orderCounts,
                        tension: 0.35,
                        yAxisID: 'y1'
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                if (context.dataset.label === 'Doanh thu') {
                                    return 'Doanh thu: ' + Number(context.raw).toLocaleString('vi-VN') + 'đ';
                                }
                                return 'Số đơn: ' + Number(context.raw).toLocaleString('vi-VN');
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        position: 'left',
                        ticks: {
                            callback: function(value) {
                                return Number(value).toLocaleString('vi-VN') + 'đ';
                            }
                        }
                    },
                    y1: {
                        beginAtZero: true,
                        position: 'right',
                        grid: {
                            drawOnChartArea: false
                        }
                    }
                }
            }
        });
    }
</script>