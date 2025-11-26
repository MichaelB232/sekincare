<?php

namespace App\Models;

class ProductImage implements \JsonSerializable
{

    private ?int $id;
    private int $product_id;
    private string $image_url;
    private bool $is_primary;

    public function __construct(array $data = [])
    {
        $this->id = $data['id'] ?? null;
        $this->product_id = $data['product_id'] ?? 0;
        $this->image_url = $data['image_url'] ?? '';
        $this->is_primary = (bool)($data['is_primary'] ?? false);
    }

    // --- Getters ---
    public function getId(): ?int
    {
        return $this->id;
    }
    public function getProductId(): int
    {
        return $this->product_id;
    }
    public function getImageUrl(): string
    {
        return $this->image_url;
    }
    public function isPrimary(): bool
    {
        return $this->is_primary;
    }

    // --- Setters ---
    public function setProductId(int $id): void
    {
        $this->product_id = $id;
    }
    public function setImageUrl(string $url): void
    {
        $this->image_url = $url;
    }
    public function setIsPrimary(bool $status): void
    {
        $this->is_primary = $status;
    }

    //Mengontrol output JSON

    public function jsonSerialize(): array
    {
        return [
            'id' => $this->id,
            'image_url' => $this->image_url,
            'is_primary' => $this->is_primary
        ];
    }
}
