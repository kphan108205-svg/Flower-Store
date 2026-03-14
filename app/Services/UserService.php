<?php 
namespace App\Services;

use App\Core\BaseService;
use App\Models\User;

final class UserService extends BaseService {
    private User $userModel;

    public function __construct() {
        parent::__construct();
        $this->userModel = new User($this->pdo);
    }

    public function lock(array $input): array {
        $validationError = $this->validate($input, ['id' => 'required|numeric|larger:0']);
        if ($validationError) return $validationError;

        $data = $this->validatedData();

        $user = $this->userModel->findById($data['id']);
        if (($user['role'] ?? '') === 'admin') 
            return $this->fail('warning', 'Không thể khóa tài khoản quản trị!');

        try {
            $this->begin();
            $this->userModel->updateStatus($data['id'], 0);
            $this->commit();

            return $this->success('Đã khóa tài khoản!');
        } catch (\Throwable $e) {
            $this->rollback();

            $this->logException($e);
            return $this->fail('danger', 'Có lỗi xảy ra, không thể khóa tài khoản!');
        }
    }

    public function unlock(array $input): array {
        $validationError = $this->validate($input, ['id' => 'required|numeric|larger:0']);
        if ($validationError) return $validationError;

        $data = $this->validatedData();

        try {
            $this->begin();
            $this->userModel->updateStatus($data['id'], 1);
            $this->commit();

            return $this->success('Đã mở khóa tài khoản!');
        } catch (\Throwable $e) {
            $this->rollback();

            $this->logException($e);
            return $this->fail('danger', 'Có lỗi xảy ra, không thể mở khóa tài khoản!');
        }
    }

    public function getAllUsers(array $filters = []): array {
        return $this->userModel->getAllUsers($filters);
    }

    public function getPaginatedUsers(array $filters = [], int $page = 1, int $limit = 10): array {
        $page = max(1, $page);
        $offset = ($page - 1) * $limit;

        $totalItems = $this->userModel->countUsers($filters);
        $users = $this->userModel->getAllUsers($filters, $limit, $offset);

        return [
            'users'        => $users,
            'totalItems'   => $totalItems,
            'currentPage'  => $page,
            'itemsPerPage' => $limit,
        ];
    }
}