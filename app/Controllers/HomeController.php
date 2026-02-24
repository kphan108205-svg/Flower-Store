<?php
namespace App\Controllers;

use App\Core\View;
use Exception;

class HomeController {
    public function index(): void {
        View::renderLayout(
            'user.home',
            'layouts.user.main', 
            [],
            [],
            ['/assets/js/home.js'],
        );
    }
}