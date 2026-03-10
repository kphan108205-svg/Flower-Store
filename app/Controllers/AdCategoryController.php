<?php
namespace App\Controllers;

use App\Core\Csrf;
use App\Core\Guard;
use App\Services\CategoryService;

final class AdCategoryController {
    private CategoryService $categoryService;
    private Csrf $csrf;

    public function __construct() {
        $this->categoryService = new CategoryService();
        $this->csrf = new Csrf();

        if (!Guard::adminOnly()['check']) {
            header('Location: /');
            exit;
        };
    }

    public function create(): void {
        $verifyResult = $this->csrf->verify('admin_categories_create', $_POST['_csrf'] ?? '');
        if (!$verifyResult['check']) {
            $_SESSION['flash_notification'] = [
                'type' => $verifyResult['type'],
                'message' => $verifyResult['message'],
            ];

            header('Location: /admin/products');
            exit;
        }

        $result = $this->categoryService->create($_POST);
        $_SESSION['flash_notification'] = $result['notification'];

        header('Location: /admin/products');
        exit;
        
    }   
} 