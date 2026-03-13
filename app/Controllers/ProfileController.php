<?php
namespace App\Controllers;

use App\Core\BaseController;
use App\Core\View;
use App\Services\ProfileService;

final class ProfileController extends BaseController {
    private ProfileService $profileService;

    public function __construct() {
        $this->profileService = new ProfileService();
        $this->requireAuth();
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
        if (!$this->verifyCsrf('profile', $_POST['_csrf'] ?? '')) {
            $this->showProfile();
            return;
        }

        $result = $this->profileService->updateProfile($_POST);

        $this->flashAndRedirect($result['notification'], '/profile');
    }

    public function updateAvatar(): void {
        if (!$this->verifyCsrf('profile', $_POST['_csrf'] ?? '')) {
            $this->showProfile();
            return;
        }

        $result = $this->profileService->updateAvatar($_FILES['avatar']);

        $this->flashAndRedirect($result['notification'], '/profile');
    }

    public function updatePassword(): void {
        if (!$this->verifyCsrf('profile', $_POST['_csrf'] ?? '')) {
            $this->showProfile();
            return;
        }

        $result = $this->profileService->changePassword($_POST);

        $this->flashAndRedirect($result['notification'], '/profile');
    }
}