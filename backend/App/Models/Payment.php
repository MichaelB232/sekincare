<?php
// File: src/Models/Payment.php
namespace App\Models;

class Payment implements \JsonSerializable
{
    private ?int $id;
    private int $order_id;
    private string $payment_method;
    private float $amount;
    private ?string $payment_date;

    public function __construct(array $data = [])
    {
        $this->id = $data['id'] ?? null;
        $this->order_id = (int)($data['order_id'] ?? 0);
        $this->payment_method = $data['payment_method'] ?? 'unknown';
        $this->amount = (float)($data['amount'] ?? 0.0);
        $this->payment_date = $data['payment_date'] ?? null;
    }

    // --- Getters ---
    public function getId(): ?int
    {
        return $this->id;
    }
    public function getOrderId(): int
    {
        return $this->order_id;
    }
    public function getAmount(): float
    {
        return $this->amount;
    }
    public function getMethod(): string
    {
        return $this->payment_method;
    }

    // --- Setters ---
    public function setPaidAt(string $date): void
    {
        $this->payment_date = $date;
    }
    public function setMethod(string $method): void
    {
        $this->payment_method = $method;
    }
    public function setOrderId(int $orderId)
    {
        $this->order_id = $orderId;
    }
    public function setAmount(float $amount)
    {
        $this->amount = $amount;
    }

    /**
     * Mengontrol output JSON untuk API
     */
    public function jsonSerialize(): array
    {
        return [
            'id' => $this->id,
            'order_id' => $this->order_id,
            'payment_method' => $this->payment_method,
            'amount' => $this->amount,
            'payment_date' => $this->payment_date
        ];
    }
}
