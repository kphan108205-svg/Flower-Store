<?php
namespace App\Controllers;

use App\Core\BaseController;
use App\Core\View;
use App\Services\HomeService;

final class HomeController extends BaseController {
    private HomeService $homeService;

    public function __construct() {
        $this->homeService = new HomeService;
    }

    public function index(): void {
        View::renderLayout(
            'pages.user.home',
            [
                'homeCategories'   => $this->homeService->getHomeCategories(),
                'featuredProducts' => $this->homeService->getFeaturedProducts(),
                'saleProducts'     => $this->homeService->getSaleProducts(),
                'homeReviews'       => $this->homeService->getHomeReviews(),
            ],
            'layouts.user.main', 
            [
                'title' => 'Trang chủ',
            ],
        );
    }
}