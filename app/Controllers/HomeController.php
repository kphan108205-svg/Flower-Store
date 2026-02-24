<?php
namespace App\Controllers;

use App\Core\View;

class HomeController {
    public function index(): void {
        View::renderLayout(
            'Trang chủ',
            'user.home',
            'layouts.user.main', 
            [],
            [],
            ['/assets/js/pages/home.js'],
        );
    }
}