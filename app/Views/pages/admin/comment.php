<?php
$comments = $data['comments'] ?? [];
$filters = $data['filters'] ?? [];
$paginator = $data['paginator'] ?? null;
?>
<div class="container-fluid">
    <section class="admin-section">
        <div class="admin-card admin-toolbar">
            <div class="admin-toolbar__row">
                <div class="admin-toolbar__left">
                    <form class="admin-form" action="/admin/comments" method="GET">
                        <div class="admin-form__field">
                            <label class="admin-form__label" for="uKeyword">Tìm kiếm</label>
                            <input id="cKeyword" name="keyword" class="form-control admin-form__control" type="search" placeholder="Tên, email, số điện thoại..." valaue="<?= htmlspecialchars($filters['keyword'] ?? '') ?>" />
                        </div>

                        <div class="admin-form__field">
                            <label class="admin-form__label" for="cStatus">Trạng thái</label>
                            <select id="uStatus" name="status" class="form-select admin-form__control">
                                <option value="" <?= (($filters['status'] ?? '') === '') ? 'selected' : '' ?>>Tất cả</option>
                                <option value="pending" <?= (($filters['status'] ?? '') === 'pending') ? 'selected' : '' ?>>Chờ duyệt</option>
                                <option value="visible" <?= (($filters['status'] ?? '') === 'visible') ? 'selected' : '' ?>>Đang hiển thị</option>
                                <option value="hidden" <?= (($filters['status'] ?? '') === 'hidden') ? 'selected' : '' ?>>Đã ẩn</option>
                            </select>
                        </div>

                        <div class="admin-form__actions">
                            <button class="btn btn-primary admin-btn admin-btn--primary" type="submit">Lọc</button>
                            <a class="btn btn-outline-secondary admin-btn admin-btn--ghost" href="/admin/comments">Reset</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <section class="admin-section">
        <div class="admin-card">
            <div class="admin-card__header">
                <div class="admin-card__title">Danh sách bình luận</div>
                <div class="admin-card__actions">
                    <div class="admin-hint">Chỉ bình luận “Đang hiển thị” mới xuất hiện ở trang sản phẩm</div>
                </div>
            </div>

            <div class="admin-card__body">
                <div class="table-responsive admin-table">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Người dùng</th>
                                <th>Bình luận</th>
                                <th>Trạng thái</th>
                                <th>Ngày</th>
                                <th class="text-end">Hành động</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php if (empty($comments)): ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted">Chưa có bình luận.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($comments as $comment): ?>
                                    <?php
                                    $statusText = match ($comment['status'] ?? '') {
                                        'pending' => 'Chờ duyệt',
                                        'visible' => 'Đang hiển thị',
                                        'hidden'  => 'Đã ẩn',
                                        default   => 'Không xác định',
                                    };

                                    $statusClass = match ($comment['status'] ?? '') {
                                        'pending' => 'warning',
                                        'visible' => 'success',
                                        'hidden'  => 'muted',
                                        default   => 'secondary',
                                    };
                                    ?>

                                    <tr>
                                        <td>
                                            <div class="admin-comment">
                                                <div class="admin-comment__meta">
                                                    <span><strong><?= htmlspecialchars($comment['full_name'] ?? '') ?></strong></span>
                                                    <span><?= htmlspecialchars($comment['email']) ?></span>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="admin-comment">
                                                <div class="admin-comment__content">
                                                    <?= htmlspecialchars($comment['content'] ?? '') ?>
                                                </div>
                                                <div class="admin-comment__meta">
                                                    <span class="admin-comment__product">Sản phẩm:</span>
                                                    <span><?= htmlspecialchars($comment['product_name'] ?? 'Không xác định') ?></span>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <span class="admin-badge admin-badge--<?= htmlspecialchars($statusClass) ?>">
                                                <?= htmlspecialchars($statusText) ?>
                                            </span>
                                        </td>

                                        <td><?= htmlspecialchars($comment['created_at']) ?></td>

                                        <td class="text-end">
                                            <div class="admin-page-comments__actions">
                                                <?php if (($comment['status'] ?? '') === 'pending'): ?>
                                                    <form class="d-inline" action="/admin/comments/show" method="POST">
                                                        <input type="hidden" name="_csrf" value="<?= htmlspecialchars(\App\Core\Csrf::token('admin_comments')) ?>">
                                                        <input type="hidden" name="id" value="<?= htmlspecialchars($comment['id']) ?>">
                                                        <button class="btn btn-sm btn-primary admin-btn admin-btn--primary" type="submit">
                                                            Hiển thị
                                                        </button>
                                                    </form>

                                                    <form class="d-inline" action="/admin/comments/hide" method="POST">
                                                        <input type="hidden" name="_csrf" value="<?= htmlspecialchars(\App\Core\Csrf::token('admin_comments')) ?>">
                                                        <input type="hidden" name="id" value="<?= htmlspecialchars($comment['id']) ?>">
                                                        <button class="btn btn-sm btn-outline-danger admin-btn admin-btn--danger" type="submit">
                                                            Ẩn
                                                        </button>
                                                    </form>
                                                <?php elseif (($comment['status'] ?? '') === 'visible'): ?>
                                                    <form class="d-inline" action="/admin/comments/hide" method="POST">
                                                        <input type="hidden" name="_csrf" value="<?= htmlspecialchars(\App\Core\Csrf::token('admin_comments')) ?>">
                                                        <input type="hidden" name="id" value="<?= htmlspecialchars($comment['id']) ?>">
                                                        <button class="btn btn-sm btn-outline-danger admin-btn admin-btn--danger" type="submit">
                                                            Ẩn
                                                        </button>
                                                    </form>
                                                <?php elseif (($comment['status'] ?? '') === 'hidden'): ?>
                                                    <form class="d-inline" action="/admin/comments/show" method="POST">
                                                        <input type="hidden" name="_csrf" value="<?= htmlspecialchars(\App\Core\Csrf::token('admin_comments')) ?>">
                                                        <input type="hidden" name="id" value="<?= htmlspecialchars($comment['id']) ?>">
                                                        <button class="btn btn-sm btn-primary admin-btn admin-btn--primary" type="submit">
                                                            Hiển thị
                                                        </button>
                                                    </form>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <?php if (!empty($comments) && !empty($paginator)): ?>
                    <div class="admin-pagination-wrap mt-4">
                        <?= $paginator ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
</div>