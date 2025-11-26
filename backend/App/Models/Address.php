<?php

namespace App\Models;

class Address implements \JsonSerializable
{

    private ?int $id;
    private int $user_id;
    private string $label;
    private string $full_address;

    public function __construct(array $data = [])
    {
        $this->id = $data['id'] ?? null;
        $this->user_id = $data['user_id'] ?? 0;
        $this->label = $data['label'] ?? '';
        $this->full_address = $data['full_address'] ?? '';
    }

    // --- Getters ---
    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUserId(): int
    {
        return $this->user_id;
    }

    public function getLabel(): string
    {
        return $this->label;
    }

    public function getFullAddress(): string
    {
        return $this->full_address;
    }

    // --- Setters -
    public function setLabel(string $label): void
    {
        $this->label = trim($label);
    }

    public function setFullAddress(string $address): void
    {
        if (empty(trim($address))) {
            throw new \InvalidArgumentException("Address cannot be empty.");
        }
        $this->full_address = trim($address);
    }

    public function setUserId(int $userId): void
    {
        $this->user_id = $userId;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function jsonSerialize(): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'label' => $this->label,
            'full_address' => $this->full_address
        ];
    }
}
