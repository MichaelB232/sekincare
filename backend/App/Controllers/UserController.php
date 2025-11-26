<?php

namespace App\Controllers;

use App\Services\UserService;
use \Exception;
use \Throwable;

class UserController
{
    private UserService $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function getProfile(int $user_id): void
    {
        try {
            $user = $this->userService->getProfile($user_id);
            http_response_code(200);
            echo json_encode(['user' => $user]);
        } catch (\Throwable $e) {
            $httpsStatusCode = $e->getCode() >= 400 ? $e->getCode() : 400;
            http_response_code($httpsStatusCode);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

    public function updateProfile(int $user_id, array $data): void
    {
        try {
            if (empty($data)) {
                throw new \Exception("No data provided for update", 400);
            }
            $updatedUser = $this->userService->updateUser($user_id, $data);

            http_response_code(200);
            echo json_encode([
                'message' => 'Update Succesful!',
                'user' => $updatedUser
            ]);
        } catch (\Throwable $e) {
            $httpsStatusCode = $e->getCode() >= 400 ? $e->getCode() : 400;
            http_response_code($httpsStatusCode);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

    public function changePassword(int $user_id, array $data)
    {
        try {
            if (empty($data['oldPassword']) || empty($data['newPassword'])) {
                throw new \Exception("Oldpassword and newPassword are required", 400);
            }
            $oldPassword = $data['oldPassword'] ?? null;
            $newPassword = $data['newPassword'] ?? null;

            $updatedUser = $this->userService->changePassword($user_id, $newPassword, $oldPassword);
            http_response_code(200);
            echo json_encode([
                'message' => 'Password Changed successfully',

            ]);
        } catch (\Throwable $e) {
            $httpsStatusCode = $e->getCode() >= 400 ? $e->getCode() : 400;
            http_response_code($httpsStatusCode);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }
    public function getAddress(int $user_id)
    {
        try {
            $addresses = $this->userService->getUserAddresses($user_id);
            http_response_code(200);
            echo json_encode(['addresses' => $addresses]);
        } catch (\Throwable $e) {
            $httpsStatusCode = $e->getCode() >= 400 ? $e->getCode() : 400;
            http_response_code($httpsStatusCode);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

    public function addAddresses(int $user_id, array $data)
    {
        try {
            if (empty($data['label']) || empty($data['full_address'])) {
                throw new Exception("Label and full address are required", 400);
            }
            $this->userService->addAddress($user_id, $data);
            http_response_code(200);
            echo json_encode(['message' => 'Address added succesfully']);
        } catch (\Throwable $e) {
            $httpsStatusCode = $e->getCode() >= 400 ? $e->getCode() : 400;
            http_response_code($httpsStatusCode);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }
    public function deleteAddresses(int $user_id, int $address_id)
    {
        try {

            $this->userService->deleteAddress($user_id, $address_id);
            http_response_code(200);
            echo json_encode(['message' => "Address deleted succesfully"]);
        } catch (\Throwable $e) {
            $httpsStatusCode = $e->getCode() >= 400 ? $e->getCode() : 400;
            http_response_code($httpsStatusCode);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }
}
