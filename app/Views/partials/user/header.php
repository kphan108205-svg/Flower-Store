<?php
$homeCategories = $data['homeCategories'] ?? [];
?>
<header class="header sticky-top">
    <div class="container">
        <div class="site-header row align-items-center py-3 g-3">
            <!-- Logo -->
            <div class="col-7 col-md-4 col-lg-3">
                <a class="brand" href="/" aria-label="FlowerCorner">
                    <img class="brand__logo img-fluid" src="/assets/images/logo/shop-hoa-tuoi-flowercorner-logo.png.webp" alt="FlowerCorner"/>
                </a>
            </div>

            <!-- Search -->
            <div class="col-12 col-lg-6 order-3 order-lg-2">
                <form class="search" action="/products" method="GET">
                    <div class="search__group input-group">
                        <input class="search__input form-control" name="keyword" type="text" placeholder="Tìm bó hoa..." value="<?= htmlspecialchars($_GET['keyword'] ?? '') ?>"/>
                        <button class="search__btn" type="submit">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Quick actions -->
            <div class="col-5 col-md-8 col-lg-3 order-2 order-lg-3">
                <div class="quick-actions d-flex justify-content-end align-items-center gap-2">
                    <a href="#" class="quick-actions__social quick-actions__social--facebook" title="Facebook">
                        <i class="fa-brands fa-facebook"></i>
                    </a>
                    <a href="#" class="quick-actions__social quick-actions__social--instagram" title="Instagram">
                        <i class="fa-brands fa-instagram"></i>
                    </a>
                    <a href="#" class="quick-actions__social quick-actions__social--x" title="X">
                        <i class="fa-brands fa-x-twitter"></i>
                    </a>

                    <a href="/cart" class="quick-actions__cart">
                        <i class="fa-solid fa-bag-shopping"></i>
                        <!-- <span class="quick-actions__badge badge rounded-pill text-bg-danger ms-1">2</span> -->
                    </a>
                </div>
            </div>
        </div>

        <!-- Nav -->
        <nav class="site-nav navbar navbar-expand-lg">
            <button class="site-nav__toggle navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false">
                <i class="fa-solid fa-bars"></i>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="site-nav__list navbar-nav gap-lg-2">
                    <?php foreach ($homeCategories as $parent): ?>
                        <?php if (!empty($parent['children'])): ?>
                            <li class="site-nav__item nav-item dropdown">
                                <a class="site-nav__link nav-link dropdown-toggle" href="/products?parent=<?= urlencode($parent['slug']) ?>" role="button" data-bs-toggle="dropdown">
                                    <?= htmlspecialchars($parent['name'] ?? '') ?>
                                </a>
                                <ul class="dropdown-menu site-nav__dropdown">
                                    <?php foreach ($parent['children'] as $child): ?>
                                        <li>
                                            <a class="dropdown-item site-nav__dropdown-item" href="/products?category=<?= urlencode($child['slug']) ?>">
                                                <?= htmlspecialchars($child['name']) ?>
                                            </a>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </li>
                        <?php else: ?>
                             <li class="site-nav__item nav-item">
                                <a class="site-nav__link nav-link" href="/products?parent=<?= urlencode($parent['slug']) ?>">
                                    <?= htmlspecialchars($parent['name']) ?>
                                </a>
                            </li>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </ul>
            </div>
        </nav>
    </div>
</header>