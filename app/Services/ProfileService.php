<?php
namespace App\Services;

use App\Core\Auth;
use App\Core\Database;
use App\Models\User;
use PDO;

final class ProfileService {
    private PDO $pdo;
    private User $userModel;

    public function __construct() {
        $this->pdo = Database::pdo();
        $this->userModel = new User($this->pdo);
    }

    public function getProfile(): array {
        $userId = Auth::id();

        $profile = $this->userModel->findById($userId);
        if (!$profile)
            throw new \RuntimeException('User not found');

        return $profile;
    }   
}