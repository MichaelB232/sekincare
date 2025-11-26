<?php


namespace App\Repositories;

use App\Models\Address;
use App\Config\Database;
use \PDO;

class AddressRepository
{
    private \PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::connect();
    }

    public function save(Address $address)
    {
        //Menyimpan / update address ke db
        if ($address->getId() == null) {
            $stmt = $this->pdo->prepare(
                "INSERT INTO addresses(user_id,label,full_address) VALUES (:user_id,:label,:ad)"
            );
            $newId = (int)$this->pdo->lastInsertId();
            $address->setId($newId);
            $stmt->execute([
                ':user_id' => $address->getUserId(),
                ':label' => $address->getLabel(),
                ':ad' => $address->getFullAddress()
            ]);
        } else {
            $stmt = $this->pdo->prepare(
                "UPDATE addresses SET label=:label, full_address=:ad 
                    WHERE user_id = :uid AND address_id = :a_id"
            );
            $stmt->execute([
                ':uid' => $address->getUserId(),
                ':label' => $address->getLabel(),
                ':ad' => $address->getFullAddress(),
                ':a_id' => $address->getId()
            ]);
        }
        $newId = (int)$this->pdo->lastInsertId();
        $address->setId($newId);
    }
    public function findAllByUserId(int $userId): ?array
    {
        //Mengambil semua address pada user, karena user bisa memiliki lebih dari 1 address 
        $results = [];
        $stmt = $this->pdo->prepare(
            "SELECT * FROM addresses WHERE user_id = :u_id"
        );

        if ($stmt->execute(['u_id' => $userId])) {
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $address = new Address($row);
                $results[] = $address;
            }
        }
        return $results;
    }

    public function findUserAddressById(int $addressId, int $userId): ?Address
    {
        //Mengambil 1 address spesifik dari user
        $stmt = $this->pdo->prepare(
            "SELECT * FROM addresses WHERE user_id = :u_id AND address_id = :a_id"
        );
        $stmt->execute(
            [
                ':u_id' => $userId,
                ':a_id' => $addressId
            ],
        );
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($data) {
            return new Address($data);
        }
        return null;
    }

    public function deleteAddress(int $userId, int $addressId): ?bool
    {
        //DELETE address dari database
        $stmt = $this->pdo->prepare(
            "DELETE FROM addresses WHERE id = :a_id AND user_id = :u_id"
        );
        return $stmt->execute([
            ':a_id' => $addressId,
            ':u_id' => $userId
        ]);
    }
}
