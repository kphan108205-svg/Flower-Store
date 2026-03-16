<?php
namespace App\Controllers;

use App\Core\BaseController;
use App\Core\View;
use App\Services\ProductService;

final class ProductController extends BaseController {
    private ProductService $productService;

    public function __construct() {
        $this->productService = new ProductService();
    }

    public function showProducts(): void {
        $categorySlug = trim($_GET['category'] ?? '');
        $priceRange = trim($_GET['price'] ?? '');

        $currentPage = $this->getCurrentPage();
        $itemsPerPage = 12;

        $resutl = $this->productService->getVisibleProductsForShop($categorySlug, $priceRange, $currentPage, $itemsPerPage);
        $paginator = $this->makePaginator($resutl['totalItems'], $resutl['itemsPerPage'], $resutl['currentPage'], '/products');

        View::renderLayout(
            'pages.user.product',
            [
                'products'           => $resutl['products'],
                'categories'         => $this->productService->getShopCategories(),
                'paginator'          => $paginator,
                'activePriceRange'   => $priceRange,
                'activeCategorySlug' => $categorySlug,
            ],
            'layouts.user.main',
            [
                'title'    => 'Sản phẩm',
            ],
        );
    }

    public function showDetail(): void {
        $slug = trim($_GET['slug'] ?? '');

        $product = $this->productService->getVisibleProductDetailBySlug($slug);

        View::renderLayout(
            'pages.user.product-detail',
            [
                'product' => $product,
            ],
            'layouts.user.main',
            [
                'title'   => $product['name'] ?? 'Chi tiết sản phẩm',
                'scripts' => ['/assets/js/swiper.js'],
            ],
        );
    }
}
