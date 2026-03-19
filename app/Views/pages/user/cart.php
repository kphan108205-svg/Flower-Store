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
                        </div>
                    </div>

                    <div class="cart__list">
                        <?php if (empty($cartItems)): ?>
                            <div class="cart-empty">
                                <p class="cart-empty__text mb-0">Giỏ hàng của bạn đang trống.</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($cartItems as $item):
                                $isValid = (bool)($item['is_valid'] ?? true);
                                $warning = $item['warning_text'] ?? '';
                                $maxQty  = (int)($item['max_quantity'] ?? 0)
                            ?>
                                <div class="cart-item <?= !$isValid ? 'cart-item--invalid' : '' ?>" data-cart-item-id="<?= (int)($item['id']) ?>">
                                    <div class="cart-item__check">
                                        <input type="checkbox" class="cart-item__checkbox" value="<?= (int)($item['id'] ?? 0) ?>" data-line-total="<?= (int)($item['line_total'] ?? 0) ?>" <?= !$isValid ? 'disabled' : '' ?>>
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
                                        </div>

                                        <div class="cart-item__meta">
                                            <div class="cart-item__price">
                                                Đơn giá <?= number_format((int)($item['unit_price'] ?? 0), 0, ',', '.') . 'đ' ?>
                                            </div>
                                            <div class="cart-item__line-total" data-line-total-text>
                                                Thành tiền: <?= number_format((int)($item['line_total'] ?? 0), 0, ',', '.') . 'đ' ?>
                                            </div>
                                        </div>

                                        <div class="cart-item__controls">
                                            <div class="qty">
                                                <button class="qty__btn qty__btn--minus" type="button" <?= !$isValid ? 'disabled' : '' ?>>−</button>
                                                <input class="qty__input" type="text" value="<?= (int)($item['quantity'] ?? 1) ?>">
                                                <button class="qty__btn qty__btn--plus" type="button" <?= (!$isValid || $item['quantity'] >= $maxQty) ? 'disabled' : '' ?>>+</button>
                                            </div>
                                        </div>
                                        <?php if (!$isValid && !empty($warning)): ?>
                                            <div class="cart-item__warning text-danger mt-2">
                                                <?= htmlspecialchars($warning) ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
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
                        <form action="/order/prepare" method="POST" id="cartCheckoutForm" class="d-none">
                            <input type="hidden" name="_csrf" value="<?= htmlspecialchars(\App\Core\Csrf::token('cart')) ?>">
                            <div id="cartCheckoutInputs"></div>
                        </form>
                    </div>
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