<?php

use App\Core\View;

$featuredProducts = $data['featuredProducts'] ?? [];
$saleProducts = $data['saleProducts'] ?? [];
$homeReviews = $data['homeReviews'] ?? [];
$reviewChunks = array_chunk($homeReviews, 2);
?>
<!-- Hero -->
<section class="hero">
    <div class="container">
        <div class="hero-carousel">
            <div id="carousel" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-indicators">
                    <button type="button" data-bs-target="#carousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                    <button type="button" data-bs-target="#carousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
                    <button type="button" data-bs-target="#carousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
                </div>
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="/assets/images/carousel/slide1.webp" class="d-block w-100" alt="...">
                    </div>
                    <div class="carousel-item">
                        <img src="/assets/images/carousel/slide2.webp" class="d-block w-100" alt="...">
                    </div>
                    <div class="carousel-item">
                        <img src="/assets/images/carousel/slide3.webp" class="d-block w-100" alt="...">
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>

        <!-- USP -->
        <div class="usp">
            <div class="row">
                <div class="col-12 col-md-6 col-lg-3 mb-3 mb-lg-0">
                    <div class="usp__item card h-100">
                        <div class="card-body usp__body">
                            <div class="usp__icon"><i class="bi bi-truck"></i></div>
                            <h3 class="usp__title">GIAO NHANH</h3>
                            <p class="usp__text mb-0">Giao trong 2h nội thành (tuỳ khu vực).</p>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-6 col-lg-3 mb-3 mb-lg-0">
                    <div class="usp__item card h-100">
                        <div class="card-body usp__body">
                            <div class="usp__icon"><i class="bi bi-flower1"></i></div>
                            <h3 class="usp__title">HOA TƯƠI</h3>
                            <p class="usp__text mb-0">Chọn hoa mới mỗi ngày, bó đẹp như ảnh.</p>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-6 col-lg-3 mb-3 mb-lg-0">
                    <div class="usp__item card h-100">
                        <div class="card-body usp__body">
                            <div class="usp__icon"><i class="bi bi-chat-heart"></i></div>
                            <h3 class="usp__title">TƯ VẤN 24/7</h3>
                            <p class="usp__text mb-0">Gợi ý theo dịp, ngân sách, người nhận.</p>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-6 col-lg-3 mb-3 mb-lg-0">
                    <div class="usp__item card h-100">
                        <div class="card-body usp__body">
                            <div class="usp__icon"><i class="bi bi-shield-check"></i></div>
                            <h3 class="usp__title">AN TÂM</h3>
                            <p class="usp__text mb-0">Hỗ trợ đổi/trả nếu không đúng chất lượng.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="feature-mosaic">
    <div class="container">
        <div class="feature-mosaic__grid">
            <div class="feature-mosaic__item feature-mosaic__item--big">
                <img class="feature-mosaic__img" src="/assets/images/banner/home_banner.jpg" alt="Banner 1">
            </div>

            <div class="feature-mosaic__item feature-mosaic__item--top">
                <img class="feature-mosaic__img" src="/assets/images/banner/home_banner1.jpg" alt="Banner 2">
            </div>

            <div class="feature-mosaic__item feature-mosaic__item--bottom-left">
                <img class="feature-mosaic__img" src="/assets/images/banner/home_banner2-1.png" alt="Banner 3">
            </div>

            <div class="feature-mosaic__item feature-mosaic__item--bottom-right">
                <img class="feature-mosaic__img" src="/assets/images/banner/home_banner2-2.png" alt="Banner 4">
            </div>
        </div>
    </div>
</section>

