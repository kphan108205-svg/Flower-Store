<?php
namespace App\Services;

use App\Core\Database;
use App\Core\Validator;
use App\Core\Response;
use App\Models\Category;
use PDO;

final class CategoryService {
    private PDO $pdo;
    private Validator $validator;
    private Category $categoryModel;

    public function __construct() {
        $this->pdo = Database::pdo();
        $this->categoryModel = new Category($this->pdo);
        $this->validator = new Validator();
    }

    public function getParentCategories(): array {
        return $this->categoryModel->getParentCategories();
    }

    public function getChildCategoriesGrouped(): array {
        $children = $this->categoryModel->getChildCategories();
        $grouped = [];

        foreach ($children as $child) {
            $grouped[$child['parent_id']][] = $child;
        }

        return $grouped;
    }
}