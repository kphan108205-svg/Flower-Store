<?php
namespace App\Controllers;

use App\Core\View;

final class HomeController {
    public function index(): void {
        View::renderLayout(
            'pages.user.home',
            [],
            'layouts.user.main', 
            [
                'title' => 'Trang chủ',
                'scripts' => ['assets/js/showChat.js'],
            ],
        );
    }
}