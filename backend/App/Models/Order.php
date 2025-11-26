<?php
// File: src/Models/Order.php
namespace App\Models;

class Order implements \JsonSerializable
{
    // ... (Semua properti Anda sudah sempurna) ...
    private ?int $id;
    private int $user_id;
    private int $address_id;
    private float $total_price;
    private string $status;
    private ?string $order_date;
    private array $items = [];
    private ?Payment $payment = null;

    // Constructor Anda sudah sempurna
    public function __construct(array $data = [])
    {
        $this->id = $data['id'] ?? null;
        $this->user_id = (int)($data['user_id'] ?? 0);
        $this->address_id = (int)($data['address_id'] ?? 0);
        $this->total_price = (float)($data['total_price'] ?? 0.0);
        $this->status = $data['status'] ?? 'Pending Payment';
        $this->order_date = $data['order_date'] ?? null;
    }

    // ... (Semua Getter Anda sudah sempurna) ...
    public function getId(): ?int
    {
        return $this->id;
    }
    public function getUserId(): int
    {
        return $this->user_id;
    }
    public function getStatus(): string
    {
        return $this->status;
    }
    public function getTotalPrice(): float
    {
        return $this->total_price;
    }
    public function getItems(): array
    {
        return $this->items;
    }
    public function getPayment(): ?Payment
    {
        return $this->payment;
    }
    public function getAddressId(): int
    {
        return $this->address_id;
    }

    // --- Setters ---
    public function setId(int $id): void
    {
        $this->id = $id;
    }
    public function setUserId(int $id): void
    {
        $this->user_id = $id;
    }
    public function setStatus(string $status): void
    {
        $this->status = $status;
    }

    /**
     * PERBAIKAN 1%: Mengubah 'int' menjadi 'float'
     */
    public function setTotalPrice(float $totalPrice): void
    {
        $this->total_price = $totalPrice;
    }

    public function setItems(array $items): void
    {
        $this->items = $items;
    }
    public function setPayment(?Payment $payment): void
    {
        $this->payment = $payment;
    }
    public function setAddressId(int $address_id): void
    {
        $this->address_id = $address_id;
    }

    // jsonSerialize() Anda sudah sempurna
    public function jsonSerialize(): array
    {
        return [
            'id' => $this->id,
            'userId' => $this->user_id,
            'address_id' => $this->address_id,
            'total_price' => $this->total_price,
            'status' => $this->status,
            'order_date' => $this->order_date,
            'items' => $this->items,
            'payment' => $this->payment
        ];
    }
}
