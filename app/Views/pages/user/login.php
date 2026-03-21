<?php $old = $data['old'] ?? [] ?>
<div class="container">
    <div class="auth">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-6 col-xl-5">
                <div class="auth-card">
                    <div class="auth-card__header">
                        <h1 class="auth-card__title">Đăng nhập</h1>
                        <p class="auth-card__subtitle text-muted mb-0">
                            Vui lòng đăng nhập để mua hàng và bình luận.
                        </p>
                    </div>

                    <form class="form" action="/login" method="POST">
                        <input type="hidden" name="_csrf" value="<?= htmlspecialchars(\App\Core\Csrf::token('login')); ?>">
                        <div class="form__group mb-3">
                            <label class="form__label form-label" for="loginEmail">Email</label>
                            <input class="form__input form-control" type="email" id="loginEmail" name="email" value="<?= htmlspecialchars($old['email'] ?? '') ?>" placeholder="Nhập địa chỉ email của bạn" required>
                        </div>

                        <div class="form__group mb-3">
                            <label class="form__label form-label" for="loginPassword">Mật khẩu</label>
                            <div class="form__password input-group">
                                <input class="form__input form-control" type="password" id="loginPassword" name="password" placeholder="Nhập mật khẩu" required>
                                <button class="form__toggle btn" type="button" aria-label="Hiện/ẩn mật khẩu">
                                    <i class="fa-solid fa-eye-slash"></i>
                                </button>
                            </div>
                        </div>

                        <div class="form__forgot-pwd mb-2">
                            <a href="/forgot-password" class="form__link">Quên mật khẩu?</a>
                        </div>

                        <div class="form__actions d-grid gap-2">
                            <button type="submit" class="btn form__submit">
                                Đăng nhập
                            </button>
                            <a href="/login/google" class="btn btn-outline-danger form__secondary">
                                <i class="fa-brands fa-google me-2"></i> Google
                            </a>
                        </div>
                    </form>

                    <div class="auth-card__footer">
                        <p class="auth-card__hint mb-0">
                            chưa có tài khoản? <a href="/register" class="auth-card__link">đăng ký</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>