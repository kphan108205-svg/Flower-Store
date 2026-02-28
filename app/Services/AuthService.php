<?php
namespace App\Services;

use App\Core\Database;
use App\Models\User;
use PDO;

final class AuthService {
    private PDO $pdo;
    private User $userModel;

    public function __construct() {
        $this->pdo = Database::pdo();
        $this->userModel = new User($this->pdo);
    }
    
    public function register(array $input): array {
        $fullName = trim((string)$input['fullname'] ?? '');
        $email = trim((string)$input['email'] ?? '');
        $phone = trim((string)$input['phone'] ?? '');
        $address = trim((string)$input['address'] ?? '');
        $password = trim((string)$input['password'] ?? '');
        $password_confirm = trim((string)$input['password_confirm'] ?? '');

        $old = [
            'fullname' => $fullName,
            'email' => $email,
            'phone' => $phone,
            'address' => $address,
        ];

        if ($fullName === '')
            return $this->fail('warning', 'Vui lòng nhập họ và tên!', $old);

        if ($phone === '' || !is_numeric($phone)) 
            return $this->fail('warning', 'Vui lòng nhập số điện thoại!', $old);

        if (strlen($phone) !== 10) 
            return $this->fail('warning', 'Vui lòng nhập 10 chữ số!', $old);

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL))
            return $this->fail('warning', 'Vui lòng kiểm tra lại email!', $old);

        if (strlen($password) < 6) {
            return $this->fail('warning', 'Mật khẩu tối thiểu 6 ký tự!', $old);
        }

        if ($password_confirm === '') {
            return $this->fail('warning', 'Vui lòng nhập lại mật khẩu!', $old);
        }

        if ($password_confirm !== $password) {
            return $this->fail('warning', 'Mật khẩu nhập lại không khớp!', $old);
        }

        if ($address === '') 
            return $this->fail('warning', 'Vui lòng nhập địa chỉ!', $old);

        try {
            $this->pdo->beginTransaction();

            if ($this->userModel->findByEmail($email)) {
                $this->pdo->rollBack();
                return $this->fail('danger', 'Email đã được sử dụng!', $old);
            }
            
            if ($this->userModel->findByPhone($phone)) {
                $this->pdo->rollBack();
                return $this->fail('danger', 'Số điện thoại đã được sử dụng!', $old);
            }

            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            $userId = $this->userModel->create([
                'fullname' => $fullName,
                'email' => $email,
                'phone' => $phone,
                'address' => $address,
                'avatar' => null,
                'password_hash' => $passwordHash,
                'role' => 'customer',
                'is_active' => 1,
            ]);

            $this->pdo->commit();

            return [
                'check' => true,
                'old' => [],
                'errors' => null,
                'user_id' => $userId,
            ];
        } catch (\Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            return $this->fail('danger', 'Không thể tạo tài khoản lúc này. Vui lòng thử lại!', $old);
        }
    }

    private function fail(string $type, string $message, array $old): array {
        return [
            'check' => false,
            'old' => $old,
            'errors' => [
                'type' => $type,
                'message' => $message,
            ],
            'user_id' => null,
        ];
    }
}