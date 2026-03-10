<?php
namespace App\Controllers;

use App\Core\View;
use App\Core\Csrf;
use App\Core\Guard;
use App\Services\ProfileService;

final class ProfileController {
    private ProfileService $profileService;
    private Csrf $csrf;

    public function __construct() {
        $this->profileService = new ProfileService();
        $this->csrf = new Csrf();
        
        if (!Guard::authOnly()['check']) {
            header('Location: /');
            exit;
        }
    }

    public function showProfile(array $notification = []): void {
        View::renderLayout(
            'pages.user.profile',
            [
                'profile'      => $this->profileService->getProfile(),
                'notification' => $notification,
            ],
            'layouts.user.main',
            [
                'title'    => 'Thông tin tài khoản',
                'scripts'  => ['/assets/js/user-profile.js'],
                'showChat' => false,
            ]
        );
    }

    public function updateProfile(): void {
        $verifyResult = $this->csrf->verify('profile', $_POST['_csrf'] ?? '');
        if (!$verifyResult['check']) {
            $this->showProfile(['type' => $verifyResult['type'], 'message' => $verifyResult['message']]);
            return;
        }

        $result = $this->profileService->updateProfile($_POST);

        $this->showProfile($result['notification']);
        return;
    }

    public function updateAvatar(): void {
        $verifyResult = $this->csrf->verify('profile', $_POST['_csrf'] ?? '');
        if (!$verifyResult['check']) {
            $this->showProfile(['type' => $verifyResult['type'], 'message' => $verifyResult['message']]);
            return;
        }

        $result = $this->profileService->updateAvatar($_FILES['avatar']);

        $this->showProfile($result['notification']);
        return;
    }

    public function updatePassword(): void {
        $verifyResult = $this->csrf->verify('profile', $_POST['_csrf'] ?? '');
        if (!$verifyResult['check']) {
            $this->showProfile(['type' => $verifyResult['type'], 'message' => $verifyResult['message']]);
            return;
        }

        $result = $this->profileService->changePassword($_POST);

        $this->showProfile($result['notification']);
        return;
    }
}