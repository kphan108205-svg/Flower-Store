<?php
namespace App\Core;

use PDO;

abstract class BaseService {
    protected PDO $pdo;
    protected Validator $validator;

    public function __construct() {
        $this->pdo = Database::pdo();
        $this->validator = new Validator();
    }

    protected function validate(array $input, array $rules): ?array {
        if (!$this->validator->validate($input, $rules))
            return $this->fail('warning', $this->validator->getFirstError(), $this->validator->getData());

        return null;
    }
    
    protected function validatedData(): array {
        return $this->validator->getData();
    }

    protected function begin(): void {
        if (!$this->pdo->inTransaction())
            $this->pdo->beginTransaction();
    }

    protected function commit(): void {
        if ($this->pdo->inTransaction())
            $this->pdo->commit();
    }

    protected function rollback(): void {
        if ($this->pdo->inTransaction())
            $this->pdo->rollBack();
    }

    protected function logException(\Throwable $e): void {
        AppLogger::instance()->error($e);
    }

    protected function normalizeMultipleFiles(array $files): array {
        $normalized = [];

        if (!isset($files['name']) || !is_array($files['name'])) {
            return $normalized;
        }

        foreach ($files['name'] as $index => $name) {
            $error = $files['error'][$index] ?? UPLOAD_ERR_NO_FILE;

            if ($error === UPLOAD_ERR_NO_FILE) {
                continue;
            }

            $normalized[] = [
                'name'     => $files['name'][$index] ?? '',
                'type'     => $files['type'][$index] ?? '',
                'tmp_name' => $files['tmp_name'][$index] ?? '',
                'error'    => $files['error'][$index] ?? '',
                'size'     => $files['size'][$index] ?? '',
            ];
        }

        return $normalized;
    }

    protected function success(string $message, array $data = []): array {
        return Response::success($message, $data);
    }
    
    protected function fail(string $type, string $message, array $data = []): array {
        return Response::fail($type, $message, $data);
    }
}