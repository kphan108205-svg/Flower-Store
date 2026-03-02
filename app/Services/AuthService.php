<?php
namespace App\Services;

use App\Core\Database;
use App\Models\User;
use Google_Service_Oauth2;
use Google_Client;
use PDO;
use phpseclib3\Crypt\DES;

final class AuthService {
    private PDO $pdo;
    private User $userModel;

    public function __construct() {
        $this->pdo = Database::pdo();
        $this->userModel = new User($this->pdo);
    }
    
    public function register(array $input): array {
        $fullName = trim((string)($input['fullname'] ?? ''));
        $email = trim((string)($input['email'] ?? ''));
        $phone = trim((string)($input['phone'] ?? ''));
        $address = trim((string)($input['address'] ?? ''));
        $password = trim((string)($input['password'] ?? ''));
        $password_confirm = trim((string)($input['password_confirm'] ?? ''));

        $old = [
            'fullname' => $fullName,
            'email' => $email,
            'phone' => $phone,
            'address' => $address,
        ];

        if ($fullName === '')
            return $this->fail('warning', 'Vui lòng nhập họ và tên!', $old);

        if (!preg_match('/^\d{10}$/', $phone)) 
            return $this->fail('warning', 'Số điện thoại sai định dạng!', $old);
        
        if (!filter_var($email, FILTER_VALIDATE_EMAIL))
            return $this->fail('warning', 'Vui lòng kiểm tra lại email!', $old);

        if (!preg_match('/^.{6,20}$/', $password))
            return $this->fail('warning', 'Mật khẩu phải từ 6 đến 20 ký tự!', $old);

        if ($password_confirm !== $password)
            return $this->fail('warning', 'Mật khẩu nhập lại không khớp!', $old);

        if ($address === '') 
            return $this->fail('warning', 'Vui lòng nhập địa chỉ!', $old);

        try {
            $this->pdo->beginTransaction();

            if ($this->userModel->findByEmail($email)) {
                $this->pdo->rollBack();
                return $this->fail('warning', 'Email đã được sử dụng!', $old);
            }
            
            if ($this->userModel->findByPhone($phone)) {
                $this->pdo->rollBack();
                return $this->fail('warning', 'Số điện thoại đã được sử dụng!', $old);
            }

            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            $userId = $this->userModel->create([
                'fullname' => $fullName,
                'email' => $email,
                'phone' => $phone,
                'address' => $address,
                'avatar' => '',
                'password_hash' => $passwordHash,
                'role' => 'customer',
                'is_active' => 1,
            ]);

            $this->pdo->commit();

            return [
                'check' => true,
                'notification' => [
                    'type' => 'success',
                    'message' => 'Đăng ký tài khoản thành công!',
                ],
                'user_id' => $userId,
            ];
        } catch (\Throwable $e) {
            if ($this->pdo->inTransaction())
                $this->pdo->rollBack();

            \App\Core\AppLogger::instance()->error($e);
            return $this->fail('danger', 'Không thể tạo tài khoản lúc này. Vui lòng thử lại!', $old);
        }
    }

    public function login(array $input): array {
        $email = trim((string)($input['email'] ?? ''));
        $password = trim((string)($input['password'] ?? ''));

        $old = [ 'email' => $email, ];

        if (!filter_var($email, FILTER_VALIDATE_EMAIL))
            return $this->fail('warning', 'Vui lòng kiểm tra lại email!', $old);

        if (!preg_match('/^.{6,20}$/', $password))
            return $this->fail('warning', 'Mật khẩu phải từ 6 đến 20 ký tự!', $old);

        $user = $this->userModel->findByEmail($email); 
        $hash = $user['password_hash'] ?? '';

        if (!$user || !password_verify($password, $hash))
            return $this->fail('warning', 'Email hoặc mật khẩu không chính xác!', $old);

        session_regenerate_id(true);
        $_SESSION['auth'] = [
            'id' => $user['id'],
            'full_name' => $user['full_name'],
            'email' => $user['email'],
            'role' => $user['role'],
        ];

        return [
            'check' => true,
            'notification' => [
                'type' => 'success',
                'message' => 'Đăng nhập thành công!',
            ],
            'user_id' => $user['id'],
        ];
    }
    
    public function logout(): array {
        unset($_SESSION['auth']);
        return [
            'notification' => [
                'type' => 'success',
                'message' => 'Đăng xuất thành công!',
            ],
        ];
    }

    private function fail(string $type, string $message, array $old = []): array {
        return [
            'check' => false,
            'old' => $old,
            'notification' => [
                'type' => $type,
                'message' => $message,
            ],
        ];
    }
   
    private function googleClient(string $redirect): Google_Client {
        $clientId = (string)($_ENV['GOOGLE_CLIENT_ID'] ?? '');
        $clientSecret = (string)($_ENV['GOOGLE_CLIENT_SECRET'] ?? '');
        $redirectUri = (string)($redirect);

        if ($clientId === '' || $clientSecret === '' || $redirectUri === '')
            throw new \RuntimeException("Missing GOOGLE_CLIENT_ID/GOOGLE_CLIENT_SECRET/GOOGLE_REDIRECT_URI");

        $client = new Google_Client();
        $client->setClientId($clientId);
        $client->setClientSecret($clientSecret);
        $client->setRedirectUri($redirectUri);

        $client->addScope('openid');
        $client->addScope('email');
        $client->addScope('profile');

        $client->setPrompt('consent');

        return $client;
    }

    public function googleRegisterAuthUrl(): string {
        $client = $this->googleClient($_ENV['GOOGLE_REDIRECT_REGISTER_URI'] ?? '');

        $state = bin2hex(random_bytes(16));

        $_SESSION['google_register_state'] = $state;

        $client->setState($state);

        return $client->createAuthUrl();
    }

