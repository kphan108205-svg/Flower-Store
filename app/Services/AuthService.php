<?php
namespace App\Services;

use App\Core\Database;
use App\Models\User;
use PDO;

final class AuthService {
    private PDO $pdo;
    private User $userModel;

    public function __construct() {
        $this->pdo = Database::pdo();
        $this->userModel = new User($this->pdo);
    }
    
    public function register(array $input): array {
        $fullName = trim((string)$input['fullname'] ?? '');
        $email = trim((string)$input['email'] ?? '');
        $phone = trim((string)$input['phone'] ?? '');
        $address = trim((string)$input['address'] ?? '');
        $password = trim((string)$input['password'] ?? '');
        $password_confirm = trim((string)$input['password_confirm'] ?? '');

        $old = [
            'fullname' => $fullName,
            'email' => $email,
            'phone' => $phone,
            'address' => $address,
        ];

        if ($fullName === '')
            return $this->fail('warning', 'Vui lòng nhập họ và tên!', $old);

        if ($phone === '' || !is_numeric($phone)) 
            return $this->fail('warning', 'Vui lòng nhập số điện thoại!', $old);

        if (strlen($phone) !== 10) 
            return $this->fail('warning', 'Vui lòng nhập 10 chữ số!', $old);

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL))
            return $this->fail('warning', 'Vui lòng kiểm tra lại email!', $old);

        if (strlen($password) < 6) {
            return $this->fail('warning', 'Mật khẩu tối thiểu 6 ký tự!', $old);
        }

        if ($password_confirm === '') {
            return $this->fail('warning', 'Vui lòng nhập lại mật khẩu!', $old);
        }

        if ($password_confirm !== $password) {
            return $this->fail('warning', 'Mật khẩu nhập lại không khớp!', $old);
        }

        if ($address === '') 
            return $this->fail('warning', 'Vui lòng nhập địa chỉ!', $old);

        try {
            $this->pdo->beginTransaction();

            if ($this->userModel->findByEmail($email)) {
                $this->pdo->rollBack();
                return $this->fail('danger', 'Email đã được sử dụng!', $old);
            }
            
            if ($this->userModel->findByPhone($phone)) {
                $this->pdo->rollBack();
                return $this->fail('danger', 'Số điện thoại đã được sử dụng!', $old);
            }

            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            $userId = $this->userModel->create([
                'fullname' => $fullName,
                'email' => $email,
                'phone' => $phone,
                'address' => $address,
                'avatar' => null,
                'password_hash' => $passwordHash,
                'role' => 'customer',
                'is_active' => 1,
            ]);

            $this->pdo->commit();

            return [
                'check' => true,
                'old' => [],
                'errors' => null,
                'user_id' => $userId,
            ];
        } catch (\Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            return $this->fail('danger', 'Không thể tạo tài khoản lúc này. Vui lòng thử lại!', $old);
        }
    }

    private function fail(string $type, string $message, array $old): array {
        return [
            'check' => false,
            'old' => $old,
            'errors' => [
                'type' => $type,
                'message' => $message,
            ],
            'user_id' => null,
        ];
    }

    public function googleRegisterAuthUrl(): string {
        $clientId = (string)($_ENV['GOOGLE_CLIENT_ID'] ?? '');
        $redirectUrl = (string)($_ENV['GOOGLE_REDIRECT_URI'] ?? '');

        if ($clientId === '' || $redirectUrl === '') 
            throw new \RuntimeException('Missing GOOGLE_CLIENT_ID or GOOGLE_REDIRECT_URI');

        $state = bin2hex(random_bytes(16));
        $_SESSION['google_register_state'] = $state;

        $params = [
            'client_id' => $clientId,
            'redirect_uri' => $redirectUrl,
            'response_type' => 'code',
            'scope' => 'openid email profile',
            'state' => $state,
        ];

        return 'https://accounts.google.com/o/oauth2/v2/auth?' . http_build_query($params);
    }

    private function googleExchangeToken(string $code): ?array {
        $clientId = (string)($_ENV['GOOGLE_CLIENT_ID'] ?? '');
        $clientSecret = (string)($_ENV['GOOGLE_CLIENT_SECRET'] ?? '');
        $redirectUri = (string)($_ENV['GOOGLE_REDIRECT_URI'] ?? '');

        if ($clientId === '' || $clientSecret === '' || $redirectUri === '')
            return null;

        $post = [
            'code' => $code,
            'client_id' => $clientId,
            'client_secret' => $clientSecret,
            'redirect_uri' => $redirectUri,
            'grant_type' => 'authorization_code',
        ];

        $ch = curl_init('https://oauth2.googleapis.com/token');
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => http_build_query($post),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => ['Content-Type: application/x-www-form-urlencoded'],
            CURLOPT_TIMEOUT => 15,
        ]);

        $resp = curl_exec($ch);
        $http = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($resp === false || $http < 200 || $http >= 300) {
            return null;
        }

        $json = json_decode($resp, true);
        return is_array($json) ? $json : null;
    }

    private function googleUserInfo(string $accessToken): ?array {
        if ($accessToken === '') {
            return null;
        }

        $ch = curl_init('https://openidconnect.googleapis.com/v1/userinfo');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $accessToken,
            ],
            CURLOPT_TIMEOUT => 15,
        ]);

        $resp = curl_exec($ch);
        $http = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($resp === false || $http < 200 || $http >= 300) {
            return null;
        }

        $json = json_decode($resp, true);
        return is_array($json) ? $json : null;
    }

    public function handleGoogleRegisterCallback(array $query): array {
        if (!empty($query['error'])) {
            return [
                'check' => false,
                'errors' => ['type' => 'danger', 'message' => 'Google thất bại: ' . (string)$query['error']],
                'user_id' => null,
            ];
        }

        $state = (string)($query['state'] ?? '');
        $saved = (string)($_SESSION['google_register_state'] ?? '');
        unset($_SESSION['google_register_state']);

        if ($state === '' || $saved === '' || !hash_equals($saved, $state)) {
            return [
                'check' => false,
                'errors' => ['type' => 'danger', 'message' => 'Phiên Google không hợp lệ (state).'],
                'user_id' => null,
            ];
        }

        $code = (string)($query['code'] ?? '');
        if ($code === '') {
            return [
                'check' => false,
                'errors' => ['type' => 'danger', 'message' => 'Thiếu mã code từ Google.'],
                'user_id' => null,
            ];
        }

        $token = $this->googleExchangeToken($code);
        $accessToken = is_array($token) ? (string)($token['access_token'] ?? '') : '';

        if ($accessToken === '') {
            return [
                'check' => false,
                'errors' => ['type' => 'danger', 'message' => 'Không lấy được access token từ Google.'],
                'user_id' => null,
            ];
        }

        $info = $this->googleUserInfo($accessToken);
        $email = is_array($info) ? trim((string)($info['email'] ?? '')) : '';
        $fullName = is_array($info) ? trim((string)($info['name'] ?? '')) : '';
        $avatar = is_array($info) ? trim((string)($info['picture'] ?? '')) : '';

        if ($email === '') {
            return [
                'check' => false,
                'errors' => ['type' => 'danger', 'message' => 'Không lấy được email từ Google.'],
                'user_id' => null,
            ];
        }
        if ($fullName === '') {
            $fullName = $email;
        }

        try {
            $this->pdo->beginTransaction();

            if ($this->userModel->findByEmail($email)) {
                $this->pdo->rollBack();
                return [
                    'check' => false,
                    'errors' => ['type' => 'warning', 'message' => 'Email này đã tồn tại. Vui lòng đăng nhập.'],
                    'user_id' => null,
                ];
            }

            $dummyHash = password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT);

            $userId = $this->userModel->createFromGoogle([
                'full_name' => $fullName,
                'email' => $email,
                'phone' => '',
                'address' => '',
                'avatar' => ($avatar !== '' ? $avatar : null),
                'password_hash' => $dummyHash,
                'role' => 'customer',
                'is_active' => 1,
            ]);

            if ($userId <= 0) {
                throw new \RuntimeException('Insert google user failed');
            }

            $this->pdo->commit();

            return [
                'check' => true,
                'errors' => ['type' => 'success', 'message' => 'Đăng ký bằng Google thành công. Vui lòng đăng nhập.'],
                'user_id' => $userId,
            ];
        } catch (\Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            return [
                'check' => false,
                'errors' => ['type' => 'danger', 'message' => 'Không thể đăng ký bằng Google lúc này.'],
                'user_id' => null,
            ];
        }
    }
}