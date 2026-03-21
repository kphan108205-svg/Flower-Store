<?php
namespace App\Services;

use App\Core\BaseService;
use App\Models\PasswordResetOtp;
use App\Models\User;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception as PHPMailerException;

final class ForgotPasswordService extends BaseService {
    private User $userModel;
    private PasswordResetOtp $otpModel;

    public function __construct() {
        parent::__construct();

        $this->userModel = new User($this->pdo);
        $this->otpModel = new PasswordResetOtp($this->pdo);
    }

    public function sendOtp(array $input): array {
        $validationError = $this->validate($input, ['email' => 'required|email']);

        if ($validationError) return $validationError;

        $data = $this->validatedData();
        $email = trim((string)$data['email']);

        $user = $this->userModel->findByEmail($email);

        if (!$user)
            return $this->success('Đã gửi OTP!');

        $otp = (string)random_int(100000, 999999);
        $expiresAt = date('Y-m-d H:i:s', time() + 300); // 5 phút

        try {
            $this->begin();

            $this->otpModel->deleteExpired();
            $this->otpModel->deleteByEmail($email);
            $this->otpModel->create($email, $otp, $expiresAt);

            $sent = $this->sendOtpEmail($email, $otp);

            if (!$sent) {
                $this->rollback();
                return $this->fail('danger', 'Không thể gửi email OTP lúc này, vui lòng thử lại sau!');
            }

            $this->commit();

            return $this->success('Đã gửi OTP!');
        } catch (\Throwable $e) {
            $this->rollback();

            $this->logException($e);
            return $this->fail('danger', 'Không thể gửi email OTP lúc này, vui lòng thử lại sau!');
        }
    }

    public function resetPassword(array $input): array {
        $validationError = $this->validate($input, [
            'email'                 => 'required|email',
            'otp'                   => 'required',
            'password'              => 'required|min:6|max:20',
            'password_confirmation' => 'required|matches:password',
        ]);

        if ($validationError) return $validationError;

        $data = $this->validatedData();

        $email = trim((string)$data['email']);
        $otp = trim((string)$data['otp']);
        $password = (string)$data['password'];
        $passwordConfirmation = (string)$data['password_confirmation'];

        if ($password !== $passwordConfirmation)
            return $this->fail('warning', 'Xác nhận mật khẩu không khớp!');

        $user = $this->userModel->findByEmail($email);
        if (!$user)
            return $this->fail('warning', 'Email hoặc mã OTP không hợp lệ!');

        $validOtp = $this->otpModel->findValidOtp($email, $otp);

        if (!$validOtp)
            return $this->fail('warning', 'Email hoặc mã OTP không hợp lệ hoặc đã hết hạn!');

        try {
            $this->begin();

            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            $updated = $this->userModel->updatePasswordByEmail($email, $passwordHash);

            if (!$updated) {
                $this->rollback();
                return $this->fail('danger', 'Không thể cập nhật mật khẩu!');
            }

            $this->otpModel->deleteByEmail($email);

            $this->commit();

            return $this->success('Đặt lại mật khẩu thành công! Bạn có thể đăng nhập lại!');
        } catch (\Throwable $e) {
            $this->rollback();

            $this->logException($e);
            return $this->fail('danger', 'Không thể đặt lại mật khẩu lúc này, vui lòng thử lại sau!');
        }
    }

    private function sendOtpEmail(string $toEmail, string $otp): bool {
        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host = $_ENV['MAIL_HOST'] ?? 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = $_ENV['MAIL_USERNAME'] ?? '';
            $mail->Password = $_ENV['MAIL_PASSWORD'] ?? '';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = (int)($_ENV['MAIL_PORT'] ?? 587);
            $mail->CharSet = 'UTF-8';

            $fromEmail = $_ENV['MAIL_FROM_ADDRESS'] ?? ($_ENV['MAIL_USERNAME'] ?? '');
            $fromName = $_ENV['MAIL_FROM_NAME'] ?? 'FlowerCorner';

            $mail->setFrom($fromEmail, $fromName);
            $mail->addAddress($toEmail);

            $mail->isHTML(true);
            $mail->Subject = 'Mã OTP đặt lại mật khẩu - FlowerCorner';
            $mail->Body = '
                <div style="font-family: Arial, sans-serif; font-size: 14px; color: #333;">
                    <p>Xin chào,</p>
                    <p>Bạn vừa yêu cầu đặt lại mật khẩu cho tài khoản FlowerCorner.</p>
                    <p>Mã OTP của bạn là:</p>
                    <p style="font-size: 24px; font-weight: bold; color: #d63384;">' . htmlspecialchars($otp) . '</p>
                    <p>Mã có hiệu lực trong 5 phút.</p>
                    <p>Nếu bạn không thực hiện yêu cầu này, hãy bỏ qua email này.</p>
                </div>
            ';
            $mail->AltBody = "Ma OTP dat lai mat khau cua ban la: {$otp}. Ma co hieu luc trong 5 phut.";

            return $mail->send();
        } catch (PHPMailerException $e) {
            $this->logException($e);
            return false;
        }
    }
}