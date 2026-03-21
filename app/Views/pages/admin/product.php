<?php
$products = $data['products'] ?? [];
$parentCategories = $data['parentCategories'] ?? [];
$childCategories = $data['childCategories'] ?? [];
$filters = $data['filters'] ?? [];
$paginator = $data['paginator'] ?? null;

$openModal = $_SESSION['open_modal'] ?? '';
unset($_SESSION['open_modal']);
?>
<div class="container-fluid">
    <section class="admin-section">
        <div class="admin-card admin-toolbar">
            <div class="admin-toolbar__row">
                <div class="admin-toolbar__left">
                    <form class="admin-form" action="/admin/products" method="GET">
                        <div class="admin-form__field">
                            <label class="admin-form__label" for="pSearch">Tìm kiếm</label>
                            <input id="pSearch" name="keyword" class="form-control admin-form__control" type="search" placeholder="Tên sản phẩm..." value="<?= htmlspecialchars($filters['keyword']) ?>" />
                        </div>

                        <div class="admin-form__field">
                            <label class="admin-form__label" for="pCategory">Danh mục</label>
                            <select id="pCategory" name="category_id" class="form-select admin-form__control">
                                <option value="">Tất cả</option>
                                <?php foreach ($parentCategories as $parent): ?>
                                    <?php if (empty($childCategories[$parent['id']])) continue; ?>
                                    <optgroup label="<?= htmlspecialchars($parent['name']) ?>">
                                        <?php foreach ($childCategories[$parent['id']] as $child): ?>
                                            <option value="<?= (int)$child['id'] ?>" <?= (string)$filters['category_id'] === (string)$child['id'] ? 'selected' : '' ?>> <?= htmlspecialchars($child['name']) ?></option>
                                        <?php endforeach; ?>
                                    </optgroup>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="admin-form__field">
                            <label class="admin-form__label" for="pStatus">Trạng thái</label>
                            <select id="pStatus" name="status" class="form-select admin-form__control">
                                <option value="">Tất cả</option>
                                <option value="selling" <?= $filters['status'] === 'selling' ? 'selected' : '' ?>>Đang bán</option>
                                <option value="hidden" <?= $filters['status'] === 'hidden' ? 'selected' : '' ?>>Ẩn</option>
                                <option value="out_of_stock" <?= $filters['status'] === 'out_of_stock' ? 'selected' : '' ?>>Hết hàng</option>
                            </select>
                        </div>

                        <div class="admin-form__actions">
                            <button class="btn btn-primary admin-btn admin-btn--primary" type="submit">Lọc</button>
                            <a class="btn btn-outline-secondary admin-btn admin-btn--ghost" href="/admin/products">Reset</a>
                        </div>
                    </form>
                </div>

                <div class="admin-toolbar__right">
                    <button class="btn btn-outline-secondary admin-btn admin-btn--ghost admin-field__action btn-add-category" type="button" data-bs-toggle="modal" data-bs-target="#categoryModal">
                        Danh mục
                    </button>
                    <button class="btn btn-primary admin-btn admin-btn--primary btn-add-product" type="button" data-bs-toggle="modal" data-bs-target="#productModal">
                        + Thêm sản phẩm
                    </button>
                </div>
            </div>
        </div>
    </section>

    <section class="admin-section">
        <div class="admin-card">
            <div class="admin-card__header">
                <div class="admin-card__title">Danh sách sản phẩm</div>
                <div class="admin-card__actions">
                    <div class="admin-hint">Hiển thị 1–10 / 128</div>
                </div>
            </div>

            <div class="admin-card__body">
                <div class="table-responsive admin-table">
                    <table class="text-center table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Ảnh</th>
                                <th>Tên</th>
                                <th>Danh mục</th>
                                <th>Giá gốc</th>
                                <th>Giá giảm</th>
                                <th>Số lượng</th>
                                <th>Trạng thái</th>
                                <th>Ngày tạo - Ngày cập nhật</th>
                                <th class="text-end">Hành động</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php if (empty($products)): ?>
                                <tr>
                                    <td colspan="9" class="text-center text-muted">Không có sản phẩm nào.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($products as $product): ?>
                                    <tr>
                                        <td>
                                            <div class="admin-thumb">
                                                <img src="<?= htmlspecialchars($product['thumbnail'] ?? '') ?>" alt="Image">
                                            </div>
                                        </td>
                                        <td>
                                            <div class="admin-product">
                                                <div class="admin-product__name"><?= htmlspecialchars($product['name'] ?? '') ?></div>
                                                <div class="admin-product__meta"><?= htmlspecialchars($product['sku'] ?? '') ?></div>
                                            </div>
                                        </td>
                                        <td><?= htmlspecialchars($product['category_name'] ?? '') ?></td>
                                        <td><?= number_format((float)$product['price_original'] ?? 0, 0, ',', '.') ?>đ</td>
                                        <td><?= number_format((float)$product['price_sale'] ?? 0, 0, ',', '.') ?>đ</td>
                                        <td>
                                            <span class="admin-badge admin-badge--info">
                                                <?= (int)($product['stock_qty'] ?? 0) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php
                                            $statusText = match ($product['status'] ?? '') {
                                                'selling'      => 'Đang bán',
                                                'out_of_stock' => 'Hết hàng',
                                                'hidden'       => 'Ẩn',
                                                default        => $product['status'],
                                            };

                                            $statusClass = match ($product['status'] ?? '') {
                                                'selling'      => 'success',
                                                'out_of_stock' => 'warning',
                                                'hidden'       => 'muted',
                                                default        => 'secondary',
                                            }
                                            ?>
                                            <span class="admin-badge admin-badge--<?= $statusClass ?>">
                                                <?= htmlspecialchars($statusText) ?>
                                            </span>
                                        </td>
                                        <td><?= htmlspecialchars($product['created_at'] ?? '') . ' - ' . htmlspecialchars($product['updated_at'] ?? '') ?></td>
                                        <td class="text-end">
                                            <button
                                                class="btn btn-sm btn-outline-warning admin-btn admin-btn--warning btn-edit-product"
                                                type="button"
                                                data-bs-toggle="modal"
                                                data-bs-target="#productModal"
                                                data-id="<?= (int)($product['id']) ?>"
                                                data-name="<?= htmlspecialchars($product['name']) ?>"
                                                data-parent-id="<?= (int)($product['parent_id']) ?>"
                                                data-category-id="<?= (int)($product['category_id']) ?>"
                                                data-price-original="<?= (float)($product['price_original']) ?>"
                                                data-price-sale="<?= (float)($product['price_sale']) ?>"
                                                data-status="<?= htmlspecialchars($product['status']) ?>"
                                                data-stock="<?= (int)($product['stock_qty']) ?>"
                                                data-featured="<?= (int)($product['is_featured']) ?>"
                                                data-desc="<?= htmlspecialchars($product['description']) ?>"
                                                data-thumbnail="<?= htmlspecialchars($product['thumbnail']) ?>"
                                                data-album="<?= htmlspecialchars(json_encode($product['images'])) ?>">
                                                <i class="fa-solid fa-pencil"></i>
                                            </button>
                                            <?php if (($product['status'] ?? '') === 'hidden'): ?>
                                                <form class="d-inline" action="/admin/products/unhide" method="POST">
                                                    <input type="hidden" name="_csrf" value="<?= htmlspecialchars(\App\Core\Csrf::token('admin_products')) ?>">
                                                    <input type="hidden" name="id" value="<?= (int)$product['id'] ?>">
                                                    <button class="btn btn-sm btn-outline-secondary admin-btn" type="submit">
                                                        <i class="fa-solid fa-eye"></i>
                                                    </button>
                                                </form>
                                            <?php else: ?>
                                                <form class="d-inline" action="/admin/products/hide" method="POST">
                                                    <input type="hidden" name="_csrf" value="<?= htmlspecialchars(\App\Core\Csrf::token('admin_products')) ?>">
                                                    <input type="hidden" name="id" value="<?= (int)$product['id'] ?>">
                                                    <button class="btn btn-sm btn-outline-secondary admin-btn" type="submit">
                                                        <i class="fa-solid fa-eye-slash"></i>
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

                <?php if (!empty($products) && $paginator): ?>
                    <div class="admin-pagination-wrap">
                        <?= $paginator ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
