<?php
use App\Core\View;
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Trang chủ • FlowerCorner</title>

    <link rel="shortcut icon" href="./assets/image/logo/logo-icon.png"/>
    <link rel="stylesheet" href="./assets/font/font-awesome/css/all.css"/>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"/>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com"/>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"/>

    <!-- CSS -->
    <link rel="stylesheet" href="./assets/css/global.css"/>
    <link rel="stylesheet" href="./assets/css/components.css"/>
    <link rel="stylesheet" href="./assets/css/layout.css"/>
    <link rel="stylesheet" href="./assets/css/main.css"/>
    <link rel="stylesheet" href="./assets/css/responsive.css"/>
</head>

<body id="body">
    <!-- Topbar -->
    <?php View::include('partials.user.topbar'); ?>   

    <!-- Header -->
    <?php View::include('partials.user.header'); ?>

    <main>
        <?php require $contentFile; ?>
    </main>

    <?php View::include('partials.user.footer'); ?>
    <?php View::include('partials.user.chat'); ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <?php if (!empty($pageScripts)): ?>
        <?php foreach($pageScripts as $src): ?>
            <script src="<?= htmlspecialchars($src, ENT_QUOTES, 'UTF-8') ?>"></script>
        <?php endforeach ?>
    <?php endif; ?>
</body>
</html>