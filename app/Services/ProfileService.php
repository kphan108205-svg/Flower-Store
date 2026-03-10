<?php
namespace App\Services;

use App\Core\Auth;
use App\Core\Database;
use App\Core\FileUploader;
use App\Core\Validator;
use App\Core\Response;
use App\Models\User;
use PDO;

final class ProfileService {
    private PDO $pdo;
    private Validator $validator;
    private User $userModel;

    public function __construct() {
        $this->pdo = Database::pdo();
        $this->userModel = new User($this->pdo);
        $this->validator = new Validator();
    }

    public function getProfile(): array {
        $userId = Auth::id();
        if (!$userId)
            throw new \RuntimeException('Unauthenticated');

        $profile = $this->userModel->findById($userId);
        if (!$profile)
            throw new \RuntimeException('User not found');

        return $profile;
    }   

    public function updateProfile(array $input): array {
        $profile = $this->getProfile();

        $rules = [
            'full_name' => 'required',
            'phone'     => 'required|phone',
            'address'   => 'required',
        ];

        $updateData = [];
        $activeRules = [];

        foreach ($rules as $field => $rule) {
            $oldValue = (string)($profile[$field] ?? '');
            $newValue = isset($input[$field]) ? $input[$field] : '';

            if ($oldValue !== $newValue) {
                if ($oldValue !== '' && $newValue === '')
                    return Response::fail('warning', 'Thông tin nhập vào không hợp lệ!');

                if ($newValue !== '') {
                    $activeRules[$field] = $rule;
                    $updateData[$field] = $newValue;
                }
            }
        }

        if (empty($updateData)) 
           return Response::fail('warning', 'Bạn chưa thay đổi thông tin nào!');
        
        if (!empty($activeRules) && !$this->validator->validate($updateData, $activeRules))
            return Response::fail('warning', $this->validator->getFirstError());

        try {
            $this->pdo->beginTransaction();

            if (isset($updateData['phone']) && $this->userModel->findByPhone($updateData['phone'])) {
                $this->pdo->rollBack();
                return Response::fail('warning', 'Số điện thoại đã được sử dụng!');
            }

            $this->userModel->update($profile['id'], $updateData);
            $this->pdo->commit();

            return Response::success('Cập nhật hồ sơ thành công');

        } catch (\Throwable $e) {
            if ($this->pdo->inTransaction())
                $this->pdo->rollBack();

            \App\Core\AppLogger::instance()->error($e);
            return Response::fail('danger', 'Cập nhật hồ sơ không thành công!');
        }
    }

    public function updateAvatar(array $file): array {
        $profile = $this->getProfile();

        $upload = FileUploader::upload($file, 'avatars');

        if (!$upload['check'])
            return Response::fail('warning', $upload['message']);

        try {
            $this->pdo->beginTransaction();
            $this->userModel->update($profile['id'], ['avatar' => $upload['path']]);
            $this->pdo->commit();

            FileUploader::remove($profile['avatar'] ?? '');
            return Response::success('Cập nhật ảnh thành công!', ['avatar' => $upload['path']]);

        } catch (\Throwable $e) {
            if ($this->pdo->inTransaction())
                $this->pdo->rollBack();

            FileUploader::remove($upload['path']);

            \App\Core\AppLogger::instance()->error($e);
            return Response::fail('danger', 'Cập nhật ảnh thất bại!');
        }
    }

    public function changePassword($input): array {
        $profile = $this->getProfile();
        $isPasswordSet = (bool)($profile['is_password_set'] ?? 1);

        $rules = [
            'new_pass' => 'required|min:6|max:20',
            'password_confirm' => 'required|matches:new_pass',
        ];
        
        if ($isPasswordSet)
            $rules['current_pass'] = 'required|min:6|max:20';

        if (!$this->validator->validate($input, $rules))
            return Response::fail('warning', $this->validator->getFirstError());

        $updateData = $this->validator->getData();
        if ($isPasswordSet && !password_verify($updateData['current_pass'], $profile['password_hash'])) {
            return Response::fail('warning', 'Mật khẩu hiện tại không chính xác!');
        }

        try {
            $this->pdo->beginTransaction();
            $this->userModel->update($profile['id'], ['password_hash' => password_hash($updateData['new_pass'], PASSWORD_DEFAULT), 'is_password_set' => 1]);
            $this->pdo->commit();

            return Response::success('Đổi mật khẩu thành công!');

        } catch (\Throwable $e) {
            if ($this->pdo->inTransaction())
                $this->pdo->rollBack();

            \App\Core\AppLogger::instance()->error($e);
            return Response::fail('danger', 'Đổi mật khẩu không thành công!');
        }
    }
}