<?php

namespace App\Models;

class OrderDetail implements \JsonSerializable
{
    private int $order_id;
    private int $variant_id;
    private int $quantity;
    private float $price_at_purchase;


    public function __construct(array $data = [])
    {
        $this->order_id = (int)($data['order_id'] ?? 0);
        $this->variant_id = (int)($data['variant_id'] ?? 0);
        $this->quantity = (int)($data['quantity'] ?? 0);
        $this->price_at_purchase = (float)($data['price_at_purchase'] ?? 0.0);
    }

    // --- Getters ---
    public function getOrderId(): int
    {
        return $this->order_id;
    }
    public function getVariantId(): int
    {
        return $this->variant_id;
    }
    public function getQuantity(): int
    {
        return $this->quantity;
    }
    public function getPriceAtPurchase(): float
    {
        return $this->price_at_purchase;
    }
    /**
     * Mengontrol output JSON untuk API
     */
    public function jsonSerialize(): array
    {
        return [
            'order_id' => $this->order_id,
            'variant_id' => $this->variant_id,
            'quantity' => $this->quantity,
            'price_at_purchase' => $this->price_at_purchase,
        ];
    }
}
