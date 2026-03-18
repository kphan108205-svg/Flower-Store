<?php
use App\Core\View;

$notification = $data['notification'] ?? [];

if (!empty($_SESSION['flash_notification'])) {
    $notification = $_SESSION['flash_notification'];
    unset($_SESSION['flash_notification']);
}

?>
<!DOCTYPE html>
<html lang="vi">
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>
        <?= htmlspecialchars($meta['title']) ?>
    </title>

    <link rel="shortcut icon" href="/assets/images/logo/logo-icon.png"/>
    <link rel="stylesheet" href="/assets/font/font-awesome/css/all.css"/>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"/>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com"/>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"/>

    <!-- Swiper -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <!-- CSS -->
    <link rel="stylesheet" href="/assets/css/global.css"/>
    <link rel="stylesheet" href="/assets/css/components.css"/>
    <link rel="stylesheet" href="/assets/css/layout.css"/>
    <link rel="stylesheet" href="/assets/css/main.css"/>
    <link rel="stylesheet" href="/assets/css/responsive.css"/>
    <?php View::renderStyles($meta['styles']); ?>
</head>

<body id="body">
    <?php if (!empty($notification)): ?>
        <div class="notification position-fixed top-0 end-0 p-4" style="z-index: 9999">
            <div class="notification__alert 
                        alert 
                        alert-<?= htmlspecialchars($notification['type'])  ?> 
                        shadow mb-3">
                <div class="notification__content d-flex align-items-center">
                    <span class="notification__message">
                        <?= htmlspecialchars($notification['message']) ?>
                    </span>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Topbar -->
    <?php View::partial('partials.user.topbar'); ?>

    <!-- Header -->
    <?php View::partial('partials.user.header', [], $data); ?>

    <main class="main">
        <?= $content; ?>
    </main>

    <!-- Footer -->
    <?php View::partial('partials.user.footer'); ?>
    <?php if ($meta['showChat']): ?>
        <?php View::partial('partials.user.chat'); ?>
    <?php endif; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/assets/js/notification-helper.js"></script>
    <script src="/assets/js/auth-logout.js"></script>
    <script src="/assets/js/user-chat.js"></script>
    <?php View::renderScripts($meta['scripts']); ?>
</body>

</html>