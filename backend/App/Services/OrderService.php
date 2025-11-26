<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\CartItem;
use App\Models\Payment;
use App\Models\Address;
use App\Repositories\OrderRepository;
use App\Repositories\CartRepository;
use App\Repositories\PaymentRepository;
use App\Repositories\AddressRepository;
use \Exception;


class OrderService
{
    private OrderRepository $orderRepository;
    private CartRepository $cartRepository;
    private AddressRepository $AddressRepository;
    private PaymentRepository $paymentRepository;

    public function __construct(OrderRepository $orderRepository, CartRepository $cartRepository, PaymentRepository $paymentRepository, AddressRepository  $addressRepository)
    {
        $this->orderRepository = $orderRepository;
        $this->cartRepository = $cartRepository;
        $this->paymentRepository = $paymentRepository;
        $this->AddressRepository = $addressRepository;
    }
    // public function createOrderFromCart(int $userId, string $address, string $paymentMethod)
    // {
    //     $cartItems = $this->cartRepository->findAllByUserId($userId);

    //     // if (empty($cartItems)) {
    //     //     throw new \Exception("Your Cart is empty", 400);
    //     // }
    //     $address = new Address();
    //     $address->setUserId($userId);
    //     $address->setLabel('Primary Checkout');
    //     $address->setFullAddress($address);
    //     $addressId = $address->getId();
    //     $this->AddressRepository->save($address);

    //     $totalPrice = 0;
    //     $orderDetails = [];
    //     foreach ($cartItems as $item) {

    //         $subtotal = $item->getQuantity() * $item->getPrice();
    //         $totalPrice += $subtotal;

    //         $orderDetail = new OrderDetail([
    //             'variant_id' => $item->getVariantId(),
    //             'quantity' => $item->getQuantity(),
    //             'price_at_purchase' => $item->getPrice()
    //         ]);
    //         $orderDetails[] = $orderDetail;
    //     }
    //     $order = new Order();
    //     $order->setUserId($userId);
    //     $order->setAddressId($addressId);
    //     $order->setStatus("Pending Payment");
    //     $order->setTotalPrice($totalPrice);
    //     $order->setItems($orderDetails);

    //     $newOrder = $this->orderRepository->saveOrder($order);
    //     $payment = new Payment();
    //     $payment->setOrderId($newOrder->getId());
    //     $payment->setMethod($paymentMethod);
    //     $payment->setAmount($newOrder->getTotalPrice());

    //     $this->paymentRepository->save($payment);
    //     $this->cartRepository->clearCart($userId);
    //     return $newOrder;
    // }

    public function createOrderFromBuyNow(
        int $userId,
        array $shippingData,
        array $courierData,
        string $paymentMethod,
        array $itemData
    ): Order {

        if (empty($itemData)) {
            throw new \Exception("Cart items are missing.", 400);
        }
        $item = $itemData[0];
        $subtotal = $item['price_at_purchase'] * $item['quantity'];
        $totalPriceFinal = $subtotal + $courierData['price'];

        $address = new Address();
        $address->setUserId($userId);
        $address->setLabel('Checkout Address');
        $address->setFullAddress($shippingData['fullAddress']);
        $this->AddressRepository->save($address);
        $newAddressid = $address->getId();
        // var_dump($newAddressid);
        $orderDetail = new OrderDetail([
            'variant_id' => $item['variant_id'],
            'quantity' => $item['quantity'],
            'price_at_purchase' => $item['price_at_purchase']
        ]);

        $order = new Order();
        $order->setUserId($userId);
        $order->setAddressId($newAddressid);
        $order->setTotalPrice($totalPriceFinal);
        $order->setStatus('Success');

        $order->setItems([$orderDetail]);

        $newOrder = $this->orderRepository->saveOrder($order);

        $payment = new Payment();
        $payment->setOrderId($newOrder->getId());
        $payment->setMethod($paymentMethod);
        $payment->setAmount($totalPriceFinal);
        $this->paymentRepository->save($payment);

        return $newOrder;
    }
    public function getOrderDetail(int $orderId, int $userId): Order
    {
        $order = $this->orderRepository->findById($orderId);

        if ($order == null || $order->getUserId() != $userId) {
            throw new \Exception("Order Not Found", 404);
        }
        return $order;
    }

    public function listUserOrders(int $userId): array
    {
        return $this->orderRepository->findAllByUser($userId);
    }
}
