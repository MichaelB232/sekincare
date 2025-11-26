<?php
// File: src/Models/Review.php
namespace App\Models;

class Review implements \JsonSerializable
{
    private ?int $id;
    private int $product_id;
    private int $user_id;
    private int $rating;
    private ?string $comment;
    private ?string $created_at;

    public function __construct(array $data = [])
    {
        $this->id = $data['id'] ?? null;
        $this->product_id = $data['product_id'] ?? 0;
        $this->user_id = $data['user_id'] ?? 0;
        $this->rating = (int)($data['rating'] ?? 0);
        $this->comment = $data['comment'] ?? null;
        $this->created_at = $data['created_at'] ?? null;
    }

    // --- GETTERS ---
    public function getId(): ?int
    {
        return $this->id;
    }

    public function getRating(): int
    {
        return $this->rating;
    }

    public function getProductId(): int
    {
        return $this->product_id;
    }

    public function getUserId(): int
    {
        return $this->user_id;
    }
    public function getComment(): ?string
    {
        return $this->comment;
    }

    public function setId(int $Id): void
    {
        $this->id = $Id;
    }

    public function setRating(int $rating): void
    {
        if ($rating < 1 || $rating > 5) {
            throw new \InvalidArgumentException("Rating must be between 1 and 5.");
        }
        $this->rating = $rating;
    }

    public function setProductId(int $product_id): void
    {
        if ($product_id <= 0) {
            throw new \InvalidArgumentException("Product ID tidak valid.");
        }
        $this->product_id = $product_id;
    }


    public function setUserId(int $user_id): void
    {
        if ($user_id <= 0) {
            throw new \InvalidArgumentException("User ID tidak valid.");
        }
        $this->user_id = $user_id;
    }

    public function setComment(?string $comment): void
    {
        $this->comment = $comment ? trim($comment) : null;
    }

    /**
     * Mengontrol output JSON untuk API
     */
    public function jsonSerialize(): array
    {
        $formattedDate = $this->created_at
            ? date_format(date_create($this->created_at), \DateTime::ISO8601)
            : null;
        return [
            'id' => $this->id,
            'product_id' => $this->product_id,
            'user_id' => $this->user_id,
            'rating' => $this->rating,
            'comment' => $this->comment,
            'created_at' => $formattedDate
        ];
    }
}
