<?php

namespace App\Repositories;

use App\Models\Order;
use App\Models\OrderDetail;
use App\Config\Database;
use \PDO;

use function PHPSTORM_META\map;

class OrderRepository
{
    private \PDO $pdo;
    public function  __construct()
    {
        $this->pdo = Database::connect();
    }

    public function saveOrder(Order $order)
    {
        $this->pdo->beginTransaction();
        try {
            $sqlOrder = "INSERT INTO orders (user_id, address_id, total_price, status, created_at) 
                         VALUES (:uid, :aid, :total, :status, NOW())";
            $stmt = $this->pdo->prepare($sqlOrder);
            $stmt->execute([
                ':uid' => $order->getUserId(),
                ':aid' => $order->getAddressId(),
                ':total' => $order->getTotalPrice(),
                ':status' => $order->getStatus()
            ]);
            $orderId = (int)$this->pdo->lastInsertId();
            $order->setId($orderId);

            $sqlDetail = "INSERT INTO order_details (order_id, variant_id, quantity, price_at_purchase) 
                          VALUES (:oid, :vid, :qty, :price)";

            $stmtDetail = $this->pdo->prepare($sqlDetail);
            foreach ($order->getItems() as $item) {
                $stmtDetail->execute([
                    ':oid' => $orderId,
                    ':vid' => $item->getVariantId(),
                    ':qty' => $item->getQuantity(),
                    ':price' => $item->getPriceAtPurchase()
                ]);
            }
            $this->pdo->commit();
            return $order;
        } catch (\Exception $e) {
            $this->pdo->rollBack();
            throw new \Exception("Gagal menyimpan pesanan: " . $e->getMessage());
        }
    }
    public function findById(int $orderId): ?Order
    { //Detail Riwayat pesanan
        $stmt = $this->pdo->prepare("SELECT * FROM orders WHERE id = :oid");
        $stmt->execute([':oid' => $orderId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($result) {
            $order = new Order($result);

            $stmt_detail = $this->pdo->prepare("SELECT * FROM order_details WHERE order_id = :oid");
            $stmt_detail->execute([':oid' => $orderId]);

            $items = [];
            while ($result_details = $stmt_detail->fetch(PDO::FETCH_ASSOC)) {
                $items[] = new OrderDetail($result_details);
            }

            $order->setItems($items);
            return $order;
        }
        return null;
    }
    public function findAllByUser(int $userId): array
    {
        //Mengambil semua riwayat pesanan milik user
        $orders = [];
        $stmt = $this->pdo->prepare("SELECT * FROM orders WHERE user_id = :uid");
        $stmt->execute([':uid' => $userId]);
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $orders[] = new Order($row);
        }
        return $orders;
    }
    public function updateStatus(int $orderId, string $newStatus): bool
    {
        $stmt = $this->pdo->prepare("UPDATE orders SET order_status = :new_status WHERE id = :oid");
        $stmt->execute([
            ':new_status' => $newStatus,
            ':oid' => $orderId
        ]);
        return $stmt->rowCount() > 0;
    }
}
