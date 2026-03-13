<?php
namespace App\Services;

use App\Core\Auth;
use App\Core\BaseService;
use App\Core\FileUploader;
use App\Models\User;

final class ProfileService extends BaseService {
    private User $userModel;

    public function __construct() {
        parent::__construct();
        $this->userModel = new User($this->pdo);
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
            $newValue = isset($input[$field]) ? trim($input[$field]) : '';

            if ($oldValue !== $newValue) {
                if ($oldValue !== '' && $newValue === '')
                    return $this->fail('warning', 'Thông tin nhập vào không hợp lệ!');

                if ($newValue !== '') {
                    $activeRules[$field] = $rule;
                    $updateData[$field] = $newValue;
                }
            }
        }

        if (empty($updateData)) 
           return $this->fail('warning', 'Bạn chưa thay đổi thông tin nào!');
        
        if (!empty($activeRules))
            if ($this->validate($updateData, $activeRules))
                return $this->fail('warning', $this->validator->getFirstError());

        try {
            $this->begin();

            if (isset($updateData['phone']) && $this->userModel->findByPhone($updateData['phone'])) {
                $this->rollback();
                return $this->fail('warning', 'Số điện thoại đã được sử dụng!');
            }

            $this->userModel->update($profile['id'], $updateData);
            $this->commit();

            return $this->success('Cập nhật hồ sơ thành công');
        } catch (\Throwable $e) {
            $this->rollback();

            $this->logException($e);
            return $this->fail('danger', 'Cập nhật hồ sơ không thành công!');
        }
    }

    public function updateAvatar(array $file): array {
        $profile = $this->getProfile();

        $upload = FileUploader::upload($file, 'avatars');
        if (!$upload['check'])
            return $this->fail('warning', $upload['message']);

        try {
            $this->begin();
            $this->userModel->update($profile['id'], ['avatar' => $upload['path']]);
            $this->pdo->commit();

            FileUploader::remove($profile['avatar'] ?? '');
            return $this->success('Cập nhật ảnh thành công!', ['avatar' => $upload['path']]);
        } catch (\Throwable $e) {
            $this->rollBack();

            FileUploader::remove($upload['path']);

            $this->logException($e);
            return $this->fail('danger', 'Cập nhật ảnh thất bại!');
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

        $validationError = $this->validate($input, $rules);
        if ($validationError) return $validationError;

        $updateData = $this->validatedData();
        if ($isPasswordSet && !password_verify($updateData['current_pass'], $profile['password_hash']))
            return $this->fail('warning', 'Mật khẩu hiện tại không chính xác!');

        try {
            $this->begin();
            $this->userModel->update($profile['id'], ['password_hash' => password_hash($updateData['new_pass'], PASSWORD_DEFAULT), 'is_password_set' => 1]);
            $this->commit();

            return $this->success('Đổi mật khẩu thành công!');
        } catch (\Throwable $e) {
            $this->rollBack();

            $this->logException($e);
            return $this->fail('danger', 'Đổi mật khẩu không thành công!');
        }
    }
}