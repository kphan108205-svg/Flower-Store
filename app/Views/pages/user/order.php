<?php
$oderItems = $data['orderItems'] ?? [];
$summary = $data['summary'] ?? ['total' => 0];
?>
<div class="container">
    <!-- Breadcrumb -->
    <nav class="main__breadcrumb" aria-label="breadcrumb">
        <ol class="breadcrumb mb-3">
            <li class="breadcrumb-item">
                <a class="breadcrumb__link" href="/">Trang chủ</a>
            </li>
            <li class="breadcrumb-item">
                <a class="breadcrumb__link" href="/cart">Giỏ hàng</a>
            </li>
            <li class="breadcrumb-item">
                <a class="breadcrumb__link" href="/order">Đặt hàng</a>
            </li>
        </ol>
    </nav>

    <div class="order">
        <div class="row g-4">
            <!-- Buyer info -->
            <div class="col-12 col-lg-8">
                <div class="order__panel">
                    <div class="order__header">
                        <h1 class="order__title">Thông tin người mua</h1>
                    </div>

                    <form class="order-form" action="/order/place" method="POST">
                        <input type="hidden" name="_csrf" value="<?= htmlspecialchars(\App\Core\Csrf::token('order')) ?>">
                        <!-- Họ và tên -->
                        <div class="row g-3 align-items-center mt-1 mb-4">
                            <div class="col-12 col-md-3">
                                <label class="order-form__label col-form-label" for="buyerName">
                                    <span class="order-form__required">*</span> Họ và tên:
                                </label>
                            </div>
                            <div class="col-12 col-md-9">
                                <input class="order-form__input form-control" id="buyerName" name="buyer_name" type="text" placeholder="Nhập họ và tên" required>
                                <div class="order-form__error">Vui lòng nhập họ và tên</div>
                            </div>
                        </div>

                        <!-- Điện thoại -->
                        <div class="row g-3 align-items-center mt-1 mb-4">
                            <div class="col-12 col-md-3">
                                <label class="order-form__label col-form-label" for="buyerPhone">
                                    <span class="order-form__required">*</span> Điện thoại:
                                </label>
                            </div>
                            <div class="col-12 col-md-9">
                                <input class="order-form__input form-control" id="buyerPhone" name="buyer_phone" type="tel" placeholder="Nhập số điện thoại" required>
                                <div class="order-form__error">Vui lòng nhập số điện thoại</div>
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="row g-3 align-items-center mt-1 mb-4">
                            <div class="col-12 col-md-3">
                                <label class="order-form__label col-form-label" for="buyerEmail">
                                    <span class="order-form__required">*</span> Email:
                                </label>
                            </div>
                            <div class="col-12 col-md-9">
                                <input class="order-form__input form-control" id="buyerEmail" name="buyer_email" type="email" placeholder="example@gmail.com" required>
                                <div class="order-form__error">Vui lòng nhập email</div>
                            </div>
                        </div>

                        <!-- Địa chỉ -->
                        <div class="row g-3 align-items-center mt-1 mb-4">
                            <div class="col-12 col-md-3">
                                <label class="order-form__label col-form-label" for="buyerAddress">
                                    <span class="order-form__required">*</span> Địa chỉ:
                                </label>
                            </div>
                            <div class="col-12 col-md-9">
                                <input class="order-form__input form-control" id="buyerAddress" name="buyer_address" type="text" placeholder="Số nhà, đường, phường/xã, quận/huyện..." required>
                                <div class="order-form__error">Vui lòng nhập địa chỉ nhận hàng</div>
                            </div>
                        </div>

                        <!-- Ghi chú -->
                        <div class="row g-3 align-items-start mt-1 mb-4">
                            <div class="col-12 col-md-3">
                                <label class="order-form__label col-form-label" for="buyerNote">
                                    Ghi chú:
                                </label>
                            </div>
                            <div class="col-12 col-md-9">
                                <textarea class="order-form__input form-control" id="buyerNote" name="note" rows="4" placeholder="Nhập ghi chú cho đơn hàng (nếu có)"></textarea>
                            </div>
                        </div>

                        <!-- Phương thức thanh toán -->
                        <div class="row g-3 align-items-start mt-1 mb-4">
                            <div class="col-12 col-md-3">
                                <label class="order-form__label col-form-label">
                                    <span class="order-form__required">*</span> Thanh toán:
                                </label>
                            </div>
                            <div class="col-12 col-md-9">
                                <div class="order-form__radio-list">
                                    <label class="order-form__radio">
                                        <input type="radio" name="payment_method" value="cod" checked>
                                        <span>Thanh toán khi nhận hàng (COD)</span>
                                    </label>

                                    <label class="order-form__radio">
                                        <input type="radio" name="payment_method" value="banking">
                                        <span>Chuyển khoản ngân hàng</span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="order-form__actions mt-4">
                            <button class="order-form__submit btn" type="submit">
                                Đặt hàng
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Order summary -->
            <div class="col-12 col-lg-4">
                <div class="order-summary">
                    <div class="order-summary__header">
                        <h2 class="order-summary__title">Sản phẩm đã chọn</h2>
                    </div>

                    <div class="order-summary__list">
                        <?php foreach ($oderItems as $item): ?>
                            <div class="order-summary__item">
                                <img class="order-summary__thumb" src="<?= htmlspecialchars($item['thumbnail'] ?? '') ?>" alt="<?= htmlspecialchars($item['name'] ?? '') ?>">
                                <div class="order-summary__info">
                                    <div class="order-summary__name">
                                        <?= htmlspecialchars($item['name'] ?? '') ?>
                                    </div>
                                    <div class="order-summary__qty">
                                        <?= (int)($item['quantity'] ?? 0) . ' x ' . number_format((int)($item['unit_price'] ?? 0), 0, ',', '.') ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="order-summary__rows">
                        <div class="order-summary__row order-summary__row--total">
                            <span class="order-summary__label">Tổng cộng:</span>
                            <span class="order-summary__value">
                                <?= number_format((int)($summary['total'] ?? 0), 0, ',', '.') ?>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>