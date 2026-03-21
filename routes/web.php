<?php
use App\Controllers\HomeController;
use App\Controllers\ProductController;
use App\Controllers\CartController;
use App\Controllers\OrderController;
use App\Controllers\AuthController;
use App\Controllers\ProfileController;

use App\Controllers\AdDashboardController;
use App\Controllers\AdProductController;
use App\Controllers\AdCategoryController;
use App\Controllers\AdOrderController;
use App\Controllers\AdUserController;
use App\Controllers\AdCommentController;

use App\Controllers\PaymentController;

// User
$router->get('/', [HomeController::class, 'index']);
$router->get('/products', [ProductController::class, 'showProducts']);
$router->get('/products/product-detail', [ProductController::class, 'showDetail']);
$router->post('/products/product-comment', [ProductController::class, 'postComment']);

$router->get('/cart', [CartController::class, 'showCart']);
$router->post('/cart/add', [CartController::class, 'addToCart']);
$router->post('/cart/update-quantity', [CartController::class, 'updateQuantity']);
$router->post('/cart/remove-selected', [CartController::class, 'removeSelected']);

$router->get('/order', [OrderController::class, 'showOrder']);
$router->post('/order/place', [OrderController::class, 'placeOrder']);
$router->post('/order/prepare', [OrderController::class, 'prepareOrder']);
$router->get('/order/my-orders', [OrderController::class, 'showMyOrders']);
$router->post('/order/confirm-received', [OrderController::class, 'confirmReceived']);
$router->post('/order/cancel', [OrderController::class, 'cancelOrder']);
$router->get('/order/pay', [OrderController::class, 'pay']);

$router->get('/register', [AuthController::class, 'showRegister']);
$router->post('/register', [AuthController::class, 'register']);
$router->get('/login', [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'login']);
$router->post('/logout', [AuthController::class, 'logout']);

$router->get('/register/google', [AuthController::class, 'googleRegisterRedirect']);
$router->get('/register/google/callback', [AuthController::class, 'googleRegisterCallback']);
$router->get('/login/google', [AuthController::class, 'googleLoginRedirect']);
$router->get('/login/google/callback', [AuthController::class, 'googleLoginCallback']);

$router->get('/forgot-password', [AuthController::class, 'showForgotPassword']);
$router->post('/forgot-password', [AuthController::class, 'sendForgotPasswordOtp']);
$router->get('/reset-password', [AuthController::class, 'showResetPassword']);
$router->post('/reset-password', [AuthController::class, 'resetPassword']);

$router->get('/profile', [ProfileController::class, 'showProfile']);
$router->post('/profile', [ProfileController::class, 'updateProfile']);
$router->post('/profile/update-avatar', [ProfileController::class, 'updateAvatar']);
$router->post('/profile/change-password', [ProfileController::class, 'updatePassword']);

// Admin
$router->get('/admin/dashboard', [AdDashboardController::class, 'index']);
$router->get('/admin/products', [AdProductController::class, 'showProducts']);
$router->post('/admin/products/create', [AdProductController::class, 'create']);
$router->post('/admin/products/update', [AdProductController::class, 'update']);
$router->post('/admin/products/hide', [AdProductController::class, 'hide']);
$router->post('/admin/products/unhide', [AdProductController::class, 'unhide']);

$router->post('/admin/categories/create', [AdCategoryController::class, 'create']);
$router->post('/admin/categories/update', [AdCategoryController::class, 'update']);
$router->post('/admin/categories/hide', [AdCategoryController::class, 'hide']);
$router->post('/admin/categories/unhide', [AdCategoryController::class, 'unhide']);

$router->get('/admin/orders', [AdOrderController::class, 'showOrders']);
$router->get('/admin/orders/detail', [AdOrderController::class, 'showDetail']);
$router->post('/admin/orders/update-status', [AdOrderController::class, 'updateStatus']);

$router->get('/admin/users', [AdUserController::class, 'showUsers']);
$router->post('/admin/users/lock', [AdUserController::class, 'lock']);
$router->post('/admin/users/unlock', [AdUserController::class, 'unlock']);

$router->get('/admin/comments', [AdCommentController::class, 'showComments']);
$router->post('/admin/comments/show', [AdCommentController::class, 'show']);
$router->post('/admin/comments/hide', [AdCommentController::class, 'hide']);

$router->get('/payment/webhook', [PaymentController::class, 'webhookPing']);
$router->post('/payment/webhook', [PaymentController::class, 'webhook']);