    public function handleGoogleRegisterCallback(array $info): array {
        $error = (string)($info['error'] ?? '');
        $state = (string)($info['state'] ?? '');
        $savedState = (string)($_SESSION['google_register_state'] ?? '');
        unset($_SESSION['google_register_state']);
        $code = (string)($info['code'] ?? '');

        if ($error !== '' || $state === '' || $savedState === '' || !hash_equals($savedState, $state) || $code === '')
            return $this->failGoogle('danger', 'Đăng ký thất bại, vui lòng thử lại sau!');

        $client = $this->googleClient($_ENV['GOOGLE_REDIRECT_REGISTER_URI'] ?? '');
        $token = $client->fetchAccessTokenWithAuthCode($code);

        if (!is_array($token) || isset($token['error']))
            return $this->failGoogle('danger', 'Đã có lỗi ra, vui lòng thử lại sau!');

        $client->setAccessToken($token);
        $oauth2 = new Google_Service_Oauth2($client);
        $userInfo = $oauth2->userinfo->get();

        return [
            'check' => true,
            'name' => (string)($userInfo->getName() ?? ''),
            'email' => (string)($userInfo->getEmail() ?? ''),
            'avatar' => (string)($userInfo->getPicture() ?? ''),
        ];
    }

    public function registerFromGoogle(array $userInfo): array {
        $name = trim((string)($userInfo['name'] ?? ''));
        $email = trim((string)($userInfo['email'] ?? ''));
        $avatar = trim((string)($userInfo['avatar'] ?? ''));
        $dummyHash = password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT);

        if ($email === '')
            return $this->failGoogle('danger', 'Email không tồn tại. Vui lòng sử dụng email khác!');

        try {
            $this->pdo->beginTransaction();

            if ($this->userModel->findByEmail($email))
                return $this->failGoogle('warning', 'Email này đã được sử dụng, vui lòng đăng nhập!');

            $userId = $this->userModel->create([
                'fullname' => $name,
                'email' => $email,
                'phone' => '',
                'address' => '',
                'avatar' => $avatar,
                'password_hash' => $dummyHash,
                'role' => 'customer',
                'is_active' => 1,
            ]);

            $this->pdo->commit();

            return [
                'check' => true,
                'notification' => [
                    'type' => 'success',
                    'message' => 'Đăng ký thành công, vui lòng đăng nhập!',
                ],
                'user_id' => $userId,
            ];
        } catch (\Throwable $e) {
            if ($this->pdo->inTransaction())
                $this->pdo->rollBack();

            \App\Core\AppLogger::instance()->error($e);
            return $this->failGoogle('danger', 'Đăng ký tài khoản thất bại!');
        }
    }

    public function googleLoginAuthUrl(): string {
        $client = $this->googleClient($_ENV['GOOGLE_REDIRECT_LOGIN_URI']);

        $state = bin2hex(random_bytes(16));

        $_SESSION['google_login_state'] = $state;

        $client->setState($state);

        return $client->createAuthUrl();
    }

    public function handleGoogleLoginCallback(array $info): array {
        $error = (string)($info['error'] ?? '');
        $state = (string)($info['state'] ?? '');
        $savedState = (string)($_SESSION['google_login_state'] ?? '');
        unset($_SESSION['google_login_state']);
        $code = (string)($info['code'] ?? '');

        if ($error !== '' || $state === '' || $savedState === '' || !hash_equals($savedState, $state) || $code === '') {
            return $this->failGoogle('danger', 'Đăng nhập thất bại, vui lòng thử lại sau!');
        }

        $client = $this->googleClient($_ENV['GOOGLE_REDIRECT_LOGIN_URI']);
        $token = $client->fetchAccessTokenWithAuthCode($code);

        if (!is_array($token) || isset($token['error'])) {
            return $this->failGoogle('danger', 'Đã có lỗi xảy ra, vui lòng thử lại sau!');
        }

        $client->setAccessToken($token);
        $oauth2 = new Google_Service_Oauth2($client);
        $userInfo = $oauth2->userinfo->get();

        $email = (string)($userInfo->getEmail() ?? '');
        if ($email === '') {
            return $this->failGoogle('danger', 'Đăng nhập thất bại, vui lòng thử lại sau!');
        }

        return [
            'check' => true,
            'name' => (string)($userInfo->getName() ?? ''),
            'email' => $email,
            'avatar' => (string)($userInfo->getPicture() ?? ''),
        ];
    }

    public function loginFromGoogle(array $userInfo): array {
        $name = trim((string)($userInfo['name'] ?? ''));
        $email = trim((string)($userInfo['email'] ?? ''));
        $avatar = trim((string)($userInfo['avatar'] ?? ''));

        if ($email === '') {
            return $this->failGoogle('danger', 'Đăng nhập thất bại, vui lòng thử lại sau!');
        }

        $user = $this->userModel->findByEmail($email);

        if (!$user) 
            return $this->failGoogle('warning', 'Email này chưa được đăng ký, vui lòng đăng ký!');
        
        session_regenerate_id(true);
        $_SESSION['auth'] = [
            'id' => $user['id'],
            'full_name' => $user['full_name'],
            'email' => $user['email'],
            'role' => $user['role'],
        ];

        return [
            'check' => true,
            'notification' => [
                'type' => 'success',
                'message' => 'Đăng nhập thành công!',
            ],
            'user_id' => $user['id'],
        ];
    }

    private function failGoogle(string $type, string $message): array {
        return [
            'check' => false,
            'notification' => [
                'type' => $type,
                'message' => $message,
            ],
        ];
    }
}