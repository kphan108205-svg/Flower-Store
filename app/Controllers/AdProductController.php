<?php
namespace App\Controllers;

use App\Core\BaseController;
use App\Core\View;
use App\Services\ProductService;
use App\Services\CategoryService;
use JasonGrimes\Paginator;

final class AdProductController extends BaseController {
    private ProductService $productService;
    private CategoryService $categoryService;

    public function __construct() {
        $this->productService = new ProductService();
        $this->categoryService = new CategoryService();
        $this->requireAdmin();
    }

    public function showProducts(): void {
        $filters = $this->getProductFilters();
        $currentPage = max(1, (int)($_GET['page'] ?? 1));
        $itemsPerPage = 10;

        $result = $this->productService->getPaginatedProducts($filters, $currentPage, $itemsPerPage);

        $urlPattern = '/admin/products?page=(:num)';

        if ($filters['keyword'] !== '') {
            $urlPattern .= '&keyword=' . urlencode($filters['keyword']);
        }

        if ($filters['category_id'] !== '') {
            $urlPattern .= '&category_id=' . urlencode($filters['category_id']);
        }

        if ($filters['status'] !== '') {
            $urlPattern .= '&status=' . urlencode($filters['status']);
        }

        $paginator = new Paginator(
            $result['totalItems'],
            $result['itemsPerPage'],
            $result['currentPage'],
            $urlPattern
        );
        View::renderLayout(
            'pages.admin.product',
            [
                'products'         => $result['products'],
                'filters'          => $filters,
                'paginator'        => $paginator,
                'parentCategories' => $this->categoryService->getParentCategories(),
                'childCategories'  => $this->categoryService->getChildCategoriesGrouped(),
            ],
            'layouts.admin.main',
            [
                'title'           => 'Quản lý sản phẩm',
                'topbar-title'    => 'Sản phẩm',
                'topbar-subtitle' => 'Quản lý danh sách sản phẩm',
            ],
        );
    }
    
    public function create(): void {
        if (!$this->verifyCsrf('admin_products', $_POST['_csrf'] ?? ''))
            $this->redirect('/admin/products');
    
        $result = $this->productService->create($_POST, $_FILES);
        $this->flashAndRedirect($result['notification'], '/admin/products', 'product');
    }

    public function update(): void {
        if (!$this->verifyCsrf('admin_products', $_POST['_csrf'] ?? ''))
            $this->redirect('/admin/products');
    
        $result = $this->productService->update($_POST, $_FILES);
        $this->flashAndRedirect($result['notification'], '/admin/products');
    }

    public function hide(): void {
        if (!$this->verifyCsrf('admin_products', $_POST['_csrf'] ?? ''))
            $this->redirect('/admin/products');
    
        $result = $this->productService->hide($_POST);
        $this->flashAndRedirect($result['notification'], '/admin/products');
    }

    public function unhide(): void {
        if (!$this->verifyCsrf('admin_products', $_POST['_csrf'] ?? ''))
            $this->redirect('/admin/products');
    
        $result = $this->productService->unhide($_POST);
        $this->flashAndRedirect($result['notification'], '/admin/products');
    }

    private function getProductFilters(): array {
        return [
            'keyword'     => trim($_GET['keyword'] ?? ''),
            'category_id' => trim($_GET['category_id'] ?? ''),
            'status'      => trim($_GET['status'] ?? ''),
        ];
    }
}