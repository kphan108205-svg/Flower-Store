<?php
$cart = $data['cart'];
$cartItems = $data['items'];
$summary = $data['summary'];
?>
<div class="container">
    <nav class="main__breadcrumb" aria-label="breadcrumb">
        <ol class="breadcrumb mb-3">
            <li class="breadcrumb-item">
                <a class="breadcrumb__link" href="/">Trang chủ</a>
            </li>
            <li class="breadcrumb-item">
                <a class="breadcrumb__link" href="/cart">Giỏ hàng</a>
            </li>
        </ol>
    </nav>

    <div class="cart">
        <div class="row g-4">
            <!-- Cart items -->
            <div class="col-12 col-lg-9">
                <div class="cart__list">
                    <?php if (empty($cart)): ?>
                        <div class="cart-empty">
                            <p class="cart-empty__text mb-0">Giỏ hàng của bạn đang trống.</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($cartItems as $item): ?>
                            <div class="cart-item">
                                <div class="cart-item__thumb">
                                    <img src="<?= htmlspecialchars($item['thumbnail'] ?? '') ?>" alt="<?= htmlspecialchars($item['name'] ?? '') ?>">
                                </div>

                                <div class="cart-item__body">
                                    <div class="cart-item__top">
                                        <h2 class="cart-item__name">
                                            <a href="/products/product-detail?slug=<?= urlencode($item['slug'] ?? '') ?>" class="cart-item__link">
                                                <?= htmlspecialchars($item['name'] ?? '') ?>
                                            </a>
                                        </h2>

                                        <button class="cart-item__remove" type="button" aria-label="Xóa">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    </div>

                                    <div class="cart-item__meta">
                                        <div class="cart-item__price">
                                            <?= number_format((float)($item['unit_price'] ?? 0), 0, ',', '.') . 'đ' ?>
                                        </div>
                                    </div>

                                    <div class="cart-item__controls">
                                        <div class="qty">
                                            <button class="qty__btn qty__btn--minus" type="button">−</button>
                                            <input class="qty__input" type="number" min="1" value="<?= (int)($item['quantity'] ?? 1) ?>">
                                            <button class="qty__btn qty__btn--plus" type="button">+</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Summary -->
            <div class="col-12 col-lg-3">
                <div class="cart-summary">
                    <h3 class="cart-summary__title">Tính tiền</h3>

                    <div class="cart-summary__rows">
                        <div class="cart-summary__row cart-summary__row--total">
                            <span class="cart-summary__label">Tổng cộng:</span>
                            <span class="cart-summary__value" data-total>
                                <?= number_format((float)($summary['total'] ?? 0), 0, ',', '.') . 'đ' ?>
                            </span>
                        </div>
                    </div>

                    <a href="order.html" class="cart-summary__checkout btn btn-danger">
                        Đặt hàng
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>