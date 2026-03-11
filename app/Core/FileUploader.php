<?php
namespace App\Core;

final class FileUploader {
    public static function upload(array $file, string $folder, array $options = []): array {
        $maxSize = $options['maxSize'] ?? 2 * 1024 * 1024;
        $allowedTypes = $options['allowedTypes'] ?? ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];

        if ($file['error'] !== UPLOAD_ERR_OK) 
            return ['check' => false, 'message' => 'Đã có lỗi xảy ra, vui lòng kiểm tra file và thử lại sau!'];

        if (!in_array($file['type'], $allowedTypes))
            return ['check' => false, 'message' => 'Định dạng file không được hỗ trợ!'];

        if ($file['size'] > $maxSize) {
            $mb = $maxSize / (1024 * 1024);
            return ['check' => false, 'message' => "Dung lượng file không được vượt quá {$mb}MB!"];
        }

        $uploadBaseDir = __DIR__ . '/../../public/uploads/' . $folder . '/';
        if (!is_dir($uploadBaseDir))
            mkdir($uploadBaseDir, 0755, true);

        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $time = date('Ymd_His');
        $prefix = basename($folder);
        $unique = substr(bin2hex(random_bytes(2)), 0, 4);
        $fileName = $prefix . '_' . $time . '_' . $unique . '.' . $ext;

        $targetPath = $uploadBaseDir . $fileName;
        $dbPath = '/uploads/' . $folder . '/' . $fileName;

        if (move_uploaded_file($file['tmp_name'], $targetPath))
            return ['check' => true, 'path' => $dbPath];

        return ['check' => false, 'message' => 'Đã có lỗi xảy ra, vui lòng thử lại sau!'];
    }

    public static function remove(string $path): void {
        if (empty($path) || strpos($path, 'http') === 0) return;

        $fullPath = __DIR__ . '/../../public' . $path;
        if (file_exists($fullPath))
            @unlink($fullPath);
    }
}