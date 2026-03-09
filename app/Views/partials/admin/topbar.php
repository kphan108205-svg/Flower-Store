<header class="admin__topbar">
    <div class="admin-topbar">
        <div class="admin-topbar__left">
            <button type="button" class="admin-topbar__toggle" data-admin-toggle="sidebar" aria-label="Toggle sidebar">
                <span class="admin-topbar__toggle-icon">
                    <i class="fa-solid fa-bars"></i>
                </span>
            </button>
            <div class="admin-topbar__title-wrap">
                <h1 class="admin-topbar__title"><?= htmlspecialchars($meta['topbar-title'] ?? '') ?></h1>
                <div class="admin-topbar__subtitle"><?=  htmlspecialchars($meta['topbar-subtitle'] ?? '') ?></div>
            </div>
        </div>
    </div>
</header>