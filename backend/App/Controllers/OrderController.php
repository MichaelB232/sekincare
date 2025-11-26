<?php

namespace App\Controllers;

use App\Services\OrderService;
use \Exception;

class OrderController
{
    private OrderService $orderService;
    public function __construct(OrderService $orderService)
    {
        $this->orderService = $orderService;
    }

    public function createOrder(int $userId, array $data): void
    {
        try {
            // 1. Validasi Input Dasar (Controller Level)
            $shippingData = $data['shippingData'] ?? null;
            $paymentMethod = $data['paymentMethod'] ?? null;
            $courierData = $data['CourierData'] ?? null;
            $items = $data['items'] ?? null;

            if (empty($shippingData) || empty($paymentMethod) || empty($courierData) || empty($items)) {
                throw new \Exception("Missing critical data for order processing (Shipping, Payment, or Items).", 400);
            }
            // Service akan menjalankan transaksi untuk: Save Address, Save Order/Detail, Save Payment
            $newOrder = $this->orderService->createOrderFromBuyNow(
                $userId,
                $shippingData,
                $courierData,
                $paymentMethod,
                $items
            );

            // 3. Kirim Response Sukses (201 Created)
            http_response_code(201);
            echo json_encode([
                'message' => 'Checkout Successful! Your order is being processed.',
                'orderId' => $newOrder->getId()
            ]);
        } catch (\Throwable $e) {
            // 4. JARING PENGAMAN (Menangkap error dari Database Transaction/Service)
            $httpStatusCode = ($e->getCode() >= 400 && $e->getCode() < 600) ? $e->getCode() : 500;
            http_response_code($httpStatusCode);

            echo json_encode([
                'error' => true,
                'message' => $e->getMessage()
            ]);
        }
    }
    public function listUserOrders(int $user_id)
    {
        try {
            $items = $this->orderService->listUserOrders($user_id);
            http_response_code(200);
            echo json_encode(['items' => $items]);
        } catch (\Throwable $e) {
            $httpsStatusCode = $e->getCode() >= 400 ? $e->getCode() : 500;
            http_response_code($httpsStatusCode);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }
    public function getOrderDetail(int $user_id, int $order_id)
    {
        //History Pesanan
        try {
            $item = $this->orderService->getOrderDetail($order_id, $user_id);
            http_response_code(200);
            echo json_encode(['item' => $item]);
        } catch (\Throwable $e) {
            $httpsStatusCode = $e->getCode() >= 400 ? $e->getCode() : 500;
            http_response_code($httpsStatusCode);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }
}