<!-- Products -->
<section class="products">
    <div class="container">
        <div class="section-head">
            <h2 class="section-head__title">SẢN PHẨM NỔI BẬT</h2>
            <p class="section-head__subtitle mb-0">Top mẫu bán chạy • Giao nhanh • Bó đẹp như ảnh</p>
        </div>

        <div class="products__tabs d-flex justify-content-center mb-4">
            <ul class="nav nav-pills products__tab-list" id="productTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active products__tab" id="tab-featured" data-bs-toggle="pill"
                        data-bs-target="#panel-featured" type="button" role="tab">
                        Nổi bật
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link products__tab" id="tab-sale" data-bs-toggle="pill"
                        data-bs-target="#panel-sale" type="button" role="tab">
                        Giảm giá
                    </button>
                </li>
            </ul>
        </div>

        <div class="tab-content">
            <!-- Featured -->
            <div class="tab-pane fade show active" id="panel-featured" role="tabpanel" aria-labelledby="tab-featured">
                <div class="row row-cols-2 row-cols-md-3 row-cols-lg-5">
                    <?php foreach ($featuredProducts as $product): ?>
                        <div class="col mb-4">
                            <?php View::partial('partials.user.product-card', [], $product) ?>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="products__more">
                    <a href="/products" class="btn btn-outline-secondary products__more-btn">
                        Xem tất cả sản phẩm <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>

            <!-- Sale -->
            <div class="tab-pane fade" id="panel-sale" role="tabpanel" aria-labelledby="tab-sale">
                <div class="row row-cols-2 row-cols-md-4 row-cols-lg-5">
                    <?php foreach ($saleProducts as $product): ?>
                        <div class="col mb-4">
                            <?php View::partial('partials.user.product-card', [], $product) ?>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="products__more">
                    <a href="/products" class="btn btn-outline-secondary products__more-btn">
                        Xem toàn bộ khuyến mãi <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Reviews -->
<!-- <section class="reviews">
    <div class="container">
        <div class="section-head text-center mb-4">
            <h2 class="section-head__title">KHÁCH HÀNG NÓI GÌ?</h2>
            <p class="section-head__subtitle mb-0">Đánh giá thật • Dịch vụ thật</p>
        </div>

        <div id="reviewsCarousel" class="carousel slide reviews__carousel" data-bs-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <div class="row g-3">
                        <div class="col-12 col-lg-6">
                            <div class="review card">
                                <div class="card-body review__body">
                                    <p class="review__text">
                                        Hoa rất tươi, bó đẹp đúng giờ. Nhân viên tư vấn cực nhiệt tình. Sẽ ủng hộ tiếp!
                                    </p>
                                    <div class="review__user d-flex align-items-center gap-3">
                                        <img class="review__avatar rounded-circle" src="/assets/image/avatar/avatar.jpg" alt="Avatar" width="48" height="48" />
                                        <div class="review__info">
                                            <div class="review__name">Phan Hoàng Khâm</div>
                                            <div class="review__meta">Đã mua: Garden Style 06</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 col-lg-6">
                            <div class="review card h-100">
                                <div class="card-body review__body">
                                    <p class="review__text">
                                        Hoa thơm, phối màu đẹp. Giá hợp lý so với chất lượng. Giao hàng đúng hẹn.
                                    </p>
                                    <div class="review__user d-flex align-items-center gap-3">
                                        <img class="review__avatar rounded-circle" src="/assets/image/avatar/avatar2.jpg" alt="Avatar" width="48" height="48" />
                                        <div class="review__info">
                                            <div class="review__name">Gigachad</div>
                                            <div class="review__meta">Đã mua: Garden Style 06</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="carousel-item">
                    <div class="row g-3">
                        <div class="col-12 col-lg-6">
                            <div class="review card">
                                <div class="card-body review__body">
                                    <p class="review__text">
                                        Hoa rất tươi, bó đẹp đúng giờ. Nhân viên tư vấn cực nhiệt tình. Sẽ ủng hộ
                                        tiếp!
                                    </p>
                                    <div class="review__user d-flex align-items-center gap-3">
                                        <img class="review__avatar rounded-circle" src="/assets/image/avatar/avatar.jpg" alt="Avatar" width="48" height="48" />
                                        <div class="review__info">
                                            <div class="review__name">Phan Hoàng Khâm</div>
                                            <div class="review__meta">Đã mua: Garden Style 06</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 col-lg-6">
                            <div class="review card h-100">
                                <div class="card-body review__body">
                                    <p class="review__text">
                                        Hoa thơm, phối màu đẹp. Giá hợp lý so với chất lượng. Giao hàng đúng hẹn.
                                    </p>
                                    <div class="review__user d-flex align-items-center gap-3">
                                        <img class="review__avatar rounded-circle" src="/assets/image/avatar/avatar2.jpg" alt="Avatar" width="48" height="48" />
                                        <div class="review__info">
                                            <div class="review__name">Gigachad</div>
                                            <div class="review__meta">Đã mua: Garden Style 06</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="carousel-item">
                    <div class="row g-3">
                        <div class="col-12 col-lg-6">
                            <div class="review card">
                                <div class="card-body review__body">
                                    <p class="review__text">
                                        Hoa rất tươi, bó đẹp đúng giờ. Nhân viên tư vấn cực nhiệt tình. Sẽ ủng hộ
                                        tiếp!
                                    </p>
                                    <div class="review__user d-flex align-items-center gap-3">
                                        <img class="review__avatar rounded-circle" src="/assets/image/avatar/avatar.jpg" alt="Avatar" width="48" height="48" />
                                        <div class="review__info">
                                            <div class="review__name">Phan Hoàng Khâm</div>
                                            <div class="review__meta">Đã mua: Garden Style 06</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 col-lg-6">
                            <div class="review card h-100">
                                <div class="card-body review__body">
                                    <p class="review__text">
                                        Hoa thơm, phối màu đẹp. Giá hợp lý so với chất lượng. Giao hàng đúng hẹn.
                                    </p>
                                    <div class="review__user d-flex align-items-center gap-3">
                                        <img class="review__avatar rounded-circle" src="/assets/image/avatar/avatar2.jpg" alt="Avatar" width="48" height="48" />
                                        <div class="review__info">
                                            <div class="review__name">Gigachad</div>
                                            <div class="review__meta">Đã mua: Garden Style 06</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <button class="carousel-control-prev reviews__control" type="button" data-bs-target="#reviewsCarousel"
                data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next reviews__control" type="button" data-bs-target="#reviewsCarousel"
                data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>
