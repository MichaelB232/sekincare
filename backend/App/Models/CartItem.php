<?php

namespace App\Models;

class CartItem implements \JsonSerializable
{
    private ?int $id;
    private int $user_id;
    private int $variant_id;
    private int $quantity;

    private ?string $product_name = null;
    private ?string $size = null;
    private ?float $price = null;
    private ?string $image_url = null;

    public function __construct(array $data = [])
    {
        // --- SEMUA PERBAIKAN DI SINI ---

        // Menggunakan '?? null' atau '?? 0' untuk keamanan
        $this->id = $data['id'] ?? $data['cart_item_id'] ?? null;

        // Pastikan semua properti INT/FLOAT pakai (int) dan '?? 0'
        $this->user_id = (int)($data['user_id'] ?? 0);
        $this->variant_id = (int)($data['variant_id'] ?? 0);
        $this->quantity = (int)($data['quantity'] ?? 1);

        // Properti JOIN juga dibuat aman (ini yang tidak menyebabkan warning)
        $this->product_name = $data['product_name'] ?? null;
        $this->size = $data['size'] ?? null;
        $this->price = (float)($data['price'] ?? 0.0);
        $this->image_url = $data['image_url'] ?? null;
    }

    public function getId(): ?int
    {
        return $this->id;
    }
    public function getUserId(): int
    {
        return $this->user_id;
    }
    public function getVariantId(): int
    {
        return $this->variant_id;
    }
    public function getQuantity(): int
    {
        return $this->quantity;
    }

    // Getters untuk data JOIN
    public function getProductName(): ?string
    {
        return $this->product_name;
    }
    public function getPrice(): ?float
    {
        return $this->price;
    }
    public function setUserId(int $userId): void
    {
        $this->user_id = $userId;
    }

    public function setVariantId(int $variantId): void
    {
        $this->variant_id = $variantId;
    }

    public function setQuantity(int $quantity): void
    {
        if ($quantity <= 0) {
            throw new \InvalidArgumentException("Quantity > 1!!!!");
        }
        $this->quantity = $quantity;
    }

    public function jsonSerialize(): array
    {
        $subtotal = ($this->price ?? 0) * $this->quantity;
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'variant_id' => $this->variant_id,
            'quantity' => $this->quantity,

            'product_name' => $this->product_name,
            'size' => $this->size,
            'price' => $this->price,
            'image_url' => $this->image_url,

            'subtotal' => $subtotal
        ];
    }
}
