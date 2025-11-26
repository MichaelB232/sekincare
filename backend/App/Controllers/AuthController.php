<?php

namespace App\Controllers;

use App\Services\AuthService;
use \Exception;
use \Throwable;

class AuthController
{
    private AuthService $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    public function register(array $data): void
    {
        try {
            $username = $data['username'];
            $password = $data['password'];
            $email = $data['email'];

            if (empty($username) || empty($password) || empty($email)) {
                throw new Exception("Username and password are required", 400);
            }
            $user = $this->authService->register($username, $email, $password);

            http_response_code(201);
            echo json_encode([
                'message' => "Registration successful!",
                'user' => $user
            ]);
        } catch (\Throwable $e) {
            $httpStatusCode = $e->getCode() >= 400 ? $e->getCode() : 400;
            http_response_code($httpStatusCode);

            echo json_encode(['error' => $e->getMessage()]);
        }
    }

    public function handleMe(int $userId): void
    {
        try {
            $user = $this->authService->getMe($userId);
            http_response_code(200);
            echo json_encode([
                'authenticated' => true,
                'user' => $user
            ]);
        } catch (\Throwable $e) {
            http_response_code(401);
            echo json_encode([
                'authenticated' => false,
                'error' => $e->getMessage()
            ]);
        }
    }

    public function login(array $data): void
    {
        try {
            $email = $data['email'];
            $password = $data['password'];

            if (empty($email) || empty($password)) {
                throw new \Exception("Email and password are required", 400);
            }
            $isLogin = $this->authService->login($email, $password);
            $user = $isLogin['user'];
            $token = $isLogin['token'];

            // setcookie('auth_token', $token, [
            //     'expires' => time() + 60,
            //     'path' => '/',
            //     'httponly' => true,
            //     'samesite' => 'Lax'
            // ]);

            // setcookie('auth_token', $token, [
            //     'expires' => time() + 3600,
            //     'path' => '/',
            //     'httponly' => true,
            //     'samesite' => 'None',
            //     'secure' => false
            // ]);

            http_response_code(200);
            echo json_encode([
                'message' => 'Login Successful!',
                'user' => $user,
                'token' => $token
            ]);
        } catch (\Throwable $e) {
            $httpsStatusCode = $e->getCode() >= 400 ? $e->getCode() : 400;
            http_response_code($httpsStatusCode);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }
    public function logout(): void
    {
        setcookie('auth_token', '', [
            'expires' => time() - 60, // Waktu di masa lalu
            'path' => '/',
            'httponly' => true,
            'samesite' => 'Strict'
        ]);
        http_response_code(200);
        echo json_encode(['message' => 'Logout successful']);
    }
}
