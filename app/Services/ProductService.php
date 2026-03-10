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

    public function getProducts(): array {
        return $this->productModel->getProducts();
    }

    public function create(array $input, array $files): array {
        $uploadedPaths = [];
        $rules = [
            'name'            => 'required',
            'parent_category' => 'required|numeric|larger:0',
            'category_id'     => 'required|numeric|larger:0',
            'price_original'  => 'required|numeric|larger:0',
            'price_sale'      => 'required|numeric|larger:0|compare:price_original',
            'status'          => 'required',
            'stock_qty'       => 'required|numeric|larger:0',
            'description'     => 'required',
        ];

        if (!$this->validator->validate($input, $rules))
            return Response::fail('warning', $this->validator->getFirstError(), array_merge($input,$this->validator->getData()));

        $data = $this->validator->getData();
        
        $data['slug'] = Slug::createSlug($data['name']);
        $data['sku'] = 'FLW-' . strtoupper(substr(uniqid(), -5));
        $folder = 'products/' . $data['slug'] . '-' . strtolower(substr($data['sku'], -5));

        $thumbnailUpload = FileUploader::upload($files['thumbnail'], $folder);
        if (!$thumbnailUpload['check'])
            return Response::fail('warning', $thumbnailUpload['message'], array_merge($input, $this->validator->getData()));
            
        $data['thumbnail'] = $thumbnailUpload['path'];
        $uploadedPaths[] = $thumbnailUpload['path'];

        try {
            $this->pdo->beginTransaction();

            $productId = $this->productModel->create([
                'category_id'    => $data['category_id'],
                'sku'            => $data['sku'],
                'name'           => $data['name'],
                'slug'           => $data['slug'],
                'thumbnail'      => $data['thumbnail'],
                'price_original' => $data['price_original'],
                'price_sale'     => $data['price_sale'],
                'stock_qty'      => $data['stock_qty'],
                'status'         => $data['status'],
                'description'    => $data['description'],
                'is_featured'    => isset($data['is_featured']) ? 1 : 0,
            ]);

            $this->productModel->createImage([
                'product_id' => $productId,
                'image_path' => $data['thumbnail'],
                'is_primary' => 1,
                'sort_order' => 0,
            ]);

            if (isset($files['album']) && isset($files['album']['name']) && is_array($files['album']['name']) && !empty($files['album']['name'][0])) {
                $galleryFiles = $this->normalizeMultipleFiles($files['album']);
                $sortOrder = 1;

                foreach ($galleryFiles as $galleryFile) {
                    $galleryUpload = FileUploader::upload($galleryFile, $folder);
                    if (!$galleryUpload['check'])
                        return Response::fail('warning', $galleryUpload['message'], array_merge($input, $this->validator->getData()));

                    $uploadedPaths[] = $galleryUpload['path'];

                    $this->productModel->createImage([
                        'product_id' => $productId,
                        'image_path' => $galleryUpload['path'],
                        'is_primary' => 0,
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

    private function normalizeMultipleFiles(array $files): array {
        $normalized = [];

        if (!isset($files['name']) || !is_array($files['name']))
            return $normalized;

        foreach ($files['name'] as $index => $name) {
            $error = $files['error'][$index] ?? UPLOAD_ERR_NO_FILE;

            if ($error === UPLOAD_ERR_NO_FILE)
                continue;

            $normalized[] = [
                'name' => $files['name'][$index] ?? '',
                'type' => $files['type'][$index] ?? '',
                'tmp_name' => $files['tmp_name'][$index] ?? '',
                'error' => $files['error'][$index] ?? '',
                'size' => $files['size'][$index] ?? '',
            ];
        }

        return $normalized;
    }

    // public static function createSlug(string $str): string {
    //     $str = trim(mb_strtolower($str));
    //     $str = preg_replace('/(à|á|ạ|ả|ã|â|ầ|ấ|ậ|ẩ|ẫ|ă|ằ|ắ|ặ|ẳ|ẵ)/', 'a', $str);
    //     $str = preg_replace('/(è|é|ẹ|ẻ|ẽ|ê|ề|ế|ệ|ể|ễ)/', 'e', $str);
    //     $str = preg_replace('/(ì|í|ị|ỉ|ĩ)/', 'i', $str);
    //     $str = preg_replace('/(ò|ó|ọ|ỏ|õ|ô|ồ|ố|ộ|ổ|ỗ|ơ|ờ|ớ|ợ|ở|ỡ)/', 'o', $str);
    //     $str = preg_replace('/(ù|ú|ụ|ủ|ũ|ư|ừ|ứ|ự|ử|ữ)/', 'u', $str);
    //     $str = preg_replace('/(ỳ|ý|ỵ|ỷ|ỹ)/', 'y', $str);
    //     $str = preg_replace('/(đ)/', 'd', $str);
    //     $str = preg_replace('/[^a-z0-9-\s]/', '', $str);
    //     $str = preg_replace('/([\s]+)/', '-', $str);
    //     return trim($str, '-');
    // }
}