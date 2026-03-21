<style>
    .auth__wrap {
        max-width: 520px;
        margin: 0 auto;
    }
</style>
<section class="auth">
    <div class="container">
        <div class="auth__wrap ">
            <div class="auth-card">
                <div class="auth-card__header">
                    <h1 class="auth-card__title">Đặt lại mật khẩu</h1>
                    <p class="auth-car__subtitle text-muted mb-0">
                        Nhập email, mã OTP và mật khẩu mới để khôi phục tài khoản.
                    </p>
                </div>

                <form action="/reset-password" method="POST" class="form">
                    <div class="form__group mb-3">
                        <label class="form__label form-label" for="rpEmail">Email</label>
                        <input
                            id="rpEmail"
                            name="email"
                            type="email"
                            class="form__input form-control"
                            placeholder="Nhập email của bạn"
                            required />
                    </div>

                    <div class="form__group mb-3">
                        <label class="auth-form__label" for="rpOtp">Mã OTP</label>
                        <input
                            id="rpOtp"
                            name="otp"
                            type="text"
                            class="form__input form-control"
                            placeholder="Nhập mã OTP"
                            required />
                    </div>

                    <div class="form__group mb-3">
                        <label class="auth-form__label" for="rpPassword">Mật khẩu mới</label>
                        <input
                            id="rpPassword"
                            name="password"
                            type="password"
                            class="form__input form-control"
                            placeholder="Nhập mật khẩu mới"
                            required />
                    </div>

                    <div class="form__group mb-3">
                        <label class="auth-form__label" for="rpPasswordConfirmation">Xác nhận mật khẩu mới</label>
                        <input
                            id="rpPasswordConfirmation"
                            name="password_confirmation"
                            type="password"
                            class="form__input form-control"
                            placeholder="Nhập lại mật khẩu mới"
                            required />
                    </div>

                    <div class="form__actions d-grid gap-2">
                        <button type="submit" class="form__submit btn">
                            Đặt lại mật khẩu
                        </button>
                    </div>
                </form>

                <div class="auth-card__footer">
                    <p class="auth-card__hint mb-0 text-center">
                        <a class="auth-card__link" href="/login">Quay lại đăng nhập</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>