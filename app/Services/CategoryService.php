<?php
namespace App\Services;

use App\Core\Database;
use App\Core\Validator;
use App\Core\Response;
use App\Core\Slug;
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

    public function create(array $input): array {
        $rules = [
            'category_type' => 'required',
            'name'          => 'required',
        ];

        if (($input['category_type'] ?? '') === 'child')
            $rules['parent_id'] = 'required';

        if (!$this->validator->validate($input, $rules))
            return Response::fail('warning', $this->validator->getFirstError());

        $data = $this->validator->getData();
        $data['slug'] = Slug::createSlug($data['name']);

        if ($data['category_type'] === 'parent') 
            $data['parent_id'] = null;

        try {
            $this->pdo->beginTransaction();

            $this->categoryModel->create([
                'parent_id' => $data['parent_id'],
                'name' => $data['name'],
                'slug' => $data['slug'],
                'is_active' => 1,
            ]);
            
            $this->pdo->commit();

            return Response::success('Thêm danh mục thành công!'); 

        } catch (\Throwable $e) {
            if ($this->pdo->inTransaction())
                $this->pdo->rollBack();

            \App\Core\AppLogger::instance()->error($e);
            return Response::fail('danger', 'Thêm danh mục không thành công!');
        }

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