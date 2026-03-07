<?php
namespace App\Controllers;

use App\Core\View;
use App\Core\Csrf;
use App\Core\Guard;
use App\CoreGuard;

final class DashboardController {
    public function index(): void {
        if (!Guard::adminOnly()['check']) {
            header('Location: /');
            exit;
        }

        View::renderLayout(
            'pages.admin.dashboard',
            [],
            'layouts.admin.main',
            [
                'title' => 'Admin - Dashboard',
            ],
        );
    }
}