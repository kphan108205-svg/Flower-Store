<?php
namespace App\Controllers;

use App\Core\BaseController;
use App\Core\View;
use App\Core\Auth;
use App\Services\ProductService;
use App\Services\CommentService;

final class ProductController extends BaseController {
    private ProductService $productService;
    private CommentService $commentService;

    public function __construct() {
        $this->productService = new ProductService();
        $this->commentService = new CommentService();
    }

    public function showProducts(): void {
        $keyword = trim($_GET['keyword'] ?? '');
        $categorySlug = trim($_GET['category'] ?? '');
        $priceRange = trim($_GET['price'] ?? '');

        $currentPage = $this->getCurrentPage();
        $itemsPerPage = 12;

        $resutl = $this->productService->getVisibleProductsForShop($keyword, $categorySlug, $priceRange, $currentPage, $itemsPerPage);
        $paginator = $this->makePaginator($resutl['totalItems'], $resutl['itemsPerPage'], $resutl['currentPage'], '/products');

        View::renderLayout(
            'pages.user.product',
            [
                'products'           => $resutl['products'],
                'categories'         => $this->productService->getShopCategories(),
                'paginator'          => $paginator,
                'activeKeyWord'      => $keyword,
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

        $comments = [];
        if ($product && !empty($product['id']))
            $comments = $this->commentService->getVisibleCommentsByProductId($product['id']);

        View::renderLayout(
            'pages.user.product-detail',
            [
                'product'    => $product,
                'comments'   => $comments,
                'isLoggedIn' => Auth::check(),
            ],
            'layouts.user.main',
            [
                'title'    => $product['name'] ?? 'Chi tiết sản phẩm',
                'showChat' => false,
                'scripts'  => ['/assets/js/swiper.js'],
            ],
        );
    }

    public function postComment(): void {
        $this->requireAuth();

        $url = isset($_POST['slug']) ? '/products/product-detail?slug=' . urlencode(trim($_POST['slug'])) : '/products';

        if (!$this->verifyCsrf('comments', $_POST['_csrf'] ?? ''))
            $this->redirect($url);

        $result = $this->commentService->createComment($_POST, Auth::id());
        $this->flashAndRedirect($result['notification'], $url, 'product');
    }
}