</div>

<!-- Product modal -->
<div class="modal fade admin-modal" id="productModal" tabindex="-1" aria-labelledby="productModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content admin-modal__content">
            <div class="modal-header admin-modal__header">
                <h5 class="modal-title admin-modal__title" id="productModalLabel">Thêm / Sửa sản phẩm</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body admin-modal__body">
                <form id="productForm" class="admin-form" action="/admin/products/create" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="_csrf" value="<?= htmlspecialchars(\App\Core\Csrf::token('admin_products')) ?>">
                    <input type="hidden" name="id" id="productId">
                    <div class="row g-3">
                        <!-- Left -->
                        <div class="col-12 col-lg-8">
                            <div class="row g-3">
                                <!-- Name  -->
                                <div class="col-12 col-md-8">
                                    <div class="admin-form__field">
                                        <label class="admin-form__label" for="mName">Tên sản phẩm</label>
                                        <input name="name" id="mName" class="form-control admin-form__control" type="text" placeholder="VD: Bó hồng đỏ premium" required />
                                    </div>
                                </div>

                                <!-- Category 2 level -->
                                <div class="col-12 col-md-6">
                                    <div class="admin-form__field">
                                        <label class="admin-form__label" for="mParentCategory">Danh mục (Cấp 1)</label>
                                        <div class="admin-field__with-action">
                                            <select name="parent_category" id="mParentCategory" class="form-select admin-form__control" required>
                                                <option value="">-- Chọn danh mục (Cấp 1) --</option>
                                                <?php foreach ($parentCategories as $parent): ?>
                                                    <?php if ((int)($parent['is_active'] ?? 1) !== 1) continue; ?>
                                                    <option value="<?= (int)$parent['id'] ?>">
                                                        <?= htmlspecialchars($parent['name']) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="admin-form__help">
                                            Chọn danh mục <span style="color: var(--admin-danger)">Cấp 1</span>
                                            trước, sau đó chọn danh mục <span style="color: var(--admin-danger)">Cấp 2</span>.
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 col-md-6">
                                    <div class="admin-form__field">
                                        <label class="admin-form__label" for="mSubCategory">Danh mục (Cấp 2)</label>
                                        <select name="category_id" id="mSubCategory" class="form-select admin-form__control" required>
                                            <option value="">-- Chọn danh mục (Cấp 2) --</option>
                                        </select>
                                    </div>
                                </div>

                                <!-- Prices -->
                                <div class="col-12 col-md-4">
                                    <div class="admin-form__field">
                                        <label class="admin-form__label" for="mPriceOld">Giá gốc</label>
                                        <div class="input-group">
                                            <input name="price_original" id="mPriceOld" class="form-control admin-form__control" type="number" inputmode="numeric" placeholder="50000" min="50000" required />
                                            <span class="input-group-text">đ</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 col-md-4">
                                    <div class="admin-form__field">
                                        <label class="admin-form__label" for="mPriceSale">Giá bán</label>
                                        <div class="input-group">
                                            <input name="price_sale" id="mPriceSale" class="form-control admin-form__control" type="number" inputmode="numeric" placeholder="50000" min="0" />
                                            <span class="input-group-text">đ</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 col-md-4" id="statusFieldWrap">
                                    <div class="admin-form__field">
                                        <label class="admin-form__label" for="mStatus">Trạng thái</label>
                                        <select id="mStatus" class="form-select admin-form__control" disabled>
                                            <option value="selling">Đang bán</option>
                                            <option value="out_of_stock">Hết hàng</option>
                                            <option value="hidden">Ẩn</option>
                                        </select>
                                        <!-- <select name="status" id="mStatus" class="form-select admin-form__control">
                                            <option value="selling">Đang bán</option>
                                            <option value="out_of_stock">Hết hàng</option>
                                            <option value="hidden" style="display: none;">Ẩn</option>
                                        </select> -->
                                    </div>
                                </div>

                                <!-- Quantity + Featured -->
                                <div class="col-12">
                                    <div class="row g-5">
                                        <div class="col-12 col-md-6">
                                            <div class="admin-form__field">
                                                <label class="admin-form__label" for="mQtyAdd">Thêm số lượng</label>
                                                <input name="stock_qty" id="mQtyAdd" class="form-control admin-form__control" type="number" inputmode="numeric" placeholder="VD: 10" min="0" required />
                                            </div>
                                        </div>

                                        <div class="col-12 col-md-6" style="padding-top: 30px;">
                                            <div class="admin-form__field form-check">
                                                <label class="form-check-label admin-form__label" for="mIsFeatured">Sản phẩm nổi bật</label>
                                                <input type="checkbox" name="is_featured" id="mIsFeatured" class="form-check-input admin-form__control">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Desc -->
                                <div class="col-12">
                                    <div class="admin-form__field">
                                        <label class="admin-form__label" for="mDesc">Mô tả ngắn</label>
                                        <textarea name="description" id="mDesc" class="form-control admin-form__control" rows="4" placeholder="Mô tả..." required></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Right -->
                        <div class="col-12 col-lg-4">
                            <div class="admin-card admin-modal__side">
                                <div class="admin-card__header">
                                    <div class="admin-card__title">Ảnh sản phẩm</div>
                                </div>

                                <div class="admin-card__body">
                                    <div class="admin-form__field">
                                        <label class="admin-form__label" for="mThumbFile">Ảnh thumb (1 ảnh)</label>
                                        <input name="thumbnail" id="mThumbFile" class="form-control admin-form__control" type="file" accept="image/*" />
                                        <div class="admin-form__help">Ảnh đại diện trong bảng sản phẩm.</div>
                                    </div>
                                    <div class="admin-upload">
                                        <div class="admin-upload__grid">
                                            <div class="admin-upload__item">
                                                <img id="thumbPreviewCurrent" class="admin-upload__img" alt="Image">
                                            </div>
                                        </div>
                                    </div>

                                    <hr class="admin-divider" />

                                    <div class="admin-form__field">
                                        <label class="admin-form__label" for="mGalleryFiles">Gallery (nhiều ảnh)</label>
                                        <input name="album[]" id="mGalleryFiles" class="form-control admin-form__control" type="file" accept="image/*" multiple />
                                    </div>

                                    <div class="admin-upload">
                                        <div id="albumPreview" class="admin-upload__grid">
                                            <div class="admin-upload__item">
                                                <img class="admin-upload__img" src="./assets/img/6034_garden-style-06.jpg" alt="Image">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer admin-modal__footer">
                <button type="button" class="btn btn-outline-secondary admin-btn admin-btn--ghost" data-bs-dismiss="modal">Hủy</button>
                <button type="submit" form="productForm" class="btn btn-primary admin-btn admin-btn--primary">Xác nhận</button>
            </div>
        </div>
    </div>
