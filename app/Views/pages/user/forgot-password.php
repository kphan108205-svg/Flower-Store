<style>
    .auth__wrap {
        max-width: 520px;
        margin: 0 auto;
    }
</style>
<section class="auth">
    <div class="container">
        <div class="auth__wrap">
            <div class="auth-card">
                <div class="auth-card__header">
                    <h1 class="auth-card__title">Quên mật khẩu</h1>
                    <p class="auth__desc">
                        Nhập email đã đăng ký, chúng tôi sẽ gửi mã OTP để bạn đặt lại mật khẩu.
                    </p>
                </div>

                <form action="/forgot-password" method="POST" class="form">
                    <div class="form__group mb-3">
                        <label class="form__label form-label" for="fpEmail">Email</label>
                        <input
                            id="fpEmail"
                            name="email"
                            type="email"
                            class="form__input form-control"
                            placeholder="Nhập email của bạn"
                            required />
                    </div>

                    <div class="form__actions d-grid gap-2">
                        <button type="submit" class="form__submit btn">
                            Gửi mã OTP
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