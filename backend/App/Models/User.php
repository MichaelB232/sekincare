<?php

namespace App\Models;

class User implements \JsonSerializable
{

    private ?int $id;
    private string $username;
    private string $email;
    private string $password_hash;
    private ?string $createdAt;

    public function __construct(array $data = [])
    {
        $this->id = $data['id'] ?? null;
        $this->username = $data['username'] ?? '';
        $this->email = $data['email'] ?? '';
        $this->password_hash = $data['password_hash'] ?? '';
        $this->createdAt = $data['created_at'] ?? null;
    }

    public function getId(): ?int
    {
        return $this->id;
    }
    public function getusername(): string
    {
        return $this->username;
    }
    public function getEmail(): string
    {
        return $this->email;
    }
    public function getPasswordHash(): string
    {
        return $this->password_hash;
    }
    public function setId(int $id): void
    {
        $this->id = $id;
    }
    public function setusername(string $name): void
    {
        $this->username = trim($name);
    }

    public function setEmail(string $email): void
    {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new \InvalidArgumentException("Invalid email format.");
        }
        $this->email = strtolower(trim($email));
    }

    public function setPasswordHash(string $hash): void
    {
        $this->password_hash = $hash;
    }

    public function jsonSerialize(): array
    {
        return [
            'id' => $this->id,
            'username' => $this->username,
            'email' => $this->email,
            'created_at' => $this->createdAt
        ];
    }
}
