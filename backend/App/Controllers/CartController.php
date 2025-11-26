<?php

namespace App\Controllers;

use App\Services\CartService;
use \Exception;

class CartController
{
    private CartService $cartService;
    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    public function getCart(int $user_id)
    {
        try {
            $cartItems = $this->cartService->getCart($user_id);
            http_response_code(200);
            echo json_encode(['cart_items' => $cartItems]);
        } catch (\Throwable $e) {
            $httpsStatusCode = $e->getCode() >= 400 ? $e->getCode() : 500;
            http_response_code($httpsStatusCode);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }
    public function addItem(array $data)
    {
        try {
            if (empty($data['variant_id'] || empty($data['quantity'] || empty($data["user_id"])))) {
                throw new \Exception("Something is missing!", 400);
            }
            $user_id = $data['user_id'];
            $variant_id = $data['variant_id'] ?? null;
            $quantity = $data['quantity'] ?? null;
            $this->cartService->addItem($user_id, $variant_id, $quantity);
            http_response_code(200);
            echo json_encode(['message' => 'Item succesfully added to cart']);
        } catch (\Throwable $e) {
            $httpsStatusCode = $e->getCode() >= 400 ? $e->getCode() : 500;
            http_response_code($httpsStatusCode);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }
    public function updateQuantity($user_id, $cart_id, array $data)
    {
        try {
            $newQuantity = $data['quantity'];
            $this->cartService->updateItemQuantity($user_id, $cart_id, $newQuantity);
            http_response_code(200);
            echo json_encode(['message' => 'Successfully updated quantity']);
        } catch (\Throwable $e) {
            $httpsStatusCode = $e->getCode() >= 400 ? $e->getCode() : 500;
            http_response_code($httpsStatusCode);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }
    public function removeItem($user_id, $cartId)
    {
        try {
            $this->cartService->removeItem($user_id, $cartId);
            http_response_code(200);
            echo json_encode(['message' => 'Item successfully deleted cart']);
        } catch (\Throwable $e) {
            $httpsStatusCode = $e->getCode() >= 400 ? $e->getCode() : 500;
            http_response_code($httpsStatusCode);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }
}
