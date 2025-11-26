<?php

namespace App\Models;

class ProductVariant implements \JsonSerializable
{
    private ?int $id;
    private int $product_id;
    private string $size;  // "30ml", "50ml"
    private float $price;
    private int $stock;


    public function __construct(array $data = [])
    {
        $this->id = $data['id'] ?? null;
        $this->product_id = $data['product_id'] ?? 0;
        $this->size = $data['size'] ?? '';
        $this->price = (float)($data['price'] ?? 0.0);
        $this->stock = (int)($data['stock'] ?? 0);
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
    public function getSize(): string
    {
        return $this->size;
    }
    public function getPrice(): float
    {
        return $this->price;
    }
    public function getStock(): int
    {
        return $this->stock;
    }
    public function setProductId(int $id): void
    {
        $this->product_id = $id;
    }
    public function setSize(string $size): void
    {
        $this->size = trim($size);
    }

    public function setPrice(float $price): void
    {
        if ($price < 0) {
            throw new \InvalidArgumentException("Harga tidak boleh negatif.");
        }
        $this->price = $price;
    }

    public function setStock(int $stock): void
    {
        if ($stock < 0) {
            throw new \InvalidArgumentException("Stok tidak boleh negatif.");
        }
        $this->stock = $stock;
    }


    //Mengontrol output JSON

    public function jsonSerialize(): array
    {
        return [
            'id' => $this->id,
            'product_id' => $this->product_id,
            'size' => $this->size,
            'price' => $this->price,
            'formattedPrice' => '$' . number_format($this->price, 2, '.', ','),
            'stock' => $this->stock
        ];
    }
}
