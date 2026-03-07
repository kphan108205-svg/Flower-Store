<?php
use App\Core\View;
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
    <div class="admin__app">
        <!-- Sidebar -->
        <?php View::partial('partials.admin.sidebar') ?>

        <div class="admin__main">
            <!-- Topbar -->
            <?php View::partial('partials.admin.topbar') ?>

            <main class="admin__content">
                <?= $content; ?>
            </main>

            <!-- Footer -->
            <?php View::partial('partials.admin.footer') ?>

        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/assets/js/admin-sidebar.js"></script>
    <?php View::renderScripts($meta['scripts']); ?>
</body>

</html>