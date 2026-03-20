<div class="topbar">
    <div class="container">
        <div class="topbar__inner d-flex flex-wrap align-items-center justify-content-between">
            <div class="topbar__left d-flex align-items-center gap-2">
                <span class="topbar__label">Hotline:</span>
                <a class="topbar__hotline" href="tel:0948981867">
                    <i class="fa-solid fa-phone"></i> 0948981867
                </a>
            </div>

            <div class="topbar__right d-flex align-items-center gap-3">
                <div class="dropdown">
                    <a class="topbar__link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        <i class="fa-solid fa-user me-1"></i>
                        <span class="d-none d-md-inline">Tài khoản</span>
                    </a>
                    <ul class="topbar__dropdown dropdown-menu">
                        <?php if (!isset($_SESSION['auth'])): ?>
                            <li><a class="topbar__dropdown-item dropdown-item" href="/register">Đăng ký</a></li>
                            <li><a class="topbar__dropdown-item dropdown-item" href="/login">Đăng nhập</a></li>
                        <?php elseif (isset($_SESSION['auth'])): ?>
                            <li><a class="topbar__dropdown-item dropdown-item" href="/profile">Hồ sơ</a></li>
                            <?php if (\App\Core\Auth::isAdmin()): ?>
                                <li><a class="topbar__dropdown-item dropdown-item" href="/admin/dashboard">Quản trị viên</a></li>
                            <?php endif; ?>
                            <li><a class="topbar__dropdown-item dropdown-item" href="/order/my-orders">Đơn hàng</a></li>
                            <li><a id="logoutLink" class="topbar__dropdown-item dropdown-item" href="#">Đăng xuất</a></li>
                            <form id="logoutForm" action="/logout" method="POST">
                                <input type="hidden" name="_csrf" value="<?= htmlspecialchars(\App\Core\Csrf::token('logout')); ?>">
                            </form>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
    