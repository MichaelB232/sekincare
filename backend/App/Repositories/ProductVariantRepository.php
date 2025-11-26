<?php

namespace App\Repositories;

use App\Models\ProductVariant;
use App\Config\Database;
use \PDO;

class ProductVariantRepository
{
    private \PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::connect();
    }

    public function findById(int $variantId): ?ProductVariant
    {
        $stmt = $this->pdo->prepare("SELECT * FROM product_variants WHERE id = :vid");
        $stmt->execute([':vid' => $variantId]);

        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($result) {

            return new ProductVariant($result);
        }
        return null;
    }
    public function updateStock(int $variantId, int $newStock): bool
    {
        $stmt = $this->pdo->prepare(
            "UPDATE product_variants SET stock = :stock WHERE id = :vid"
        );
        $stmt->execute([
            ':vid' => $variantId,
            ':stock' => $newStock
        ]);
        return $stmt->rowCount() > 0;
    }
}
