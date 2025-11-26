<?php

namespace App\Repositories;

use App\Models\User;
use App\Config\Database;
use \PDO;

class UserRepository
{
    private \PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::connect();
    }

    public function saveUser(User $user): ?User
    {

        if ($user->getId() == null) {
            $stmt = $this->pdo->prepare("INSERT INTO users(username,email,password_hash,created_at) VALUES (:us,:em,:pw,NOW())");
            $stmt->execute([
                ':us' => $user->getusername(),
                ':em' => $user->getEmail(),
                ':pw' => $user->getPasswordHash(),
            ]);
            $user->setId((int)$this->pdo->lastInsertId());
        } else {
            $stmt = $this->pdo->prepare("UPDATE users SET username=:us,email=:em,password_hash = :pw WHERE user_id = :id");
            $stmt->execute([
                ':us' => $user->getusername(),
                ':em' => $user->getEmail(),
                ':pw' => $user->getPasswordHash(),
                ':id' => $user->getId()
            ]);
        }
        return $user;
    }

    public function findByEmail(string $email): ?User
    {
        //Mengambil user berdasarkan email
        $stmt = $this->pdo->prepare("SELECT * from users WHERE email = :em");
        $stmt->execute([':em' => $email]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($result) {
            return new User($result);
        }
        return null;
    }

    public function findById(int $id): ?User
    {
        //Mengambil user berdasarkan id user
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE user_id = :id");
        $stmt->execute([':id' => $id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($result) {
            return new User($result);
        }
        return null;
    }
}