</section> -->

<section class="reviews">
    <div class="container">
        <div class="section-head text-center mb-4">
            <h2 class="section-head__title">KHÁCH HÀNG NÓI GÌ?</h2>
            <p class="section-head__subtitle mb-0">Đánh giá thật • Dịch vụ thật</p>
        </div>

        <?php if (!empty($reviewChunks)): ?>
            <div id="reviewsCarousel" class="carousel slide reviews__carousel" data-bs-ride="carousel">
                <div class="carousel-inner">
                    <?php foreach ($reviewChunks as $chunkIndex => $reviewGroup): ?>
                        <div class="carousel-item <?= $chunkIndex === 0 ? 'active' : '' ?>">
                            <div class="row g-3">
                                <?php foreach ($reviewGroup as $review): ?>
                                    <?php
                                        $defaultAvatar = "https://ui-avatars.com/api/?name=" . urlencode($review['user_name'] ?? 'U') . "&background=random&color=fff";
                                        $displayAvatar = !empty($profileData['avatar']) ? $review['user_avatar'] : $defaultAvatar;
                                    ?>
                                    <div class="col-12 col-lg-6">
                                        <div class="review card h-100">
                                            <div class="card-body review__body">
                                                <p class="review__text">
                                                    <?= htmlspecialchars($review['content'] ?? '') ?>
                                                </p>

                                                <div class="review__user d-flex align-items-center gap-3">
                                                    <img class="review__avatar rounded-circle" src="<?= !empty($review['user_avatar']) ? htmlspecialchars($review['user_avatar']) : $displayAvatar ?>" alt="Avatar" width="48" height="48" />

                                                    <div class="review__info">
                                                        <div class="review__name">
                                                            <?= htmlspecialchars($review['user_name'] ?? 'Khách hàng') ?>
                                                        </div>
                                                        <div class="review__meta">
                                                            Đã mua: <?= htmlspecialchars($review['product_name'] ?? 'Sản phẩm') ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>

                                <?php if (count($reviewGroup) === 1): ?>
                                    <div class="col-12 col-lg-6"></div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <?php if (count($reviewChunks) > 1): ?>
                    <button class="carousel-control-prev reviews__control" type="button" data-bs-target="#reviewsCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>

                    <button class="carousel-control-next reviews__control" type="button" data-bs-target="#reviewsCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="reviews__empty text-center">
                <p class="mb-0">Chưa có đánh giá nào hiển thị.</p>
            </div>
        <?php endif; ?>
    </div>
</section>