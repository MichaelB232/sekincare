<?php

namespace App\Repositories;

use App\Config\Database;
use App\Models\CartItem;
use \PDO;

class CartRepository
{
    private \PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::connect();
    }
    public function save(CartItem $item): bool
    {
        if ($item->getId() === null) {
            $stmt = $this->pdo->prepare(
                "INSERT INTO carts(user_id, variant_id, quantity) VALUES(:uid, :vid, :q)"
            );
            return $stmt->execute([
                ':uid' => $item->getUserId(),
                ':vid' => $item->getVariantId(),
                ':q' => $item->getQuantity()
            ]);
        } else {
            $stmt = $this->pdo->prepare(
                "UPDATE carts SET quantity = :q WHERE id = :cid AND user_id = :uid"
            );
            return $stmt->execute([
                ':q' => $item->getQuantity(),
                ':cid' => $item->getId(),
                ':uid' => $item->getUserId()
            ]);
        }
    }
    public function removeItem(int $cartItemId, int $userId): bool
    {
        //Menghapus 1 baris item dari keranjang berdasarkan user
        $stmt = $this->pdo->prepare("DELETE FROM carts WHERE id = :cid AND user_id = :uid");
        $stmt->execute([
            ':cid' => $cartItemId,
            ':uid' => $userId
        ]);
        return $stmt->rowCount() > 0;
    }
    public function findAllByUserId(int $userId): array
    {
        //Mengambil semua keranjang berdasarkan user, untuk tampilan orders
        $stmt = $this->pdo->prepare("SELECT 
                    c.id, 
                    c.user_id, 
                    c.variant_id, 
                    c.kuantitas AS quantity,
                    v.size AS size,
                    v.price AS price,
                    p.product_name AS product_name
                  FROM carts c 
                  JOIN product_variants v ON v.id = c.variant_id
                  JOIN products p ON v.product_id = p.id
                  WHERE c.user_id = :uid");

        $results = [];
        if ($stmt->execute([':uid' => $userId])) {
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $results[] = new CartItem($row);
            }
        }
        return $results;
    }

    public function findById(int $cartId, int $userId)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM carts WHERE id = :id ANd user_id = :uid");
        $stmt->execute([
            ':id' => $cartId,
            ':uid' => $userId
        ]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        return $data ? new CartItem($data) : null;
    }

    public function findByUserAndVariant(int $userId, int $variantId): ?CartItem
    {
        //Helper bagian service untuk user yang sudah memilih variant produk di keranjang
        $stmt = $this->pdo->prepare("SELECT 1 FROM carts WHERE user_id = :uid AND variant_id = :vid");
        $stmt->execute([
            ':uid' => $userId,
            ':vid' => $variantId
        ]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        return $data ? new CartItem($data) : null;
    }

    public function clearCart(int $userId)
    {
        //Menghapus semua item milik user, biasanya setelah checkout
        $stmt = $this->pdo->prepare("DELETE FROM carts WHERE user_id = :uid");
        $stmt->execute([
            ':uid' => $userId
        ]);
        return $stmt->rowCount() > 0;
    }
}
