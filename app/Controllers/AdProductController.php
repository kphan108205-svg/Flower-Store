<?php
namespace App\Controllers;

use App\Core\View;
use App\Core\Csrf;
use App\Core\Guard;
use App\Services\ProductService;
use App\Services\CategoryService;

final class AdProductController {
    private ProductService $productService;
    private CategoryService $categoryService;
    private Csrf $csrf;

    public function __construct() {
        $this->productService = new ProductService();
        $this->categoryService = new CategoryService();
        $this->csrf = new Csrf();

        if (!Guard::adminOnly()['check']) {
            header('Location: /');
            exit;
        }
    }

    public function showProducts(array $notification = [], array $old = []): void {
        View::renderLayout(
            'pages.admin.product',
            [
                'products'         => $this->productService->getProducts(),
                'parentCategories' => $this->categoryService->getParentCategories(),
                'childCategories'  => $this->categoryService->getChildCategoriesGrouped(),
                'notification'     => $notification,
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
        $verifyResult = $this->csrf->verify('admin_products', $_POST['_csrf'] ?? '');
        if (!$verifyResult['check']) {
            $this->showProducts(['type' => $verifyResult['type'], 'message' => $verifyResult['message']], $_POST);
            return;
        }

        $result = $this->productService->create($_POST, $_FILES);
        
        $this->showProducts($result['notification']);
        return;
    }

    public function update(): void {
        $verifyResult = $this->csrf->verify('admin_products', $_POST['_csrf'] ?? '');
        if (!$verifyResult['check']) {
            $this->showProducts(['type' => $verifyResult['type'], 'message' => $verifyResult['message']], $_POST);
            return;
        }
        
        $result = $this->productService->update($_POST, $_FILES);
        $this->showProducts($result['notification']);
        return;
    }

    public function hide(): void {
        $verifyResult = $this->csrf->verify('admin_products', $_POST['_csrf'] ?? '');
        if (!$verifyResult['check']) {
            $this->showProducts(['type' => $verifyResult['type'], 'message' => $verifyResult['message']], $_POST);
            return;
        }

        $response = $this->productService->hide($_POST);

        $_SESSION['flash_notification'] = $response['notification'];
        header('Location: /admin/products');
        exit;
    }

    public function unhide(): void {
        $verifyResult = $this->csrf->verify('admin_products', $_POST['_csrf'] ?? '');
        if (!$verifyResult['check']) {
            $this->showProducts(['type' => $verifyResult['type'], 'message' => $verifyResult['message']], $_POST);
            return;
        }

        $response = $this->productService->unhide($_POST);

        $_SESSION['flash_notification'] = $response['notification'];
        header('Location: /admin/products');
        exit;
    }
}