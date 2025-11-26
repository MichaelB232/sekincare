<?php

namespace App\Services;

use App\Repositories\CartRepository;
use App\Repositories\ProductVariantRepository;
use App\Models\CartItem;
use \Exception;

class CartService
{
    private CartRepository $cartRepository;
    private ProductVariantRepository $variantRepository;

    public function __construct(
        CartRepository $cartRepository,
        ProductVariantRepository $variantRepository
    ) {
        $this->cartRepository = $cartRepository;
        $this->variantRepository = $variantRepository;
    }
    public function getCart(int $userId): array
    {
        return $this->cartRepository->findAllByUserId($userId);
    }

    public function addItem(int $userId, int $variant_id, int $quantity)
    {
        if ($quantity <= 0) {
            throw new \Exception("Quantity must be at least 1", 400);
        }

        $variant = $this->variantRepository->findById($variant_id);
        if ($variant == null) {
            throw new \Exception("Product not found", 404);
        }

        $item = $this->cartRepository->findByUserAndVariant($userId, $variant_id);
        if ($item == null) {
            if ($quantity > $variant->getStock()) {
                throw new \Exception("Not enough stock available", 409);
            }
            $item = new CartItem();
            $item->setQuantity($quantity);
            $item->setUserId($userId);
            $item->setVariantId($variant_id);
        } else {
            $newQuantity = $item->getQuantity() + $quantity;
            if ($newQuantity > $variant->getStock()) {
                throw new \Exception("Not enough stock available", 409);
            }
            $item->setQuantity($newQuantity);
        }
        $this->cartRepository->save($item);

        return $item;
    }
    public function updateItemQuantity(int $userId, int $cartItemId, int $newQuantity): ?CartItem
    {
        if ($newQuantity <= 0) {
            $this->removeItem($userId, $cartItemId);
            return null;
        }

        $item = $this->cartRepository->findById($cartItemId, $userId);
        if ($item === null) {
            throw new Exception("Cart item not found or permission denied", 404);
        }
        $variant = $this->variantRepository->findById($item->getVariantId());
        if ($variant == null) {
            $this->cartRepository->removeItem($cartItemId, $userId);
            throw new Exception("Product for this item no longer exist", 1);
        }
        if ($variant->getStock() < $newQuantity) {
            throw new \Exception("Not enough stock available", 409);
        }
        $item->setQuantity($newQuantity);
        $this->cartRepository->save($item);

        return $item;
    }

    public function removeItem(int $userId, int $cartItemId): bool
    {
        $success =  $this->cartRepository->removeItem($cartItemId, $userId);
        if (!$success) {
            throw new \Exception("Item not found in cart", 404);
        }
        return true;
    }
}
