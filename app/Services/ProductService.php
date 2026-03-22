<?php
namespace App\Services;

use App\Core\BaseService;
use App\Core\FileUploader;
use App\Core\Slug;
use App\Models\Product;
use App\Models\Category;

final class ProductService extends BaseService {
    private Product $productModel;
    private Category $categoryModel;

    public function __construct() {
        parent::__construct();
        $this->productModel = new Product($this->pdo);
        $this->categoryModel = new Category($this->pdo);
    }

    public function create(array $input, array $files): array {
        $validationError = $this->validate($input, [
            'name'            => 'required',
            'category_id'     => 'required|numeric|larger:0',
            'price_original'  => 'required|numeric|larger:0',
            'price_sale'      => 'required|numeric|larger:0|compare:price_original',
            'stock_qty'       => 'required|numeric|larger:0',
            'description'     => 'required',
        ]);

        if ($validationError) return $validationError;

        $data = $this->validatedData();
        $data['sku'] = 'FLW-' . strtoupper(substr(uniqid(), -5));
        $data['slug'] = Slug::createSlug($data['name']);
        $data['status'] = 'selling';
        $data['is_featured'] = isset($input['is_featured']) ? 1 : 0;

        $uploadedPaths = [];

        try {
            $this->begin();

            $productId = $this->productModel->create([
                'category_id'    => $data['category_id'],
                'sku'            => $data['sku'],
                'name'           => $data['name'],
                'slug'           => $data['slug'],
                'thumbnail'      => '',
                'price_original' => $data['price_original'],
                'price_sale'     => $data['price_sale'],
                'stock_qty'      => $data['stock_qty'],
                'status'         => $data['status'],
                'description'    => $data['description'],
                'is_featured'    => $data['is_featured'],
            ]);

            $folder = 'products/product_' . $productId;

            $thumbnailUpload = FileUploader::upload($files['thumbnail'], $folder);
            $this->ensureUploadSuccess($thumbnailUpload);

            $this->productModel->update($productId, ['thumbnail' => $thumbnailUpload['path']]);
                
            $uploadedPaths[] = $thumbnailUpload['path'];

            if ($this->hasAlbumFiles($files)) {
                $galleryFiles = $this->normalizeMultipleFiles($files['album']);
                $this->storeGalleryImages($productId, $galleryFiles, $folder, $uploadedPaths);
            }

            $this->commit();
            
            return $this->success('Thêm sản phẩm thành công!', ['product_id' => $productId]);
        } catch (\Throwable $e) {
            $this->rollback();

            foreach ($uploadedPaths as $path)
                FileUploader::remove($path);

            $this->logException($e);
            if ($e instanceof \RuntimeException)
                return $this->fail('warning', 'Dữ liệu sản phẩm bị trùng lặp!');

            return $this->fail('danger', 'Thêm sản phẩm không thành công!');
        }
    }

    public function update(array $input, array $files): array {
        $validationError = $this->validate($input, [
            'id'              => 'required|numeric|larger:0',
            'name'            => 'required',
            'category_id'     => 'required|numeric|larger:0',
            'price_original'  => 'required|numeric|larger:0',
            'price_sale'      => 'required|numeric|compare:price_original',
            'stock_qty'       => 'required|numeric',
            'description'     => 'required'
        ]);
        
        if ($validationError) return $validationError;

        $data = $this->validatedData();
        $oldData = $this->productModel->findById((int)($data['id']));

        $currentStatus = (string)($oldData['status'] ?? 'selling');

        if ($currentStatus === 'hidden') {
            $data['status'] = 'hidden';
        } else {
            $data['status'] = ((int)$data['stock_qty'] === 0) ? 'out_of_stock' : 'selling';
        }

        $data['slug'] = Slug::createSlug($data['name']);
        $data['is_featured'] = isset($input['is_featured']) ? 1 : 0;

        $oldImages = $this->productModel->getImagesByProductId($data['id']);

        $updateData = [];
        $uploadedPaths = [];

        foreach ($data as $key => $value) {
            if ((string)($oldData[$key] ?? '') !== (string)$value)
                $updateData[$key] = $value;
        }

        $folder = 'products/product_' . $data['id'];
        $hasNewThumbnail = !empty($files['thumbnail']['name']);
        $hasNewAlbum = $this->hasAlbumFiles($files);

        try {
            if ($hasNewThumbnail) {
                $thumbnailUpload = FileUploader::upload($files['thumbnail'], $folder);
                $this->ensureUploadSuccess($thumbnailUpload);

                $updateData['thumbnail'] = $thumbnailUpload['path'];
                $uploadedPaths[] = $thumbnailUpload['path'];
            }

            $this->begin();

            $this->productModel->update($data['id'], $updateData);

            if ($hasNewAlbum) {
                $this->productModel->deleteImagesByProductId($data['id']);

                $galleryFiles = $this->normalizeMultipleFiles($files['album']);
                $this->storeGalleryImages($data['id'], $galleryFiles, $folder, $uploadedPaths);
            }

            $this->commit();
            
            if ($hasNewThumbnail)
                FileUploader::remove($oldData['thumbnail']);

            if ($hasNewAlbum)
                foreach ($oldImages as $path)
                    FileUploader::remove($path['image_path']);

            return $this->success('Cập nhật sản phẩm thành công!');

        } catch (\Throwable $e) {
            $this->rollback();

            foreach ($uploadedPaths as $path)
                FileUploader::remove($path);

            $this->logException($e);
            if ($e instanceof \RuntimeException)
                return $this->fail('warning', 'Dữ liệu sản phẩm bị trùng lặp!');

            return $this->fail('danger', 'Cập nhật sản phẩm không thành công');
        };
    }

