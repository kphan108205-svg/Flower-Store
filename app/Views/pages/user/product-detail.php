<?php
$product = $data['product'] ?? null;
$productId = (int)($product['id'] ?? 0);
$productName = $product['name'] ?? '';
$productSlug = $product['slug'] ?? '';
$productThumbnail = $product['thumbnail'] ?? '';
$productImages = $product['images'] ?? [];
$priceOriginal = (float)($product['price_original'] ?? 0);
$priceSale = (float)($product['price_sale'] ?? 0);
$description = $product['description'] ?? '';
$hasDiscount = $priceOriginal > $priceSale && $priceSale > 0;

$comments = $data['comments'] ?? [];
$isLoggedIn = $data['isLoggedIn'] ?? false;

function renderProductDescription(string $description): string
{
    $lines = preg_split('/\r\n|\r|\n/', trim($description));
    $html = '';
    $listItems = [];

    foreach ($lines as $line) {
        $line = trim($line);

        if ($line === '')
            continue;

        $escapedLine = htmlspecialchars($line);

        if (preg_match('/^.+:\s*.+$/u', $line)) {
            $listItems[] = '<li class="product-desc__item">' . $escapedLine . '</li>';
            continue;
        }

        if (!empty($listItems)) {
            $html .= '<ul class="product-desc__list">' . implode('', $listItems) . '</ul>';
            $listItems = [];
        }

        $html .= '<p class="product-desc__text">' . $escapedLine . '</p>';
    }

    if (!empty($listItems))
        $html .= '<ul class="product-desc__list">' . implode('', $listItems) . '</ul>';

    return $html;
}
?>
<div class="container">
    <nav class="main__breadcrumb" aria-label="breadcrumb">
        <ol class="breadcrumb mb-3">
            <li class="breadcrumb-item">
                <a class="breadcrumb__link" href="/">Trang chủ</a>
            </li>
            <li class="breadcrumb-item">
                <a class="breadcrumb__link" href="/products">Sản phẩm</a>
            </li>
            <li class="breadcrumb-item">
                <a class="breadcrumb__link" href="/products/product-detail?slug=<?= urlencode($productSlug) ?>">
                    <?= htmlspecialchars($productName) ?>
                </a>
            </li>
        </ol>
    </nav>

    <div class="product-detail">
        <div class="row gx-4 gy-4">
            <!-- Gallery -->
            <div class="col-12 col-lg-5">
                <div class="product-gallery">
                    <div class="product-gallery__main swiper main-slider">
                        <div class="swiper-wrapper">
                            <?php foreach ($productImages as $index => $image): ?>
                                <div class="swiper-slide">
                                    <img class="product-gallery__img" src="<?= htmlspecialchars($image ?? '') ?>" alt="<?= htmlspecialchars($productName . '-' . ($index + 1)) ?>" />
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="product-gallery__thumbs swiper thumb-slider">
                        <div class="swiper-wrapper">
                            <?php foreach ($productImages as $index => $image): ?>
                                <div class="product-gallery__thumb-slide swiper-slide">
                                    <img class="product-gallery__thumb-img" src="<?= htmlspecialchars($image ?? '') ?>" alt="<?= htmlspecialchars($productName . '-' . ($index + 1)) ?>" />
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Summary -->
            <div class="col-12 col-lg-7">
                <div class="product-summary">
                    <div class="product-summary__header">
                        <h1 class="product-summary__title"><?= htmlspecialchars($productName) ?></h1>

                        <div class="product-summary__price">
                            <?php if ($hasDiscount): ?>
                                <span class="product-summary__old-price">
                                    <del><?= number_format($priceOriginal, 0, ',', '.') ?>đ</del>
                                </span>
                                <span class="product-summary__new-price">
                                    <?= number_format($priceSale, 0, ',', '.') ?>đ
                                </span>
                            <?php else: ?>
                                <span class="product-summary__new-price">
                                    <?= number_format($priceOriginal, 0, ',', '.') ?>đ
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="divider"></div>

                    <div class="product-desc">
                        <h2 class="product-desc__title">Mô tả sản phẩm</h2>

                        <?= renderProductDescription($description) ?>

                        <p class="product-summary__note product-summary__note--disclaimer">
                            <i>Sản phẩm thực nhận có thể khác hình đại diện (tính thủ công & tính chất tự nhiên của hàng nông nghiệp).</i>
                        </p>
                    </div>

                    <div class="divider"></div>

                    <div class="product-summary__actions">
                        <form method="POST" action="/cart/add" class="m-0">
                            <input type="hidden" name="_csrf" value="<?= \App\Core\Csrf::token('cart') ?>">
                            <input type="hidden" name="product_signature" value="<?= \App\Core\Signer::signProductId($productId) ?>">
                            <input type="hidden" name="product_id" value="<?= $productId ?>">
                            <input type="hidden" name="quantity" value="1">

                            <button type="submit" class="btn btn-outline-warning product-summary__btn product-summary__btn--cart">
                                Thêm vào giỏ hàng
                            </button>
                        </form>
                        <button type="button" class="btn btn-danger product-summary__btn product-summary__btn--buy">
                            Mua ngay
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Comments -->
    <div class="product-comments mt-5">
        <div class="product-comments__header">
            <h2 class="product-comments__title">Bình luận</h2>
        </div>

        <?php if ($isLoggedIn): ?>
            <div class="product-comments__form">
                <form class="comment-form" method="POST" action="/products/product-comment">
                    <input type="hidden" name="_csrf" value="<?= \App\Core\Csrf::token('comments') ?>">
                    <input type="hidden" name="product_id" value="<?= $productId ?>">
                    <input type="hidden" name="slug" value="<?= $productSlug ?>">
                    <textarea name="content" class="form-control comment-form__textarea" rows="2" placeholder="Nhập bình luận của bạn..." required></textarea>
                    <div class="comment-form__actions">
                        <button type="submit" class="btn btn-danger comment-form__btn">
                            Gửi
                        </button>
                    </div>
                </form>
            </div>
        <?php else: ?>
            <div class="product-comments__login-required">
                <p class="product-comments__login-text mb-2">
                    Bạn cần <span style="color: var(--text-color-danger)">đăng nhập</span> để bình luận.
                </p>
                <a href="/login" class="btn btn-outline-dark btn-sm product-comments__login-btn">
                    Đăng nhập
                </a>
            </div>
        <?php endif; ?>

        <div class="product-comments__list">
            <?php if (empty($comments)): ?>
                <div class="alert text-center mb-0">
                    Chưa có bình luận nào cho sản phẩm này.
                </div>
            <?php else: ?>
                <?php foreach ($comments as $comment): ?>
                    <article class="comment">
                        <div class="comment__info">
                            <img src="<?= htmlspecialchars($comment['avatar'] ?? '') ?>" alt="<?= htmlspecialchars($comment['full_name'] ?? 'User') ?>">
                            <div class="comment__author">
                                <?= htmlspecialchars($comment['full_name'] ?? 'Người dùng') ?>
                            </div>
                            <span style="font-size: 1.2rem; font-style: italic; color: var(--text-color-muted); margin-left: 12px"><?= htmlspecialchars($comment['created_at']) ?></span>
                        </div>
                        <div class="comment__body">
                            <div class="comment__content">
                                <?= nl2br(htmlspecialchars($comment['content'] ?? '')) ?>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>