<?php
$profileData = $data['profile'] ?? [];
$defaultAvatar = "https://ui-avatars.com/api/?name=" . urlencode($profileData['full_name'] ?? 'U') . "&background=random&color=fff";
$displayAvatar = !empty($profileData['avatar']) ? $profileData['avatar'] : $defaultAvatar;
?>
<div class="container">
    <nav class="main__breadcrumb" aria-label="breadcrumb">
        <ol class="breadcrumb mb-3">
            <li class="breadcrumb-item">
                <a class="breadcrumb__link" href="/">Trang chủ</a>
            </li>
            <li class="breadcrumb-item">
                <a class="breadcrumb__link" href="/profile">Hồ sơ</a>
            </li>
        </ol>
    </nav>

    <div class="profile">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10">
                <div class="profile-card">
                    <div class="row g-4">
                        <div class="col-lg-4">
                            <div class="profile-sidebar">
                                <div class="profile-sidebar__avatar">
                                    <form id="avatarForm" action="/profile/update-avatar" method="POST" enctype="multipart/form-data" style="display: none;">
                                        <input type="file" id="avatarInput" name="avatar" accept="image/*" hidden>
                                        <input type="hidden" name="_csrf" value="<?= htmlspecialchars(\App\Core\Csrf::token('profile')); ?>">
                                    </form>
                                    <img class="profile-sidebar__avatar-img" src="<?= htmlspecialchars($displayAvatar) ?>" alt="Avatar">
    
                                    <label for="avatarInput" class="profile-sidebar__avatar-edit">
                                        <i class="bi bi-camera"></i>
                                    </label>
                                </div>
    
                                <div class="profile-sidebar__nav nav flex-column nav-pills me-3" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                                    <button class="profile-sidebar__nav-link nav-link active" id="v-pills-home-tab" data-bs-toggle="pill" data-bs-target="#v-pills-home" type="button" role="tab" aria-controls="v-pills-home" aria-selected="true">Thông tin tài khoản</button>
                                    <button class="profile-sidebar__nav-link nav-link" id="v-pills-profile-tab" data-bs-toggle="pill" data-bs-target="#v-pills-profile" type="button" role="tab" aria-controls="v-pills-profile" aria-selected="false">Đổi mật khẩu</button>
                                </div>
                            </div>
                        </div>
    
                        <div class="col-lg-8">
                            <div class="profile-content">
                                <div class="tab-content" id="v-pills-tabContent">
                                    <div class="tab-pane fade show active" id="v-pills-home" role="tabpanel" aria-labelledby="v-pills-home-tab" tabindex="0">
                                        <form action="/profile" method="POST" class="form">
                                            <input type="hidden" name="_csrf" value="<?= htmlspecialchars(\App\Core\Csrf::token('profile')); ?>">
                                            <div class="form__group mb-3">
                                                <label for="fullname" class="form-label form__label">Họ và tên</label>
                                                <input type="text" id="fullname" name="full_name" class="form-control form__input" value="<?= htmlspecialchars($profileData['full_name'] ?? '') ?>">
                                            </div>
    
                                            <div class="form__group mb-3">
                                                <label for="phone" class="form-label form__label">Số điện thoại</label>
                                                <input type="text" id="phone" name="phone" class="form-control form__input" value="<?= htmlspecialchars($profileData['phone'] ?? '') ?>">
                                            </div>
    
                                            <div class="form__group mb-3">
                                                <label for="email" class="form-label form__label">Email</label>
                                                <input type="email" id="email" name="email" class="form-control form__input" value="<?= htmlspecialchars($profileData['email'] ?? '') ?>" disabled>
                                            </div>
    
                                            <div class="form__group mb-3">
                                                <label for="address" class="form-label form__label">Địa chỉ</label>
                                                <textarea id="address" name="address" class="form-control form__input" rows="1"><?= htmlspecialchars($profileData['address'] ?? '') ?></textarea>
                                            </div>
    
                                            <div class="form__actions mb-3 text-end">
                                                <button type="submit" class="btn form__submit">
                                                    Lưu thay đổi
                                                </button>
                                            </div>
                                        </form>
                                    </div>
    
                                    <div class="tab-pane fade" id="v-pills-profile" role="tabpanel" aria-labelledby="v-pills-profile-tab" tabindex="0">
                                        <form action="/profile/change-password" method="POST" class="form">
                                            <input type="hidden" name="_csrf" value="<?= htmlspecialchars(\App\Core\Csrf::token('profile')); ?>">
                                            <?php if (!$profileData['is_password_set']): ?>
                                                <div class="alert alert-danger">
                                                    Bạn đang đăng nhập bằng Google. Vui lòng thiết lập mật khẩu mới để có thể đăng nhập bằng tài khoản trực tiếp.
                                                </div>
                                            <?php else: ?>
                                                <div class="form__group mb-3">
                                                    <label for="currentPassword" class="form-label form__label">Mật khẩu cũ</label>
                                                    <input type="password" name="current_pass" id="currentPassword" class="form-control form__input" placeholder="Nhập mật khẩu hiện tại" required>
                                                </div>
                                            <?php endif; ?>
    
                                            <div class="form__group mb-3">
                                                <label for="newPassword" class="form-label form__label">Mật khẩu mới</label>
                                                <input type="password" name="new_pass" id="newPassword" class="form-control form__input" placeholder="Nhập mật khẩu mới" required>
                                            </div>
    
                                            <div class="form__group mb-3">
                                                <label for="confirmPassword" class="form-label form__label">Xác nhận</label>
                                                <input type="password" name="password_confirm" id="confirmPassword" class="form-control form__input" placeholder="Nhập lại mật khẩu" required>
                                            </div>
    
                                            <div class="form__actions mb-3 text-end">
                                                <button type="submit" class="btn form__submit">
                                                    Cập nhật mật khẩu
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>