    public function hide(array $input): array {
        $validationError = $this->validate($input, ['id' => 'required|numeric|larger:0']);
        if ($validationError) return $validationError;

        $data = $this->validatedData();

        try {
            $this->begin();
            $this->productModel->update($data['id'], ['status' => 'hidden']);
            $this->commit();

            return $this->success('Đã ẩn sản phẩm!');
        } catch (\Throwable $e) {
            $this->rollback();

            $this->logException($e);
            return $this->fail('danger', 'Có lỗi xảy ra, Vui lòng thử lại sau!');
        }
    }

    public function unhide(array $input): array {
        $validationError = $this->validate($input, ['id' => 'required|numeric|larger:0']);
        if ($validationError) return $validationError;

        $data = $this->validatedData();
        $oldData = $this->productModel->findById((int)($data['id']));

        $status = ((int)$oldData['stock_qty'] === 0) ? 'out_of_stock' : 'selling';

        try {
            $this->begin();
            $this->productModel->update($data['id'], ['status' => $status]);
            $this->commit();

            return $this->success('Đã bỏ ẩn sản phẩm!');
        } catch (\Throwable $e) {
            $this->rollback();

            $this->logException($e);
            return $this->fail('danger', 'Có lỗi xảy ra, thử lại sau!');
        }
    }

    private function hasAlbumFiles(array $files): bool {
        return isset($files['album']['name']) && is_array($files['album']['name']) && !empty($files['album']['name'][0]);
    }

    private function storeGalleryImages( int $productId, array $galleryFiles, string $folder, array &$uploadedPaths): void {
        $sortOrder = 0;

        foreach ($galleryFiles as $galleryFile) {
            $galleryUpload = FileUploader::upload($galleryFile, $folder);
            $this->ensureUploadSuccess($galleryUpload);

            $uploadedPaths[] = $galleryUpload['path'];

            $this->productModel->addImage([
                'product_id' => $productId,
                'image_path' => $galleryUpload['path'],
                'sort_order' => $sortOrder++,
            ]);
        }
    }

    private function ensureUploadSuccess(array $uploadResult): void {
        if (!($uploadResult['check'])) {
            throw new \RuntimeException($uploadResult['message']);
        }
    }

    public function getPaginatedProducts(array $filters = [], int $page = 1, int $limit = 10): array {
        $page = max(1, $page);
        $offset = ($page - 1) * $limit;

        $totalItems = $this->productModel->countProducts($filters);
        $products = $this->productModel->getProductsPaginated($filters, $limit, $offset);

        foreach ($products as &$product) {
            $product['images'] = !empty($product['album_images']) ? explode('||', $product['album_images']) : [];
            unset($product['album_images']);
        }

        return [
            'products'    => $products,
            'totalItems'  => $totalItems,
            'currentPage' => $page,
            'itemsPerPage' => $limit
        ];
    }

    public function getVisibleProductsForShop(string $keyword = '', string $categorySlug = '', string $priceRange = '', int $page = 1, int $limit = 12): array {
        $page = max(1, $page);
        $offset = ($page - 1) * $limit;

        $totalItems = $this->productModel->countVisibleProductsForShop($keyword, $categorySlug, $priceRange);
        $products = $this->productModel->getVisibleProductsForShop($keyword, $categorySlug, $priceRange, $limit, $offset);

        foreach ($products as &$product) {
            $product['images'] = !empty($product['album_images']) ? explode('||', $product['album_images']) : [];
            unset($product['album_images']);
        }

        return [
            'products'     => $products,
            'totalItems'   => $totalItems,
            'currentPage'  => $page,
            'itemsPerPage' => $limit,
        ];
    }

    public function getVisibleProductDetailBySlug(string $slug): ?array {
        if ($slug === '')
            return null;

        $product =  $this->productModel->getVisibleProductDetailBySlug($slug);

        if (!$product)
            return null;

        $product['images'] = !empty($product['album_images']) ? explode('||', $product['album_images']) : [];

        unset($product['album_images']);
        return $product;
    }

    public function getShopCategories(): array {
        return $this->categoryModel->getShopCategories();
    }
}