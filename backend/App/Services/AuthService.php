<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\UserRepository;
use Firebase\JWT\JWT;
use Exception;

class AuthService
{
    private UserRepository $userRepository;

    private string $jwtSecretKey = 'RADITYAPASTAGIGI';

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    private function generateJwt(User $user): string
    {
        $issuer = "your-app-domain.com";
        $audience = "your-app-domain.com";
        $issuedAt = time();
        $expireAt = $issuedAt + 3600;

        $payload = [
            'iss' => $issuer,
            'aud' => $audience,
            'iat' => $issuedAt,
            'exp' => $expireAt,
            'data' => [
                'userId' => $user->getId(),
                'email' => $user->getEmail()
            ]
        ];

        return JWT::encode($payload, $this->jwtSecretKey, 'HS256');
    }

    public function register(string $username, string $email, string $password): User
    {
        if ($this->userRepository->findByEmail($email) !== null) {
            throw new Exception("Email already in use", 409);
        }

        if (strlen($password) < 8) {
            throw new Exception("Password must be at least 8 characters", 400);
        }

        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

        $user = new User();
        $user->setEmail($email);
        $user->setUsername($username);
        $user->setPasswordHash($hashedPassword);

        $this->userRepository->saveUser($user);
        return $user;
    }

    public function login(string $email, string $password): array
    {
        $user = $this->userRepository->findByEmail($email);

        if ($user === null) {
            throw new Exception("Invalid credentials", 401);
        }

        if (!password_verify($password, $user->getPasswordHash())) {
            throw new Exception("Invalid credentials", 401);
        }

        $token = $this->generateJwt($user);

        return [
            'user' => $user,
            'token' => $token
        ];
    }
    public function getMe(int $userId): User
    {
        $user = $this->userRepository->findById($userId);
        if ($user === null) {
            throw new \Exception("User not found or banned.", 401);
        }

        return $user;
    }
}
