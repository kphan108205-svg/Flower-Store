<?php
$productId = (int)($data['id'] ?? 0);
$productName = $data['name'] ?? '';
$productSlug = $data['slug'] ?? '';
$productThumbnail = $data['thumbnail'] ?? '';
$priceOriginal = (float)($data['price_original'] ?? 0);
$priceSale = (float)($data['price_sale'] ?? 0);

$hasDiscount = $priceOriginal > $priceSale && $priceSale > 0;
$discountPercent = $hasDiscount ? (int)round((($priceOriginal - $priceSale) / $priceOriginal) * 100) : 0;
?>
<article class="product">
    <div class="product__card card h-100">
        <div class="product__ribbon">
            <?php if ($hasDiscount): ?>
                <span>-<?= $discountPercent ?>%</span>
            <?php endif; ?>
        </div>

        <a class="product__thumb" href="/products/product-detail?slug=<?= urlencode($productSlug) ?>">
            <img class="product__img img-fluid" src="<?= htmlspecialchars($productThumbnail) ?>" alt="<?= htmlspecialchars($productName) ?>" />
        </a>

        <div class="product__body card-body d-flex flex-column">
            <h3 class="product__name">
                <a class="product__link" href="/products/product-detail?slug=<?= urlencode($productSlug) ?>">
                    <?= htmlspecialchars($productName) ?>
                </a>
            </h3>

            <div class="product__price">
                <?php if ($hasDiscount): ?>
                    <span class="product__old">
                        <del><?= number_format($priceOriginal, 0, ',', '.') ?>đ</del>
                    </span>
                    <span class="product__new">
                        <?= number_format($priceSale, 0, ',', '.') ?>đ
                    </span>
                <?php else: ?>
                    <span class="product__new">
                        <?= number_format($priceOriginal, 0, ',', '.') ?>đ
                    </span>
                <?php endif; ?>
            </div>

            <div class="product__actions ">
                <form method="POST" action="/cart/add" class="m-0">
                    <input type="hidden" name="_csrf" value="<?= \App\Core\Csrf::token('cart') ?>">
                    <input type="hidden" name="product_signature" value="<?= \App\Core\Signer::signProductId($productId) ?>">
                    <input type="hidden" name="product_id" value="<?= $productId ?>">
                    <input type="hidden" name="quantity" value="1">

                    <button type="submit" class="btn btn-danger product__btn product__btn--add">
                        <i class="fa-solid fa-cart-shopping me-1"></i> Thêm vào giỏ
                    </button>
                </form>
                <a class="btn btn-outline-secondary product__btn product__btn--view" href="/products/product-detail?slug=<?= urlencode($productSlug) ?>">
                    Xem chi tiết
                </a>
            </div>
        </div>
    </div>
</article>