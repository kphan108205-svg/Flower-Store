<?php
namespace App\Services;

use App\Core\BaseService;
use App\Models\Category;
use App\Models\Product;
use App\Models\Comment;

final class HomeService extends BaseService {
    private Category $categoryModel;
    private Product $productModel;
    private Comment $commentModel;

    public function __construct() {
        parent::__construct();
        $this->categoryModel = new Category($this->pdo);
        $this->productModel = new Product($this->pdo);
        $this->commentModel = new Comment($this->pdo);
    }

    public function getHomeCategories(): array {
        return $this->categoryModel->getActiveParentCategoriesWithChildren();
    }

    public function getFeaturedProducts(int $limit = 10): array {
        return $this->normalizeProducts($this->productModel->getHomeProducts('featured', $limit));
    }

    public function getSaleProducts(int $limit = 10): array {
        return $this->normalizeProducts($this->productModel->getHomeProducts('sale', $limit));
    }

    public function getHomeReviews(int $limit = 6): array {
        return $this->commentModel->getVisibleCommentsForHome($limit);
    }

    private function normalizeProducts(array $products): array {
        foreach ($products as &$product) {
            $product['images'] = !empty($product['album_images']) ? explode('||', $product['album_images']) : [];
            unset($product['album_images']);
        }

        return $products;
    }
}