<?php
namespace App\Controllers;

use App\Core\View;

class HomeController {
    public function index(): void {
        View::renderLayout(
            'pages.user.home',
            [],
            'layouts.user.main', 
            [
                'title' => 'Trang chủ',
                'scripts' => [ 'assets/js/home.js' ],
            ],
        );
    }
}