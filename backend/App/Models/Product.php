<?php
// File: src/Models/Product.php
namespace App\Models;

class Product implements \JsonSerializable
{
    private ?int $id;
    private int $category_id; // Foreign Key
    private string $product_name;
    private ?string $product_description;

    private array $variant = [];
    private array $images = [];

    public function __construct(array $data = [])
    {
        $this->id = $data['id'] ?? null;
        $this->category_id = $data['category_id'] ?? 0;
        $this->product_name = $data['product_name'] ?? '';
        $this->product_description = $data['description'] ?? null;
    }

    // --- Getters 
    public function getId(): ?int
    {
        return $this->id;
    }
    public function getName()
    {
        return $this->product_name;
    }
    public function getDescription()
    {
        return $this->product_description;
    }
    public function getCategoryId()
    {
        return $this->getCategoryId();
    }
    public function getVariants(): array
    {
        return $this->variant;
    }
    public function getImages(): array
    {
        return $this->images;
    }

    public function setVariants(array $variant)
    {
        $this->variant = $variant;
    }
    public function setImages(array $images)
    {
        $this->images = $images;
    }

    public function setId(int $id)
    {
        $this->id = $id;
    }
    public function setName(string $name)
    {
        $this->product_name = $name;
    }
    public function setDescription(string $desc)
    {
        $this->product_description = $desc;
    }

    /**
     * Controls the JSON output for the API.
     */
    public function jsonSerialize(): array
    {
        return [
            'id' => $this->id,
            'category_id' => $this->category_id,
            'name' => $this->product_name,
            'description' => $this->product_description,
            'variants' => $this->variant,
            'images' => $this->images
        ];
    }
}
