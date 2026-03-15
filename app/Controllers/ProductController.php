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

        View::renderLayout(
            'pages.user.product',
            [
                'products'           => $this->productService->getVisibleProductsForShop($categorySlug, $priceRange),
                'categories'         => $this->productService->getShopCategories(),
                'activePriceRange'   => $priceRange,
                'activeCategorySlug' => $categorySlug,
            ],
            'layouts.user.main',
            [
                'title'    => 'Sản phẩm',
                'showChat' => true,
            ],
        );
    }
}
