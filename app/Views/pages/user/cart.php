<?php
$cart = $data['cart'] ?? [];
$cartItems = $data['cartItems'] ?? [];
$summary = $data['summary'] ?? [];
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
            <!-- Cart list -->
            <div class="col-12 col-lg-9">
                <div class="cart__panel">
                    <div class="cart-toolbar">
                        <label class="cart-toolbar__check">
                            <input type="checkbox" class="cart-toolbar__check-all" id="cartCheckAll">
                            <span>Chọn tất cả</span>
                        </label>

                        <div class="cart-toolbar__actions">
                            <button type="button" class="btn btn-outline-secondary cart-toolbar__btn" id="cartRemoveSelected" disabled>
                                Xóa mục đã chọn
                            </button>

                            <button type="button" class="btn btn-danger cart-toolbar__btn" id="cartCheckoutSelected" disabled>
                                Đặt hàng mục đã chọn
                            </button>
                        </div>
                    </div>

                    <div class="cart__list">
                        <?php if (empty($cartItems)): ?>
                            <div class="cart-empty">
                                <p class="cart-empty__text mb-0">Giỏ hàng của bạn đang trống.</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($cartItems as $item): ?>
                                <div class="cart-item" data-cart-item-id="<?= (int)($item['id']) ?>">
                                    <div class="cart-item__check">
                                        <input type="checkbox" class="cart-item__checkbox" value="<?= (int)($item['id'] ?? 0) ?>" data-line-total="<?= (int)($item['line_total'] ?? 0) ?>">
                                    </div>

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

                                            <button class="cart-item__remove" type="button">
                                                <i class="bi bi-x-lg"></i>
                                            </button>
                                        </div>

                                        <div class="cart-item__meta">
                                            <div class="cart-item__price">
                                                Đơn giá <?= number_format((int)($item['unit_price'] ?? 0), 0, ',', '.') . 'đ' ?>
                                            </div>
                                            <div class="cart-item__line-total" data-line-total>
                                                Thành tiền: <?= number_format((int)($item['line_total'] ?? 0), 0, ',', '.') . 'đ' ?>
                                            </div>
                                        </div>

                                        <div class="cart-item__controls">
                                            <div class="qty">
                                                <button class="qty__btn qty__btn--minus" type="button">−</button>
                                                <input class="qty__input" type="text" value="<?= (int)($item['quantity'] ?? 1) ?>">
                                                <button class="qty__btn qty__btn--plus" type="button">+</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>

                    <div class="cart__notice">
                        Chỉ các sản phẩm được chọn và còn khả dụng mới có thể đưa vào đơn hàng.
                    </div>
                    <form method="POST" action="/cart/remove-selected" id="cartRemoveSelectedForm" class="d-none">
                        <input type="hidden" name="_csrf" value="<?= htmlspecialchars(\App\Core\Csrf::token('cart')) ?>">
                        <div id="cartRemoveSelectedInputs"></div>
                    </form>
                </div>
            </div>

            <!-- Summary -->
            <div class="col-12 col-lg-3">
                <div class="cart-summary">
                    <h3 class="cart-summary__title">Tính tiền</h3>

                    <div class="cart-summary__rows">
                        <div class="cart-summary__row">
                            <span class="cart-summary__label">Đã chọn:</span>
                            <span class="cart-summary__value" id="cartSelectedCount">0 sản phẩm</span>
                        </div>

                        <div class="cart-summary__row">
                            <span class="cart-summary__label">Tạm tính:</span>
                            <span class="cart-summary__value" id="cartSelectedSubtotal">0đ</span>
                        </div>

                        <div class="divider divider--mx-5"></div>

                        <div class="cart-summary__row cart-summary__row--total">
                            <span class="cart-summary__label">Tổng cộng:</span>
                            <span class="cart-summary__value" id="cartSelectedTotal">0đ</span>
                        </div>
                    </div>

                    <div class="cart-summary__actions">
                        <button type="button" class="cart-summary__checkout btn btn-danger" id="cartCheckoutSummary" disabled>
                            Đặt hàng mục đã chọn
                        </button>
                    </div>

                    <p class="cart-summary__note mb-0">
                        Chỉ các sản phẩm được chọn mới được đưa vào đơn hàng.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    window.CART_CONFIG = {
        csrfToken: '<?= htmlspecialchars(\App\Core\Csrf::token("cart")) ?>'
    };
</script>