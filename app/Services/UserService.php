<?php 
namespace App\Services;

use App\Core\BaseService;
use App\Models\User;

final class UserService extends BaseService {
    private User $userModel;

    public function __construct() {
        parent::__construct();
        $this->userModel = new User($this->pdo);
    }

    public function getAllUsers(): array {
        return $this->userModel->getAllUsers();
    }
}