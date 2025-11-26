<?php

namespace App\Repositories;

use App\Models\Review;
use App\Config\Database;
use \Pdo;

class ReviewRepository
{
    private \PDO $pdo;
    public function __construct()
    {
        $this->pdo = Database::connect();
    }

    public function save(Review $review): Review
    {
        if ($review->getId() == null) {
            $stmt = $this->pdo->prepare(
                "INSERT INTO reviews(product_id,user_id,rating,comment,created_at) VALUES(:p_id,:u_id,:r,:c,NOW())"
            );
            $stmt->execute([
                ':p_id' => $review->getProductId(),
                ':u_id' => $review->getUserId(),
                ':r' => $review->getRating(),
                ':c' => $review->getComment()
            ]);
            $review->setId((int)$this->pdo->lastInsertId());
        } else {
            $stmt = $this->pdo->prepare(
                "UPDATE reviews SET rating=:r, comment=:c WHERE id = :r_id AND user_id = :u_id"
            );
            $stmt->execute([
                ':r' => $review->getRating(),
                ':c' => $review->getComment(),
                ':r_id' => $review->getId(),
                ':u_id' => $review->getUserId()
            ]);
        }
        return $review;
    }

    public function findAllByProductId(int $productId): array
    {
        //Mengambil semua review dari produk berdasarkan id, bisa untuk tampilan review di detail produk
        $stmt = $this->pdo->prepare(
            "SELECT
                r.id,
                r.rating,
                r.comment,
                u.username 
                FROM reviews r 
                    JOIN users u ON r.user_id = u.id
                    WHERE r.product_id = :p_id
                    ORDER BY r.created_at DESC"
        );

        $results = [];
        if ($stmt->execute([':p_id' => $productId])) {
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $results[] = $row;
            }
        }
        return $results;
    }

    public function deleteReview(int $reviewId, int $userId): bool
    {
        //Menghapus review berdasarkan review_id dan juga user yang me-review
        $stmt = $this->pdo->prepare("DELETE FROM reviews WHERE id = :r_id AND user_id = :u_id");
        $stmt->execute([
            ':r_id' => $reviewId,
            ':u_id' => $userId
        ]);
        return $stmt->rowCount() > 0;
    }
    public function findByUserAndProduct(int $userId, int $productId): ?Review
    {
        //Helper untuk service
        $stmt = $this->pdo->prepare("SELECT * FROM reviews WHERE user_id = :uid AND product_id = :pid");
        $stmt->execute([':uid' => $userId, ':pid' => $productId]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        return $data ? new Review($data) : null;
    }
}
