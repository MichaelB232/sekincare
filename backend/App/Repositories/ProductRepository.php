<?php

namespace App\Repositories;

use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\ProductImage;
use App\Config\Database;
use \PDO;


class ProductRepository
{
    private \PDO $pdo;
    public function __construct()
    {
        $this->pdo = Database::connect();
    }

    public function saveProduct(Product $product): Product
    {

        $this->pdo->beginTransaction();
        try {

            if ($product->getId() == null) {
                $stmt = $this->pdo->prepare(
                    "INSERT INTO products(category_id, name, description) 
                     VALUES (:cid, :name, :desc)"
                );
                $stmt->execute([
                    ':cid' => $product->getCategoryId(),
                    ':name' => $product->getName(),
                    ':desc' => $product->getDescription()
                ]);
                $productId = (int)$this->pdo->lastInsertId();
            } else {
                $productId = $product->getId();
                $stmt = $this->pdo->prepare(
                    "UPDATE products SET category_id = :cid, name = :name, description = :desc 
                     WHERE id = :id"
                );
                $stmt->execute([
                    ':cid' => $product->getCategoryId(),
                    ':name' => $product->getName(),
                    ':desc' => $product->getDescription(),
                    ':id' => $productId
                ]);
            }
            $this->pdo->prepare("DELETE FROM product_variants WHERE product_id = :pid")
                ->execute([':pid' => $productId]);

            $stmt_variant = $this->pdo->prepare(
                "INSERT INTO product_variants(product_id, size, price, stock) 
                 VALUES (:pid, :size, :price, :stock)"
            );
            foreach ($product->getVariants() as $variant) {
                $stmt_variant->execute([
                    ':pid' => $productId,
                    ':size' => $variant->getSize(),
                    ':price' => $variant->getPrice(),
                    ':stock' => $variant->getStock(),
                ]);
            }

            $this->pdo->prepare("DELETE FROM product_images WHERE product_id = :pid")
                ->execute([':pid' => $productId]);

            $stmt_image = $this->pdo->prepare(
                "INSERT INTO product_images(product_id, image_url, is_primary) 
                 VALUES (:pid, :url, :primary)"
            );
            foreach ($product->getImages() as $image) {
                $stmt_image->execute([
                    ':pid' => $productId,
                    ':url' => $image->getImageUrl(),
                    ':primary' => $image->isPrimary() ? 1 : 0
                ]);
            }

            $this->pdo->commit();

            return $product;
        } catch (\Exception $e) {
            $this->pdo->rollBack();
            throw new \Exception("Failed to save product: " . $e->getMessage());
        }
    }
    public function deleteProduct(int $product_id): bool
    {
        //Menghapus PRODUK
        $this->pdo->beginTransaction();
        try {
            $stmt_variant = $this->pdo->prepare("DELETE FROM product_variants WHERE product_id = :id");
            $stmt_variant->execute([':pid' => $product_id]);

            $stmt_images = $this->pdo->prepare("DELETE FROM product_images WHERE product_id = :pid");
            $stmt_images->execute([':pid' => $product_id]);

            $stmt_product = $this->pdo->prepare("DELETE FROM products WHERE id = :pid");
            $stmt_product->execute([':pid' => $product_id]);
            $this->pdo->commit();
            return true;
        } catch (\Exception $e) {
            $this->pdo->rollBack();
            throw new \Exception("Failed to delete Product : " . $e->getMessage());
        }
    }
    public function findAll(): array
    {
        //Mengambil semua produk, untuk tampilan katalog secara general
        $stmt = $this->pdo->prepare(
            "SELECT p.*,pi.image_url as primary_image FROM products p 
            LEFT JOIN product_images pi ON pi.product_id = p.id AND pi.is_primary = 1"
        );
        $data = [];
        if ($stmt->execute()) {
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $result = new Product($row);
                if (!empty($row['primary_image'])) {
                    $primary_image = new ProductImage([
                        'image_url' => $row['primary_image'],
                        'is_primary' => 1
                    ]);
                    $result->setImages([$primary_image]);
                }
                $data[] = $result;
            }
        }
        return $data;
    }

    public function findAllByCategoryId(int $category_id): array
    {
        //Mengambil semua produk untuk kategori, untuk tampilan katalog berdasarkan kategori
        $stmt = $this->pdo->prepare(
            "SELECT p.*,pi.image_url AS primary_image FROM products p 
            LEFT JOIN product_images pi ON pi.product_id = p.id AND pi.is_primary = 1
            WHERE p.category_id = :cid"
        );
        $data = [];
        if ($stmt->execute([':cid' => $category_id])) {
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $result = new Product($row);
                if (!empty($row['primary_image'])) {
                    $primary_image = new ProductImage([
                        'image_url' => $row['primary_image'],
                        'is_primary' => 1
                    ]);
                    $result->setImages([$primary_image]);
                }
                $data[] =  $result;
            }
        }
        return $data;
    }
    public function findById(int $id): ?Product
    {
        //Mengambil 1 produk secara detail, untuk halaman produk yang spesifik.
        $stmt_product = $this->pdo->prepare("SELECT * FROM products WHERE id = :id");
        $stmt_product->execute([':id' => $id]);
        $productData = $stmt_product->fetch(PDO::FETCH_ASSOC);
        if (!$productData) {
            return null;
        }
        $product = new Product($productData);

        $stmt_variants = $this->pdo->prepare("SELECT * FROM product_variants WHERE product_id = :id");
        $stmt_variants->execute([':id' => $id]);

        $variants = [];
        while ($row = $stmt_variants->fetch(PDO::FETCH_ASSOC)) {
            $variants[] = new ProductVariant($row);
        }

        $product->setVariants($variants);

        $stmt_images = $this->pdo->prepare(
            "SELECT * FROM product_images WHERE product_id = :id ORDER BY is_primary DESC"
        );
        $stmt_images->execute([':id' => $id]);

        $images = [];
        while ($row = $stmt_images->fetch(PDO::FETCH_ASSOC)) {
            $images[] = new ProductImage($row);
        }

        $product->setImages($images);
        return $product;
    }
    public function findProductByName(string $product_name): array
    {
        //Mengambil produk berdasarkan nama produk
        $stmt = $this->pdo->prepare(
            "SELECT p.*,v.size,v.price FROM products p JOIN product_variants  v ON p.id = v.product_id
            WHERE p.product_name = :name"
        );
        $stmt->execute([':name' => $product_name]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function findLatestRelease(): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT p.*,pi.image_url AS primary_image FROM products p
                JOIN product_images pi ON p.id = pi.product_id AND pi.is_primary = 1
                ORDER BY p.id DESC LIMIT 3"
        );
        $products = [];
        if ($stmt->execute([])) {
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $product = new Product($row);
                if (!empty($row['primary_image'])) {
                    $primaryImage = new ProductImage([
                        'image_url' => $row['primary_image'],
                        'is_primray' => true
                    ]);
                    $product->setImages([$primaryImage]);
                }
                $products[] = $product;
            }
        }
        return $products;
    }

    public function findBestSellers()
    {
        $query = "SELECT p.*,SUM(od.quantity) AS total_sold ,pi.image_url 
                AS primary_image FROM order_details od 
                JOIN product_variants pv ON pv.id = od.variant_id  //(Produk id)
                JOIN products p ON pv.product_id = p.id //
                LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_primary = 1 //Gambar utama
                GROUP BY p.id,p.product_name, pi.image_url 
                ORDER BY total_sold DESC LIMIT 3";
        $stmt = $this->pdo->prepare($query);
        $products = [];
        if ($stmt->execute([])) {
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $product = new Product($row);
                if (!empty($row['primary_image'])) {
                    $primaryImage = new ProductImage([
                        'image_url' => $row['primary_image'],
                        'is_primary' => true
                    ]);
                    $product->setImages([$primaryImage]);
                }
                $products[] = $product;
            }
        }
        return $products;
    }
}
