<?php
namespace App\Services;

use App\Core\BaseService;
use App\Core\Slug;
use App\Models\Category;

final class CategoryService extends BaseService {
    private Category $categoryModel;

    public function __construct() {
        parent::__construct();
        $this->categoryModel = new Category($this->pdo);
    }

    public function create(array $input): array {
        $rules = [
            'category_type' => 'required',
            'name'          => 'required',
        ];

        if (($input['category_type'] ?? '') === 'child')
            $rules['parent_id'] = 'required|numeric|larger:0';

        $validationError = $this->validate($input, $rules);
        if ($validationError) return $validationError;

        $data = $this->validatedData();
        $data['slug'] = Slug::createSlug($data['name']);

        if ($data['category_type'] === 'parent')
            $data['parent_id'] = null;

        try {
            $this->begin();

            $this->categoryModel->create([
                'parent_id' => $data['parent_id'],
                'name'      => $data['name'],
                'slug'      => $data['slug'],
                'is_active' => 1,
            ]);
            
            $this->commit();

            return $this->success('Thêm danh mục thành công!'); 
        } catch (\Throwable $e) {
            $this->rollback();

            $this->logException($e);
            return $this->fail('danger', 'Thêm danh mục không thành công!');
        }

    }

    public function update(array $input): array {
        $rules = [
            'id'            => 'required|numeric|larger:0',
            'category_type' => 'required',
            'name'          => 'required',
        ];

        if (($input['category_type'] ?? '') === 'child')
            $rules['parent_id'] = 'required|numeric|larger:0';

        $validationError = $this->validate($input, $rules);
        if ($validationError) return $validationError;

        $data = $this->validatedData();
        $data['slug'] = Slug::createSlug($data['name']);

        if ($data['category_type'] === 'parent')
            $data['parent_id'] = null;

        if ($data['category_type'] === 'child') {
            if ($data['parent_id'] === $data['id'])
                return $this->fail('warning', 'Danh mục không hợp lệ!');

            if ($this->categoryModel->hasChildren($data['id']))
                return $this->fail('warning', 'Danh mục đang có danh mục cấp 2!');
        }

        try {
            $this->begin();

            $this->categoryModel->update($data['id'], [
                'parent_id' => $data['parent_id'],
                'name'      => $data['name'],
                'slug'      => $data['slug']
            ]);

            $this->commit();

            return $this->success('Cập nhật danh mục thành công!');
        } catch (\Throwable $e) {
            $this->rollback();

            $this->logException($e);
            return $this->fail('danger', 'Cập nhật danh mục không thành công!');
        }
    }

    public function hide(array $input): array {
        $validationError = $this->validate($input, ['id' => 'required|numeric|larger:0']);
        if ($validationError) return $validationError;

        $data = $this->validatedData();
        $category = $this->categoryModel->findById($data['id']);

        try {
            $this->begin();

            $this->categoryModel->updateStatus($data['id'], 0);
            if (empty($category['parent_id']))
                $this->categoryModel->updateChildrenStatus($data['id'], 0);

            $this->commit();

            return $this->success('Đã ẩn danh mục!');
        } catch (\Throwable $e) {
            $this->rollback();

            $this->logException($e);
            return $this->fail('danger', 'Có lỗi xảy ra, không thể ẩn danh mục!');
        }
    }

    public function unhide(array $input): array {
        $validationError = $this->validate($input, ['id' => 'required|numeric|larger:0']);
        if ($validationError) return $validationError;

        $data = $this->validatedData();
        $category = $this->categoryModel->findById($data['id']);
        
        try {
            $this->begin();

            $this->categoryModel->updateStatus($data['id'], 1);
            if (empty($category['parent_id']))
                $this->categoryModel->updateChildrenStatus($data['id'], 1);

            $this->commit();

            return $this->success('Đã bỏ ẩn danh mục!');
        } catch (\Throwable $e) {
            $this->rollback();
            
            $this->logException($e);
            return $this->fail('danger', 'Có lỗi xảy ra, thử lại sau!');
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