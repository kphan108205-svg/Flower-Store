<?php
$users = $data['users'] ?? [];
?>
<div class="container-fluid">
    <section class="admin-section">
        <div class="admin-card admin-toolbar">
            <div class="admin-toolbar__row">
                <div class="admin-toolbar__left">
                    <form class="admin-form">
                        <div class="admin-form__field">
                            <label class="admin-form__label" for="uSearch">Tìm kiếm</label>
                            <input id="uSearch" class="form-control admin-form__control" type="search" placeholder="Tên, email, số điện thoại..." />
                        </div>

                        <div class="admin-form__field">
                            <label class="admin-form__label" for="uRole">Vai trò</label>
                            <select id="uRole" class="form-select admin-form__control">
                                <option value="">Tất cả</option>
                                <option value="admin">Quản trị viên</option>
                                <option value="customer">Khách hàng</option>
                            </select>
                        </div>

                        <div class="admin-form__field">
                            <label class="admin-form__label" for="uStatus">Trạng thái</label>
                            <select id="uStatus" class="form-select admin-form__control">
                                <option value="">Tất cả</option>
                                <option value="1">Hoạt động</option>
                                <option value="0">Bị khóa</option>
                            </select>
                        </div>

                        <div class="admin-form__actions">
                            <button class="btn btn-primary admin-btn admin-btn--primary" type="button">Lọc</button>
                            <button class="btn btn-outline-secondary admin-btn admin-btn--ghost" type="button">Reset</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <section class="admin-section">
        <div class="admin-card">
            <div class="admin-card__header">
                <div class="admin-card__title">Danh sách tài khoản</div>
            </div>

            <div class="admin-card__body">
                <div class="table-responsive admin-table">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Người dùng</th>
                                <th>Email</th>
                                <th>Số điện thoại</th>
                                <th>Vai trò</th>
                                <th>Trạng thái</th>
                                <th>Ngày tạo</th>
                                <th class="text-end">Hành động</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php if (empty($users)): ?>
                                <tr>
                                    <td colspan="7" class="text-center text-muted">Chưa có tài khoản nào.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($users as $user): ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="admin-thumb" style="width: 48px; height: 48px;">
                                                    <img src="<?= htmlspecialchars($user['avatar'] ?? '') ?>" alt="Avatar">
                                                </div>
                                                <div>
                                                    <div style="font-weight: 900;"><?= htmlspecialchars($user['full_name'] ?? '') ?></div>
                                                    <div style="font-size: 1.2rem; color: var(--admin-text-muted); margin-top: 2px;"><?= (int)($user['id'] ?? 0) ?></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td><?= htmlspecialchars($user['email'] ?? '') ?></td>
                                        <td><?= htmlspecialchars($user['phone'] ?? '') ?></td>
                                        <td>
                                            <?php $role = $user['role'] ?? 'customer'; ?>
                                            <span class="admin-badge admin-badge--<?= $role === 'admin' ? 'info' : 'secondary' ?>">
                                                <?= $role === 'admin' ? 'Quản trị viên' : 'Khách hàng' ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php $isActive = (int)($user['is_active'] ?? 1); ?>
                                            <span class="admin-badge admin-badge--<?= $isActive === 1 ? 'success' : 'muted' ?>">
                                                <?= $isActive === 1 ? 'Hoạt động' : 'Bị khóa' ?>
                                            </span>
                                        </td>
                                        <td><?= htmlspecialchars($usr['created_at'] ?? '') ?></td>
                                        <td class="text-end">
                                            <?php if ((int)($user['is_active'] ?? 1) === 1): ?>
                                                <form class="d-inline" action="/admin/users/lock" method="POST">
                                                    <input type="hidden" name="_csrf" value="<?= htmlspecialchars(\App\Core\Csrf::token('admin_users')) ?>">
                                                    <input type="hidden" name="id" value="<?= (int)($user['id'] ?? 0) ?>">
                                                    <button class="btn btn-sm btn-outline-danger admin-btn" type="submit">
                                                        <i class="fa-solid fa-lock"></i>
                                                    </button>
                                                </form>
                                            <?php else: ?>
                                                <form class="d-inline" action="/admin/users/unlock" method="POST">
                                                    <input type="hidden" name="_csrf" value="<?= htmlspecialchars(\App\Core\Csrf::token('admin_users')) ?>">
                                                    <input type="hidden" name="id" value="<?= (int)($user['id'] ?? 0) ?>">
                                                    <button class="btn btn-sm btn-outline-success admin-btn" type="submit">
                                                        <i class="fa-solid fa-unlock"></i>
                                                    </button>
                                                </form>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div class="admin-pagination">
                    <nav class="admin-pagination__nav">
                        <ul class="pagination mb-0">
                            <li class="page-item disabled"><a class="page-link" href="#">Trước</a></li>
                            <li class="page-item active"><a class="page-link" href="#">1</a></li>
                            <li class="page-item"><a class="page-link" href="#">2</a></li>
                            <li class="page-item"><a class="page-link" href="#">3</a></li>
                            <li class="page-item"><a class="page-link" href="#">Sau</a></li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </section>
</div>