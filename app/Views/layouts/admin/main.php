<?php
use App\Core\View;

$notification = $data['notification'] ?? [];

if (!empty($_SESSION['flash_notification'])) {
    $notification = $_SESSION['flash_notification'];
    unset($_SESSION['flash_notification']);
}
?>

<!Doctype html>
<html lang="vi">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>
        <?= htmlspecialchars($meta['title']) ?>
    </title>

    <link rel="shortcut icon" href="/assets/image/logo/logo-icon.png"/>
    <link rel="stylesheet" href="/assets/font/font-awesome/css/all.css"/>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"/>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com"/>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"/>

    <!-- CSS -->
    <link rel="stylesheet" href="/assets/css/admin-global.css"/>
    <link rel="stylesheet" href="/assets/css/admin-layout.css"/>
    <link rel="stylesheet" href="/assets/css/admin-components.css"/>
    <link rel="stylesheet" href="/assets/css/admin-main.css"/>
    <link rel="stylesheet" href="/assets/css/admin-responsive.css"/>
    <?php View::renderStyles($meta['styles']) ?>
</head>

<body class="admin">
    <?php if (!empty($notification)): ?>
        <div class="notification position-fixed top-0 end-0 p-4" style="z-index: 9999">
            <div class="notification__alert 
                        notification__alert--<?= htmlspecialchars($notification['type'])  ?> 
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

    <div class="admin__app">
        <!-- Sidebar -->
        <?php View::partial('partials.admin.sidebar') ?>

        <div class="admin__main">
            <!-- Topbar -->
            <?php View::partial('partials.admin.topbar', ['topbar-title' => $meta['topbar-title'], 'topbar-subtitle' => $meta['topbar-subtitle']]) ?>

            <main class="admin__content">
                <?= $content; ?>
            </main>

            <!-- Footer -->
            <?php View::partial('partials.admin.footer') ?>

        </div>
    </div>
    scip
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/assets/js/admin-sidebar.js"></script>
    <script src="/assets/js/notification-helper.js"></script>
    <?php View::renderScripts($meta['scripts']); ?>
</body>

</html>