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
                        <div class="admin-stat__value">128</div>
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
                        <div class="admin-stat__value">1,024</div>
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
                        <div class="admin-stat__value">86,500,000đ</div>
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
                        <div class="admin-stat__value">3,892</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="admin-section">
        <div class="row g-3">
            <div class="col-12 col-xl-8">
                <div class="admin-card">
                    <div class="admin-card__header">
                        <div class="admin-card__title">Doanh thu theo thời gian</div>
                    </div>
                    <div class="admin-card__body">
                        <div class="admin-chart">
                            <div class="admin-chart__inner">
                                <div class="admin-chart__title">[ Chart Placeholder ]</div>
                                <div class="admin-chart__desc">Sẽ thay bằng chart lib sau (Chart.js / ApexCharts...)</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-xl-4">
                <div class="admin-card">
                    <div class="admin-card__header">
                        <div class="admin-card__title">Tình trạng đơn hàng</div>
                    </div>
                    <div class="admin-card__body">
                        <div class="admin-kpi">
                            <div class="admin-kpi__item">
                                <div class="admin-kpi__label">Chờ xử lý</div>
                                <div class="admin-kpi__value"><span class="admin-badge admin-badge--warning">32</span></div>
                            </div>
                            <div class="admin-kpi__item">
                                <div class="admin-kpi__label">Đang giao</div>
                                <div class="admin-kpi__value"><span class="admin-badge admin-badge--info">18</span></div>
                            </div>
                            <div class="admin-kpi__item">
                                <div class="admin-kpi__label">Hoàn tất</div>
                                <div class="admin-kpi__value"><span class="admin-badge admin-badge--success">74</span></div>
                            </div>
                            <div class="admin-kpi__item">
                                <div class="admin-kpi__label">Hủy</div>
                                <div class="admin-kpi__value"><span class="admin-badge admin-badge--danger">6</span></div>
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
                <div class="admin-card__title">Đơn hàng gần đây</div>
                <div class="admin-card__actions">
                    <a class="btn btn-primary admin-btn admin-btn--primary" href="admin-orders.html">Xem tất cả</a>
                </div>
            </div>

            <div class="admin-card__body">
                <div class="table-responsive admin-table">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Mã đơn</th>
                                <th>Khách</th>
                                <th>Ngày</th>
                                <th>Tổng tiền</th>
                                <th>Trạng thái</th>
                                <th class="text-end">Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>#FC-24018</td>
                                <td>Nguyễn Văn A</td>
                                <td>12/02/2026</td>
                                <td>520,000đ</td>
                                <td><span class="admin-badge admin-badge--warning">Chờ xử lý</span></td>
                                <td class="text-end">
                                    <a class="btn btn-sm btn-outline-secondary admin-btn admin-btn--ghost" href="admin-order-detail.html">Xem</a>
                                </td>
                            </tr>
                            <tr>
                                <td>#FC-24017</td>
                                <td>Trần Thị B</td>
                                <td>12/02/2026</td>
                                <td>1,120,000đ</td>
                                <td><span class="admin-badge admin-badge--info">Đang giao</span></td>
                                <td class="text-end">
                                    <a class="btn btn-sm btn-outline-secondary admin-btn admin-btn--ghost" href="admin-order-detail.html">Xem</a>
                                </td>
                            </tr>
                            <tr>
                                <td>#FC-24016</td>
                                <td>Lê Minh C</td>
                                <td>11/02/2026</td>
                                <td>760,000đ</td>
                                <td><span class="admin-badge admin-badge--success">Hoàn tất</span></td>
                                <td class="text-end">
                                    <a class="btn btn-sm btn-outline-secondary admin-btn admin-btn--ghost" href="admin-order-detail.html">Xem</a>
                                </td>
                            </tr>
                            <tr>
                                <td>#FC-24015</td>
                                <td>Phạm D</td>
                                <td>11/02/2026</td>
                                <td>340,000đ</td>
                                <td><span class="admin-badge admin-badge--danger">Hủy</span></td>
                                <td class="text-end">
                                    <a class="btn btn-sm btn-outline-secondary admin-btn admin-btn--ghost" href="admin-order-detail.html">Xem</a>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>