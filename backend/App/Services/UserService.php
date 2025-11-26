<?php

namespace App\Services;

use App\Models\Address;
use App\Models\User;
use App\Repositories\UserRepository;
use App\Repositories\AddressRepository;
use \Exception;

class UserService
{
    private UserRepository $userRepository;
    private AddressRepository $addressRepository;

    public function __construct(UserRepository $userRepository, AddressRepository $addressRepository)
    {
        $this->userRepository = $userRepository;
        $this->addressRepository = $addressRepository;
    }

    public function getProfile(int $userId): User
    {
        $user = $this->userRepository->findById($userId);
        if ($user == null) {
            throw new \Exception("User Not Found", 404);
        }
        return $user;
    }

    public function updateUser(int $userId, array $data)
    {
        $user = $this->userRepository->findById($userId);
        if (isset($data['username'])) {
            $user->setusername($data['username']);
        }
        if (isset($data['email'])) {
            if ($data['email'] !== $user->getEmail()) {
                if ($this->userRepository->findByEmail($data['email']) !== null) {
                    throw new \Exception("Email already in use", 409);
                }
            }
            $user->setEmail($data['email']);
        }
        $this->userRepository->saveUser($user);
        return $user;
    }

    public function changePassword(int $userId, string $newPassword, string $oldPassword): bool
    {
        $user = $this->userRepository->findById($userId);
        if (strlen($newPassword) < 8) {
            throw new \Exception("Passwrod must be at least 8 characters", 400);
        }

        if (!password_verify($oldPassword, $user->getPasswordHash())) {
            throw new \Exception("Old password is not correct", 401);
        }
        $newHashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);
        $user->setPasswordHash($newHashedPassword);
        $this->userRepository->saveUser($user);
        return true;
    }

    public function getUserAddresses(int $userId): array
    {
        return $this->addressRepository->findAllByUserId($userId);
    }

    public function addAddress(int $userId, array $data): Address
    {
        $address = new Address();
        $address->setFullAddress($data['full_address']);
        $address->setLabel($data['label']);
        $address->setUserId($userId);
        $this->addressRepository->save($address);
        return $address;
    }

    public function deleteAddress(int $userId, int $addressId): bool
    {
        $success = $this->addressRepository->deleteAddress($userId, $addressId);

        if (!$success) {
            throw new \Exception("Address not found", 404);
        }
        return true;
    }
}
