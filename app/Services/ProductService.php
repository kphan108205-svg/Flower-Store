<?php
namespace App\Services;

use App\Core\Database;
use App\Core\FileUploader;
use App\Core\Validator;
use App\Core\Response;
use App\Core\Slug;
use App\Models\Product;
use PDO;

final class ProductService {
    private PDO $pdo;
    private Validator $validator;
    private Product $productModel;

    public function __construct() {
        $this->pdo = Database::pdo();
        $this->productModel = new Product($this->pdo);
        $this->validator = new Validator();
    }

    public function create(array $input, array $files): array {
        $uploadedPaths = [];
        $rules = [
            'name'            => 'required',
            'category_id'     => 'required|numeric|larger:0',
            'price_original'  => 'required|numeric|larger:0',
            'price_sale'      => 'required|numeric|larger:0|compare:price_original',
            'stock_qty'       => 'required|numeric|larger:0',
            'description'     => 'required',
        ];

        if (!$this->validator->validate($input, $rules))
            return Response::fail('warning', $this->validator->getFirstError());

        $data = $this->validator->getData();
        $data['sku'] = 'FLW-' . strtoupper(substr(uniqid(), -5));
        $data['slug'] = Slug::createSlug($data['name']);
        $data['status'] = 'selling';
        $data['is_featured'] = isset($input['is_featured']) ? 1 : 0;

        try {
            $this->pdo->beginTransaction();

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
            if (!$thumbnailUpload['check'])
                return Response::fail('warning', $thumbnailUpload['message']);

            $this->productModel->update($productId, ['thumbnail' => $thumbnailUpload['path']]);
                
            $uploadedPaths[] = $thumbnailUpload['path'];

            if (isset($files['album']) && isset($files['album']['name']) && is_array($files['album']['name']) && !empty($files['album']['name'][0])) {
                $galleryFiles = $this->normalizeMultipleFiles($files['album']);
                $sortOrder = 0;

                foreach ($galleryFiles as $galleryFile) {
                    $galleryUpload = FileUploader::upload($galleryFile, $folder);
                    if (!$galleryUpload['check'])
                        return Response::fail('warning', $galleryUpload['message']);

                    $uploadedPaths[] = $galleryUpload['path'];

                    $this->productModel->addImage([
                        'product_id' => $productId,
                        'image_path' => $galleryUpload['path'],
                        'sort_order' => $sortOrder++,
                    ]);
                }
            }

            $this->pdo->commit();
            
            return Response::success('Thêm sản phẩm thành công!', ['product_id' => $productId]);

        } catch (\Throwable $e) {
            if ($this->pdo->inTransaction())
                $this->pdo->rollBack();

            foreach ($uploadedPaths as $path)
                FileUploader::remove($path);

            \App\Core\AppLogger::instance()->error($e);
            return Response::fail('danger', 'Thêm sản phẩm không thành công');
        }
    }

