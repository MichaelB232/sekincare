<?php
// File: src/Models/Category.php
namespace App\Models;

class Category implements \JsonSerializable
{
    private ?int $id;
    private string $category_name;
    private ?string $category_description;

    public function __construct(array $data = [])
    {
        $this->id = $data['id'] ?? null;
        $this->category_name = $data['category_name'] ?? '';
        $this->category_description = $data['category_description'] ?? null;
    }

    // --- Getters/Setters ---
    public function getId(): ?int
    {
        return $this->id;
    }
    public function getName(): string
    {
        return $this->category_name;
    }

    /**
     * Controls the JSON output for the API.
     */
    public function jsonSerialize(): array
    {
        return [
            'id' => $this->id,
            'category_name' => $this->category_name,
            'category_description' => $this->category_description
        ];
    }
}
