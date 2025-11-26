<?php

namespace App\Repositories;

use App\Config\Database;
use App\Models\Category;
use \PDO;

class CategoryRepository
{
    private \PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::connect();
    }

    public function findAllCategory()
    {
        //Mengambil semua kategori
        $stmt = $this->pdo->prepare("SELECT * FROM categories");

        $results = [];
        if ($stmt->execute()) {
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $results[] = $row;
            }
        }
        return $results;
    }
    public function findCategoryByName(string $category_name): int
    {
        //Mengambil kategori berdasarkan nama
        $stmt = $this->pdo->prepare("SELECT category_id FROM categories WHERE category_name = :cat");
        $stmt->execute([':cat' => $category_name]);
        return $stmt->fetchColumn();
    }
}