    public function update(array $input, array $files): array {
        $rules = [
            'id'      => 'required|numeric|larger:0',
            'name'            => 'required',
            'category_id'     => 'required|numeric|larger:0',
            'price_original'  => 'required|numeric|larger:0',
            'price_sale'      => 'required|numeric|larger:0|compare:price_original',
            'status'          => 'required',
            'stock_qty'       => 'required|numeric|larger:0',
            'description'     => 'required'
        ];

        if (!$this->validator->validate($input, $rules))
            return Response::fail('warning', $this->validator->getFirstError());

        $data = $this->validator->getData();
        $data['slug'] = Slug::createSlug($data['name']);
        $data['status'] = ($data['status'] === 'selling' || $data['status'] === 'out_of_stock') ? $data['status'] : 'selling';
        $data['is_featured'] = isset($input['is_featured']) ? 1 : 0;

        $oldData = $this->productModel->findById((int)$data['id']);
        $oldImages = $this->productModel->getImagesByProductId((int)$data['id']);

        $updateData = [];
        $uploadedPaths = [];

        foreach ($data as $key => $value) {
            if ((string)$oldData[$key] !== (string)$value) {
                $updateData[$key] = $value;
            }
        }

        $folder = 'products/product_' . $data['id'];

        if (!empty($files['thumbnail']['name'])) {
            $thumbnailUpload = FileUploader::upload($files['thumbnail'], $folder);

            if (!$thumbnailUpload['check'])
                return Response::fail('warning', $thumbnailUpload['message']);

            $updateData['thumbnail'] = $thumbnailUpload['path'];
            $uploadedPaths[] = $thumbnailUpload['path'];
        }

        try {
            $this->pdo->beginTransaction();

            $update = $this->productModel->update($data['id'], $updateData);

            if (isset($files['album']['name']) && is_array($files['album']['name']) && !empty($files['album']['name'][0])) {
                $this->productModel->deleteImagesByProductId($data['id']);

                $galleryFiles = $this->normalizeMultipleFiles($files['album']);
                $sortOrder = 0;

                foreach ($galleryFiles as $galleryFile) {
                    $galleryUpload = FileUploader::upload($galleryFile, $folder);

                    if (!$galleryUpload['check'])
                        return Response::fail('warning', $galleryUpload['message']);

                    $uploadedPaths[] = $galleryUpload['path'];

                    $this->productModel->addImage([
                        'product_id' => $data['id'],
                        'image_path' => $galleryUpload['path'],
                        'sort_order' => $sortOrder++,
                    ]);
                }
            }

            $this->pdo->commit();
            
            if (!empty($files['thumbnail']['name']))
                FileUploader::remove($oldData['thumbnail']);

            if (isset($files['album']['name']) && is_array($files['album']['name']) && !empty($files['album']['name'][0]))
                foreach ($oldImages as $path)
                    FileUploader::remove($path['image_path']);

            return Response::success('Cập nhật sản phẩm thành công!');

        } catch (\Throwable $e) {
            if ($this->pdo->inTransaction())
                $this->pdo->rollBack();

            foreach ($uploadedPaths as $path)
                FileUploader::remove($path);

            \App\Core\AppLogger::instance()->error($e);
            return Response::fail('danger', 'Cập nhật sản phẩm không thành công');
        };
    }

    public function hide(array $input): array {
        $rules = ['id' => 'required|numeric|larger:0']; 

        if (!$this->validator->validate($input, $rules))
            return Response::fail('warning', $this->validator->getFirstError());

        $data = $this->validator->getData();

        try {
            $this->pdo->beginTransaction();
            $this->productModel->update((int)$data['id'], ['status' => 'hidden']);
            $this->pdo->commit();

            return Response::success('Ẩn sản phẩm thành công!');
        } catch (\Throwable $e) {
            if ($this->pdo->inTransaction())
                $this->pdo->rollBack();

            \App\Core\AppLogger::instance()->error($e);
            return Response::fail('danger', 'Ẩn sản phẩm không thành công');
        }
    }

    public function unhide(array $input): array {
        $rules = ['id' => 'required|numeric|larger:0']; 

        if (!$this->validator->validate($input, $rules))
            return Response::fail('warning', $this->validator->getFirstError());

        $data = $this->validator->getData();

        try {
            $this->pdo->beginTransaction();
            $this->productModel->update((int)$data['id'], ['status' => 'selling']);
            $this->pdo->commit();

            return Response::success('Cập nhật trạng thái thành công!');
        } catch (\Throwable $e) {
            if ($this->pdo->inTransaction())
                $this->pdo->rollBack();

            \App\Core\AppLogger::instance()->error($e);
            return Response::fail('danger', 'Cập nhật trạng thái không thành công');
        }
    }

    private function normalizeMultipleFiles(array $files): array {
        $normalized = [];

        if (!isset($files['name']) || !is_array($files['name']))
            return $normalized;

        foreach ($files['name'] as $index => $name) {
            $error = $files['error'][$index] ?? UPLOAD_ERR_NO_FILE;

            if ($error === UPLOAD_ERR_NO_FILE)
                continue;

            $normalized[] = [
                'name'      => $files['name'][$index] ?? '',
                'type'      => $files['type'][$index] ?? '',
                'tmp_name'  => $files['tmp_name'][$index] ?? '',
                'error'     => $files['error'][$index] ?? '',
                'size'      => $files['size'][$index] ?? '',
            ];
        }

        return $normalized;
    }

    public function getProducts(): array {
        $products = $this->productModel->getProducts();

        foreach ($products as &$product) {
            $product['images'] = !empty($product['album_images']) ? explode('||', $product['album_images']) : [];
            unset($product['album_images']);
        }

        return $products;
    }
}