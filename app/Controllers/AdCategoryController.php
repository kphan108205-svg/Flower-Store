<?php
namespace App\Controllers;

use App\Core\BaseController;
use App\Services\CategoryService;

final class AdCategoryController extends BaseController {
    private CategoryService $categoryService;

    public function __construct() {
        $this->categoryService = new CategoryService();
        $this->requireAdmin();
    }

    public function create(): void {
        if (!$this->verifyCsrf('admin_categories', $_POST['_csrf'] ?? ''))
            $this->redirect('/admin/products');

        $result = $this->categoryService->create($_POST);
        $this->flashAndRedirect($result['notification'], '/admin/products', 'category');
    }

    public function update(): void {
        if (!$this->verifyCsrf('admin_categories', $_POST['_csrf'] ?? ''))
            $this->redirect('/admin/products');

        $result = $this->categoryService->update($_POST);
        $this->flashAndRedirect($result['notification'], '/admin/products', 'category');
    }

    public function hide(): void {
        if (!$this->verifyCsrf('admin_categories', $_POST['_csrf'] ?? ''))
            $this->redirect('/admin/products');
        
        $result = $this->categoryService->hide($_POST);
        $this->flashAndRedirect($result['notification'], '/admin/products', 'category');
    }

    public function unhide(): void {
        if (!$this->verifyCsrf('admin_categories', $_POST['_csrf'] ?? ''))
            $this->redirect('/admin/products');
        
        $result = $this->categoryService->unhide($_POST);
        $this->flashAndRedirect($result['notification'], '/admin/products', 'category');
    }
}