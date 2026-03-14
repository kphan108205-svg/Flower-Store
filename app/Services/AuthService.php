<?php
namespace App\Services;

use App\Core\BaseService;
use App\Models\User;
use Google_Client;
use Google_Service_Oauth2;

final class AuthService extends BaseService {
    private User $userModel;

    public function __construct() {
        parent::__construct();
        $this->userModel = new User($this->pdo);
    }
    
    public function register(array $input): array {
        $validationError = $this->validate($input, [
            'fullname'          => 'required',
            'phone'             => 'required|phone',
            'email'             => 'required|email',
            'password'          => 'required|min:6|max:20',
            'password_confirm'  => 'required|matches:password',
            'address'           => 'required',
        ]);

        if ($validationError) return $validationError;

        $data = $this->validatedData();

        try {
            $this->begin();

            if ($this->userModel->findByPhone($data['phone'])) {
                $this->rollBack();
                return $this->fail('warning', 'Số điện thoại đã được sử dụng!', $data);
            }

            if ($this->userModel->findByEmail($data['email'])) {
                $this->rollBack();
                return $this->fail('warning', 'Email đã được sử dụng!', $data);
            }

            $passwordHash = password_hash($data['password'], PASSWORD_DEFAULT);

            $userId = $this->userModel->create([
                'fullname'        => $data['fullname'],
                'email'           => $data['email'],
                'phone'           => $data['phone'],
                'address'         => $data['address'],
                'avatar'          => '',
                'password_hash'   => $passwordHash,
                'role'            => 'customer',
                'is_active'       => 1,
                'is_password_set' => 1,
            ]);

            $this->commit();

            return $this->success('Đăng ký tài khoản thành công!', ['user_id' => $userId]);

        } catch (\Throwable $e) {
            $this->rollBack();

            $this->logException($e);
            return $this->fail('danger', 'Không thể tạo tài khoản lúc này. Vui lòng thử lại!', $data);
        }
    }

    public function login(array $input): array {
        $validationError = $this->validate($input, [
            'email' => 'required|email',
            'password' => 'required|min:6|max:20',
        ]);

        if ($validationError) return $validationError;

        $data = $this->validatedData();

        $user = $this->userModel->findByEmail($data['email']); 
        $hash = $user['password_hash'] ?? '';

        if (!$user || !password_verify($data['password'], $hash))
            return $this->fail('warning', 'Email hoặc mật khẩu không chính xác!', $data);

        if ((int)($user['is_active'] ?? 1) !== 1)
            return $this->fail('warning', 'Tài khoản của bạn đã bị khóa!', $data);
            
        session_regenerate_id(true);
        $_SESSION['auth'] = [
            'id'        => $user['id'],
            'full_name' => $user['full_name'],
            'email'     => $user['email'],
            'role'      => $user['role'],
        ];

        return $this->success('Đăng nhập thành công!', ['user_id' => $user['id']]);
    }
    
    public function logout(): array {
        unset($_SESSION['auth']);
        return $this->success('Đăng xuất thành công!');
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
        $client = $this->googleClient($_ENV['GOOGLE_REDIRECT_REGISTER_URI']);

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

        $client = $this->googleClient($_ENV['GOOGLE_REDIRECT_REGISTER_URI']);
        $token = $client->fetchAccessTokenWithAuthCode($code);

        if (!is_array($token) || isset($token['error']))
            return $this->failGoogle('danger', 'Đã có lỗi ra, vui lòng thử lại sau!');

        $client->setAccessToken($token);
        $oauth2 = new Google_Service_Oauth2($client);
        $userInfo = $oauth2->userinfo->get();

        return [
            'check'  => true,
            'name'   => (string)($userInfo->getName() ?? ''),
            'email'  => (string)($userInfo->getEmail() ?? ''),
            'avatar' => (string)($userInfo->getPicture() ?? ''),
        ];
    }

    public function registerFromGoogle(array $userInfo): array {
        $name = trim((string)($userInfo['name'] ?? ''));
        $email = trim((string)($userInfo['email'] ?? ''));
        $avatar = trim((string)($userInfo['avatar'] ?? ''));
        $dummyHash = password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT);

        if ($email === '')
            return $this->failGoogle('warning', 'Email không tồn tại. Vui lòng sử dụng email khác!');

        try {
            $this->begin();

            if ($this->userModel->findByEmail($email))
                return $this->failGoogle('warning', 'Email này đã được sử dụng, vui lòng đăng nhập!');

            $userId = $this->userModel->create([
                'fullname'        => $name,
                'email'           => $email,
                'phone'           => '',
                'address'         => '',
                'avatar'          => $avatar,
                'password_hash'   => $dummyHash,
                'role'            => 'customer',
                'is_active'       => 1,
                'is_password_set' => 0,
            ]);

            $this->commit();

            return [
                'check' => true,
                'notification' => [
                    'type'    => 'success',
                    'message' => 'Đăng ký thành công, vui lòng đăng nhập!',
                ],
                'user_id' => $userId,
            ];
        } catch (\Throwable $e) {
            $this->rollBack();

            $this->logException($e);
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

        if ($error !== '' || $state === '' || $savedState === '' || !hash_equals($savedState, $state) || $code === '')
            return $this->failGoogle('danger', 'Đăng nhập thất bại, vui lòng thử lại sau!');

        $client = $this->googleClient($_ENV['GOOGLE_REDIRECT_LOGIN_URI']);
        $token = $client->fetchAccessTokenWithAuthCode($code);

        if (!is_array($token) || isset($token['error']))
            return $this->failGoogle('danger', 'Đã có lỗi xảy ra, vui lòng thử lại sau!');

        $client->setAccessToken($token);
        $oauth2 = new Google_Service_Oauth2($client);
        $userInfo = $oauth2->userinfo->get();

        return [
            'check'  => true,
            'name'   => (string)($userInfo->getName() ?? ''),
            'email'  => (string)($userInfo->getEmail() ?? ''),
            'avatar' => (string)($userInfo->getPicture() ?? ''),
        ];
    }

    public function loginFromGoogle(array $userInfo): array {
        $email = trim((string)($userInfo['email'] ?? ''));

        $user = $this->userModel->findByEmail($email);

        if (!$user) 
            return $this->failGoogle('warning', 'Email này chưa được đăng ký, vui lòng đăng ký!');
        
        if ((int)($user['is_active'] ?? 1) !== 1) 
            return $this->failGoogle('warning', 'Tài khoản của bạn đã bị khóa!');

        session_regenerate_id(true);
        $_SESSION['auth'] = [
            'id'        => $user['id'],
            'full_name' => $user['full_name'],
            'email'     => $user['email'],
            'role'      => $user['role'],
        ];

        return [
            'check' => true,
            'notification' => [
                'type'    => 'success',
                'message' => 'Đăng nhập thành công!',
            ],
            'user_id' => $user['id'],
        ];
    }

    private function failGoogle(string $type, string $message): array {
        return [
            'check' => false,
            'notification' => [
                'type'    => $type,
                'message' => $message,
            ],
        ];
    }
}