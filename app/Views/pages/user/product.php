<?php

use App\Core\View;
use App\Models\Category;

$products = $data['products'] ?? [];
$categories = $data['categories'] ?? [];
$paginator = $data['paginator'] ?? null;
$activePriceRange = $data['activePriceRange'] ?? '';
$activeCategorySlug = $data['activeCategorySlug'] ?? '';

function buildProductFilterUrl(string $categorySlug = '', string $priceRange = ''): string
{
    $params = [];

    if ($categorySlug !== '')
        $params['category'] = $categorySlug;

    if ($priceRange !== '')
        $params['price'] = $priceRange;

    $queryString = http_build_query($params);

    return '/products' . ($queryString !== '' ? '?' . $queryString : '');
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
        </ol>
    </nav>

    <div class="page-header">
        <div class="row g-3">
            <div class="col-12">
                <div class="page-header__heading">
                    <?php if ($activeCategorySlug !== ''): ?>
                        <?php foreach ($products as $product): ?>
                            <?php if ($activeCategorySlug === $product['category_slug']): ?>
                                <h1 class="page-header__title">
                                    <?= htmlspecialchars($product['category_name']);
                                    break; ?>
                                </h1>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <h1 class="page-header__title">Sản phẩm</h1>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="main-content">
        <div class="row g-4">
            <!-- Sidebar -->
            <div class="col-12 col-lg-3">
                <div class="filter">
                    <div class="filter__panel">
                        <!-- Category -->
                        <div class="filter__group">
                            <h3 class="filter__title">Danh mục</h3>
                            <ul class="filter__list">
                                <li class="filter__item">
                                    <a href="/products" class="filter__link <?= $activeCategorySlug === '' ? 'is-active' : '' ?>">
                                        Tất cả
                                    </a>
                                </li>

                                <?php foreach ($categories as $category): ?>
                                    <li class="filter__item">
                                        <a href="<?= htmlspecialchars(buildProductFilterUrl($category['slug'] ?? '', $activePriceRange)) ?>"
                                            class="filter__link <?= $activeCategorySlug === $category['slug'] ? 'is-active' : '' ?>">
                                            <?= htmlspecialchars($category['name'] ?? '')  ?>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>

                        <!-- Price -->
                        <div class="filter__group">
                            <h3 class="filter__title">Khoảng giá</h3>
                            <div class="filter__chips d-flex flex-wrap gap-2">
                                <a
                                    href="<?= htmlspecialchars(buildProductFilterUrl($activeCategorySlug, 'under_300')) ?>"
                                    class="filter__chip <?= $activePriceRange === 'under_300' ? 'is-active' : '' ?>"
                                    role="button">
                                    Dưới 300K
                                </a>

                                <a
                                    href="<?= htmlspecialchars(buildProductFilterUrl($activeCategorySlug, '300_500')) ?>"
                                    class="filter__chip <?= $activePriceRange === '300_500' ? 'is-active' : '' ?>">
                                    300K – 500K
                                </a>

                                <a
                                    href="<?= htmlspecialchars(buildProductFilterUrl($activeCategorySlug, '500_800')) ?>"
                                    class="filter__chip <?= $activePriceRange === '500_800' ? 'is-active' : '' ?>">
                                    500K – 800K
                                </a>

                                <a
                                    href="<?= htmlspecialchars(buildProductFilterUrl($activeCategorySlug, 'over_800')) ?>"
                                    class="filter__chip <?= $activePriceRange === 'over_800' ? 'is-active' : '' ?>">
                                    Trên 800K
                                </a>

                                <a
                                    href="<?= htmlspecialchars(buildProductFilterUrl($activeCategorySlug, '')) ?>"
                                    class="filter__chip <?= $activePriceRange === '' ? 'is-active' : '' ?>">
                                    Tất cả
                                </a>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="filter__actions d-grid gap-2">
                            <a href="/products" class="btn btn-outline-secondary filter__reset">Xóa lọc</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Products -->
            <section class="col-12 col-lg-9">
                <div class="product-grid">
                    <?php if (empty($products)): ?>
                        <div class="col-12">
                            <div class="alert alert-light border text-center mb-0">
                                Chưa có sản phẩm nào.
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="product-grid__list row g-3">
                            <?php foreach ($products as $product): ?>
                                <div class="col-6 col-md-4 col-lg-3">
                                    <?php View::partial('partials.user.product-card', [], $product) ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <!-- Pagination -->
                     <?php if (!empty($products) && !empty($paginator)): ?>
                        <div class=" pagination-wrap mt-4">
                            <?= $paginator ?>
                        </div>
                    <?php endif; ?>
                </div>
            </section>
        </div>
    </div>
</div>