</div>

<!-- Category modal -->
<div class="modal fade admin-modal" id="categoryModal" tabindex="-1" aria-labelledby="categoryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content admin-modal__content">
            <div class="modal-header admin-modal__header">
                <h5 class="modal-title admin-modal__title" id="categoryModalLabel"></h5>
                <button type="button" class="btn-close admin-modal__close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body admin-modal__body">
                <form id="categoryForm" class="admin-form admin-category" action="/admin/categories/create" method="POST">
                    <input type="hidden" name="_csrf" value="<?= htmlspecialchars(\App\Core\Csrf::token('admin_categories')) ?>">
                    <input type="hidden" name="id" id="categoryId">
                    <div class="row g-3">
                        <div class="col-12">
                            <div class="admin-form__field">
                                <label class="admin-form__label">Loại danh mục</label>
                                <div class="admin-category__type">
                                    <div class="form-check admin-category__type-item">
                                        <input class="form-check-input" type="radio" name="category_type" id="catParent" value="parent" checked>
                                        <label class="form-check-label" for="catParent">Danh mục cấp 1</label>
                                    </div>
                                    <div class="form-check admin-category__type-item">
                                        <input class="form-check-input" type="radio" name="category_type" id="catChild" value="child">
                                        <label class="form-check-label" for="catChild">Danh mục cấp 2</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <div class="admin-form__field">
                                <label class="admin-form__label" for="catName">Tên danh mục</label>
                                <input id="catName" name="name" class="form-control admin-form__control" type="text" placeholder="VD: Hoa sinh nhật" />
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <div class="admin-form__field">
                                <label class="admin-form__label" for="catParentPick">Thuộc danh mục</label>
                                <select id="catParentPick" name="parent_id" class="form-select admin-form__control">
                                    <option value="">(Chỉ chọn khi là danh mục cấp 2)</option>
                                    <?php foreach ($parentCategories as $parent): ?>
                                        <?php if ((int)($parent['is_active'] ?? 1) !== 1) continue; ?>
                                        <option value="<?= (int)$parent['id'] ?>">
                                            <?= htmlspecialchars($parent['name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                </form>

                <hr class="admin-divider" />

                <div class="admin-category-list mt-4" style="max-height: 450px; overflow: scroll;">
                    <?php foreach ($parentCategories as $parent): ?>
                        <div class="border rounded p-3 mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div>
                                    <strong><?= htmlspecialchars($parent['name']) ?></strong>
                                </div>
                                <div>
                                    <button
                                        type="button"
                                        class="btn btn-md btn-outline-warning btn-edit-category"
                                        data-id="<?= (int)($parent['id']) ?>"
                                        data-name="<?= htmlspecialchars($parent['name']) ?>"
                                        data-type="parent"
                                        data-parent-id="">
                                        <i class="fa-solid fa-pencil"></i>
                                    </button>

                                    <?php if ((int)($parent['is_active'] ?? 1) === 1): ?>
                                        <form class="d-inline" action="/admin/categories/hide" method="POST">
                                            <input type="hidden" name="_csrf" value="<?= htmlspecialchars(\App\Core\Csrf::token('admin_categories')) ?>">
                                            <input type="hidden" name="id" value="<?= (int)($parent['id']) ?>">
                                            <button type="submit" class="btn btn-md btn-outline-secondary">
                                                <i class="fa-solid fa-eye-slash"></i>
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <form class="d-inline" action="/admin/categories/unhide" method="POST">
                                            <input type="hidden" name="_csrf" value="<?= htmlspecialchars(\App\Core\Csrf::token('admin_categories')) ?>">
                                            <input type="hidden" name="id" value="<?= (int)($parent['id']) ?>">
                                            <button type="submit" class="btn btn-md btn-outline-secondary">
                                                <i class="fa-solid fa-eye"></i>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <?php if (!empty($childCategories[$parent['id']])): ?>
                                <div class="ps-3">
                                    <?php foreach ($childCategories[$parent['id']] as $child): ?>
                                        <div class="d-flex justify-content-between align-items-center py-2 border-top">
                                            <div> <?= htmlspecialchars($child['name']) ?> </div>
                                            <div>
                                                <button
                                                    type="button"
                                                    class="btn btn-md btn-outline-warning btn-edit-category"
                                                    data-id="<?= (int)($child['id']) ?>"
                                                    data-name="<?= htmlspecialchars($child['name']) ?>"
                                                    data-type="child"
                                                    data-parent-id="<?= (int)$child['parent_id'] ?>">
                                                    <i class="fa-solid fa-pencil"></i>
                                                </button>

                                                <?php if ((int)($child['is_active'] ?? 1) === 1): ?>
                                                    <form class="d-inline" action="/admin/categories/hide" method="POST">
                                                        <input type="hidden" name="_csrf" value="<?= htmlspecialchars(\App\Core\Csrf::token('admin_categories')) ?>">
                                                        <input type="hidden" name="id" value="<?= (int)($child['id']) ?>">
                                                        <button type="submit" class="btn btn-md btn-outline-secondary">
                                                            <i class="fa-solid fa-eye-slash"></i>
                                                        </button>
                                                    </form>
                                                <?php else: ?>
                                                    <form class="d-inline" action="/admin/categories/unhide" method="POST">
                                                        <input type="hidden" name="_csrf" value="<?= htmlspecialchars(\App\Core\Csrf::token('admin_categories')) ?>">
                                                        <input type="hidden" name="id" value="<?= (int)($child['id']) ?>">
                                                        <button type="submit" class="btn btn-md btn-outline-secondary">
                                                            <i class="fa-solid fa-eye"></i>
                                                        </button>
                                                    </form>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>

            </div>
            <div class="modal-footer admin-modal__footer">
                <button type="button" class="btn btn-outline-secondary admin-btn admin-btn--ghost" data-bs-dismiss="modal">Đóng</button>
                <button type="submit" form="categoryForm" class="btn btn-primary admin-btn admin-btn--primary">Lưu danh mục</button>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        const createButton = document.querySelector(".btn-add-product");
        const updateButtons = document.querySelectorAll(".btn-edit-product");
        const productModal = document.getElementById("productModal");
        const productForm = document.getElementById("productForm");
        const productId = document.getElementById("productId");
        const statusFieldWrap = document.getElementById("statusFieldWrap");

        const nameInput = document.getElementById("mName");
        const parentSelect = document.getElementById("mParentCategory");
        const childSelect = document.getElementById("mSubCategory");
        const priceOriginalInput = document.getElementById("mPriceOld");
        const priceSaleInput = document.getElementById("mPriceSale");
        const statusSelect = document.getElementById("mStatus");
        const stockInput = document.getElementById("mQtyAdd");
        const featuredInput = document.getElementById("mIsFeatured");
        const descInput = document.getElementById("mDesc");
        const thumbPreviewCurrent = document.getElementById("thumbPreviewCurrent");


        const childCategories = <?= json_encode($childCategories, JSON_UNESCAPED_UNICODE) ?>;

        function renderChildCategories(parentId, selectedChildId = '') {
            childSelect.innerHTML = '<option value="">-- Chọn danh mục (Cấp 2) --</option>';

            if (!parentId || !childCategories[parentId]) return;

            childCategories[parentId].forEach(function(child) {
                if (child.is_active === 1) {
                    const option = document.createElement("option");
                    option.value = child.id;
                    option.textContent = child.name;

                    if (String(child.id) === String(selectedChildId))
                        option.selected = true;

                    childSelect.appendChild(option);
                }
            });
        }

        function renderAlbumPreview(images) {
            const container = document.getElementById("albumPreview");

            if (!container) return;

            container.innerHTML = '';
            images.forEach((path) => {
                const item = document.createElement("div");
                item.className = "admin-upload__item";

                const img = document.createElement("img");
                img.className = "admin-upload__img";
                img.src = path;

                item.appendChild(img);
                container.appendChild(item);
            });
        }

        function resetProductForm() {
            productForm.action = "/admin/products/create";
            productId.value = '';
            nameInput.value = '';
            parentSelect.value = '';
            childSelect.innerHTML = '<option value="">-- Chọn danh mục (Cấp 2) --</option>';
            priceOriginalInput.value = '';
            priceSaleInput.value = '';
            statusSelect.value = 'selling';
            stockInput.value = '';
            featuredInput.checked = false;
            descInput.value = '';
            thumbPreviewCurrent.src = '';
            document.getElementById("albumPreview").innerHTML = '';
        }

        parentSelect.addEventListener("change", () => {
            renderChildCategories(parentSelect.value);
        });

        createButton.addEventListener("click", () => {
            resetProductForm();
        });

        updateButtons.forEach(btn => {
            btn.addEventListener("click", () => {
                productForm.action = "/admin/products/update";

                productId.value = btn.dataset.id || '';
                nameInput.value = btn.dataset.name || '';
                parentSelect.value = btn.dataset.parentId || '';
                priceOriginalInput.value = btn.dataset.priceOriginal || '';
                priceSaleInput.value = btn.dataset.priceSale || '';
                statusSelect.value = btn.dataset.status || '';
                statusFieldWrap.style.display = '';
                stockInput.value = btn.dataset.stock || '';
                featuredInput.checked = (String)(btn.dataset.featured || '0') === '1';
                descInput.value = btn.dataset.desc || '';
                thumbPreviewCurrent.src = btn.dataset.thumbnail || '';

                const albumImages = JSON.parse(btn.dataset.album || []);
                renderAlbumPreview(albumImages);

                renderChildCategories(btn.dataset.parentId, btn.dataset.categoryId);
            });
        });

        if (productModal) {
            productModal.addEventListener("hidden.bs.modal", () => {
                resetProductForm();
            });
        }
    });

    document.addEventListener("DOMContentLoaded", () => {
        const addButton = document.querySelector(".btn-add-category");
        const editButtons = document.querySelectorAll(".btn-edit-category");
        const categoryForm = document.getElementById("categoryForm");
        const categoryId = document.getElementById("categoryId");
        const categoryModalLabel = document.getElementById("categoryModalLabel");

        const categoryParent = document.getElementById("catParent");
        const categoryChild = document.getElementById("catChild");
        const categoryName = document.getElementById("catName");
        const categoryParentPick = document.getElementById("catParentPick");

        function syncCategoryType() {
            if (categoryParent.checked) {
                categoryParentPick.value = "";
                categoryParentPick.disabled = true;
            } else {
                categoryParentPick.disabled = false;
            }
        }

        function resetCategoryForm() {
            categoryForm.action = "/admin/categories/create";
            categoryModalLabel.textContent = "Thêm danh mục";
            categoryId.value = "";
            categoryName.value = "";
            categoryParent.checked = true;
            categoryChild.checked = false;

            syncCategoryType();
        }

        categoryParent.addEventListener("change", syncCategoryType);
        categoryChild.addEventListener("change", syncCategoryType);

        if (addButton) {
            addButton.addEventListener("click", () => {
                resetCategoryForm();
            });
        }

        editButtons.forEach((btn) => {
            btn.addEventListener("click", () => {
                categoryForm.action = "/admin/categories/update";
                categoryModalLabel.textContent = "Sửa danh mục";

                categoryId.value = btn.dataset.id || "";
                categoryName.value = btn.dataset.name || "";

                if (btn.dataset.type === "child") {
                    categoryChild.checked = true;
                    categoryParent.checked = false;
                    categoryParentPick.value = btn.dataset.parentId || "";
                } else {
                    categoryParent.checked = true;
                    categoryChild.checked = false;
                }

                syncCategoryType();
            });
        });
    });

    document.addEventListener("DOMContentLoaded", () => {
        const openModal = <?= json_encode($openModal, JSON_UNESCAPED_UNICODE) ?>

        if (openModal === 'product') {
            const modalEl = document.getElementById("productModal");
            if (modalEl)
                bootstrap.Modal.getOrCreateInstance(modalEl).show();
        }

        if (openModal === 'category') {
            const modalEl = document.getElementById("categoryModal");
            if (modalEl)
                bootstrap.Modal.getOrCreateInstance(modalEl).show();
        }

    });
</script>