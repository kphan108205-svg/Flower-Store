<?php $oldData = $data['old'] ?? [] ?>
<div class="container">
    <div class="auth">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-7 col-xl-6">
                <div class="auth-card">
                    <div class="auth-card__header">
                        <h1 class="auth-card__title">Đăng ký</h1>
                        <p class="auth-card__subtitle">
                            Tạo tài khoản để mua hàng và bình luận.
                        </p>
                    </div>

                    <form class="form" action="/register" method="POST">
                        <input type="hidden" name="_csrf" value="<?= htmlspecialchars(\App\Core\Csrf::token('register')); ?>">
                        <div class="row">
                            <div class="col-12 col-md-6">
                                <div class="form__group mb-3">
                                    <label class="form__label form-label" for="regName">Họ và tên</label>
                                    <input class="form__input form-control" type="text" id="regName" name="fullname" value="<?= htmlspecialchars($oldData['fullname'] ?? '') ?>" placeholder="Nhập họ và tên" required>
                                </div>
                            </div>

                            <div class="col-12 col-md-6">
                                <div class="form__group mb-3">
                                    <label class="form__label form-label" for="regPhone">Số điện thoại</label>
                                    <input class="form__input form-control" type="tel" id="regPhone" name="phone" value="<?= htmlspecialchars($oldData['phone'] ?? '') ?>" placeholder="Ví dụ: 0912345678" required>
                                </div>
                            </div>
                        </div>

                        <div class="form__group mb-3">
                            <label class="form__label form-label" for="regEmail">Email</label>
                            <input class="form__input form-control" type="email" id="regEmail" name="email" value="<?= htmlspecialchars($oldData['email'] ?? '') ?>" placeholder="Ví dụ: name@example.com" required>
                        </div>

                        <div class="row">
                            <div class="col-12 col-md-6">
                                <div class="form__group mb-3">
                                    <label class="form__label form-label" for="regPass">Mật khẩu</label>
                                    <div class="form__password input-group">
                                        <input class="form__input form-control" type="password" id="regPass" name="password" placeholder="Ít nhất 6 ký tự và tối đa 20 ký tự" required>
                                        <button class="form__toggle btn" type="button">
                                            <i class="fa-solid fa-eye-slash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-md-6">
                                <div class="form__group mb-3">
                                    <label class="form__label form-label" for="regPass2">Nhập lại mật khẩu</label>
                                    <input class="form__input form-control" type="password" id="regPass2" name="password_confirm" placeholder="Nhập lại mật khẩu" required>
                                </div>
                            </div>
                        </div>

                        <div class="form__group mb-3">
                            <label class="form__label form-label" for="regAddress">Địa chỉ</label>
                            <input class="form__input form-control" type="text" id="regAddress" name="address" value="<?= htmlspecialchars($oldData['address'] ?? '') ?>" placeholder="Số nhà, tên đường, phường/xã..." required>
                        </div>

                        <div class="form__group mb-3">
                            <div class="form-check form__policy">
                                <input class="form-check-input" id="checkPolicy" type="checkbox" required>
                                <label class="form-check-label" for="checkPolicy">
                                    Tôi đồng ý với <a href="#" class="form__link">Điều khoản</a> và <a href="#" class="form__link">Chính sách</a>.
                                </label>
                            </div>
                        </div>

                        <div class="form__actions d-grid gap-2">
                            <button type="submit" class="btn form__submit">
                                Tạo tài khoản
                            </button>
                            <a href="/register/google" class="btn btn-outline-danger form__secondary">
                                <i class="fa-brands fa-google me-2"></i> Google
                            </a>
                        </div>
                    </form>

                    <div class="auth-card__footer">
                        <p class="auth-card__hint mb-0">
                            Đã có tài khoản? <a href="/login" class="auth-card__link">Đăng nhập</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>