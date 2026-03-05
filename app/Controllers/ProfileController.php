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
    }

    public function showProfile(): void {
        $customer = Guard::authOnly();
        if (!$customer['check']) {
            header('Location: /');
            exit;
        }

        $result = $this->profileService->getProfile();

        View::renderLayout(
            'pages.user.profile',
            [
                'profile' => $result,
            ],
            'layouts.user.main',
            [
                'title' => 'Hồ sơ',
                'showChat' => false,
            ]
        );
    }
}