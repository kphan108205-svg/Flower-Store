<?php 
$profileData = $data['profile'] ?? '';
?>
<div class="profile">
    <div class="row justify-content-center">
        <div class="col-12 col-md-10">
            <div class="profile-card">
                <div class="row g-4">
                    <div class="col-lg-4">
                        <div class="profile-sidebar">
                            <div class="profile-sidebar__avatar">
                                <img class="profile-sidebar__avatar-img" src="<?= htmlspecialchars($profileData['avatar'] ?? '') ?>" alt="Avatar">

                                <label for="avatarInput" class="profile-sidebar__avatar-edit">
                                    <i class="bi bi-camera"></i>
                                </label>

                                <input type="file" id="avatarInput" hidden>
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
                                    <form class="form">
                                        <div class="form__group mb-3">
                                            <label for="fullname" class="form-label form__label">Họ và tên</label>
                                            <input type="text" id="fullname" class="form-control form__input" value="<?= htmlspecialchars($profileData['full_name'] ?? '') ?>">
                                        </div>

                                        <div class="form__group mb-3">
                                            <label for="phone" class="form-label form__label">Số điện thoại</label>
                                            <input type="text" id="phone" class="form-control form__input" value="<?= htmlspecialchars($profileData['phone'] ?? '') ?>">
                                        </div>

                                        <div class="form__group mb-3">
                                            <label for="email" class="form-label form__label">Email</label>
                                            <input type="email" id="email" class="form-control form__input" value="<?= htmlspecialchars($profileData['email'] ?? '') ?>" disabled>
                                        </div>

                                        <div class="form__group mb-3">
                                            <label for="address" class="form-label form__label">Địa chỉ</label>
                                            <textarea id="address" class="form-control form__input" rows="1"><?= htmlspecialchars($profileData['address'] ?? '') ?></textarea>
                                        </div>

                                        <div class="form__actions mb-3 text-end">
                                            <button type="submit" class="btn form__submit">
                                                Lưu thay đổi
                                            </button>
                                        </div>
                                    </form>
                                </div>

                                <div class="tab-pane fade" id="v-pills-profile" role="tabpanel" aria-labelledby="v-pills-profile-tab" tabindex="0">
                                    <form class="form">
                                        <div class="form__group mb-3">
                                            <label for="currentPassword" class="form-label form__label">Mật khẩu cũ</label>
                                            <input type="password" id="currentPassword" class="form-control form__input" placeholder="Nhập mật khẩu hiện tại">
                                        </div>

                                        <div class="form__group mb-3">
                                            <label for="newPassword" class="form-label form__label">Mật khẩu mới</label>
                                            <input type="password" id="newPassword" class="form-control form__input" placeholder="Nhập mật khẩu mới">
                                        </div>

                                        <div class="form__group mb-3">
                                            <label for="confirmPassword" class="form-label form__label">Xác nhận</label>
                                            <input type="password" id="confirmPassword" class="form-control form__input" placeholder="Nhập lại mật khẩu">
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