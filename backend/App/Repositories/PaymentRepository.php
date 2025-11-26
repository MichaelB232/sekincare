<?php

namespace App\Repositories;

use App\Models\Payment;
use App\Config\Database;
use \PDO;

class PaymentRepository
{
    private \PDO $pdo;
    public function __construct()
    {
        $this->pdo = Database::connect();
    }

    public function save(Payment $payment): bool
    {
        $stmt = $this->pdo->prepare("INSERT INTO payments(order_id,method,amount,paid_at) VALUES(:oid,:m,:a,NOW())");
        return $stmt->execute([
            ':oid' => $payment->getOrderId(),
            ':m' => $payment->getMethod(),
            ':a' => $payment->getAmount()
        ]);
    }
    public function findByOrderId(int $orderId): ?Payment
    {
        // Untuk melihat detail pembayaran
        $stmt = $this->pdo->prepare("SELECT * FROM payments WHERE order_id = :oid");
        $stmt->execute([':oid' => $orderId]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($data) {
            return new Payment($data);
        }
        return null;
    }
}
