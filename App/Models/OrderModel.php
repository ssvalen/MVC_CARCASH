<?php
namespace App\Models;

use Core\Model;
use App\Entities\Order;
use App\Entities\ProductOrderItem;
use App\Entities\ServiceOrderItem;

class OrderModel extends Model
{
    protected string $table = 'orders';

    public function getAllOrders(): array
    {
        $this->query = "SELECT * FROM {$this->table} ORDER BY date DESC";
        $rows = $this->fetchAllRows();

        $orders = [];
        foreach ($rows as $row) {
            $orders[] = $this->getOrderById($row['id']);
        }
        return $orders;
    }

    public function getOrderById(int $id): ?Order
    {
        $this->query = "SELECT * FROM {$this->table} WHERE id = :id";
        $this->params = ['id' => $id];
        $row = $this->fetchSingleRow();
        if (!$row) return null;


        $order = new Order($row['id'], $row['client_id'], $row['date'], $row['delivery_type'] ?? 'Local');

        $this->query = "SELECT 'product' AS type, op.id AS item_id, op.product_id AS related_id, p.name AS description, op.quantity, op.price
            FROM order_products op
            JOIN products p ON op.product_id = p.id
            WHERE op.order_id = :order_id
            UNION ALL
            SELECT 'service' AS type, os.id AS item_id, os.service_id AS related_id, s.name AS description, os.quantity, os.price
            FROM order_services os
            JOIN services s ON os.service_id = s.id
            WHERE os.order_id = :order_id";
        $this->params = ['order_id' => $id];
        $rows = $this->fetchAllRows();

        foreach ($rows as $r) {
            $class = $r['type'] === 'product' ? ProductOrderItem::class : ServiceOrderItem::class;
            $order->addItem(new $class(
                $r['item_id'],
                $id,
                $r['related_id'],
                $r['description'],
                $r['quantity'],
                $r['price']
            ));
        }

        return $order;
    }

    public function createOrder(Order $order): int
    {
        $this->beginTransaction();
        try {
 
            $this->query = "INSERT INTO {$this->table} (client_id, date, delivery_type) VALUES (:client_id, :date, :delivery_type)";
            $this->params = [
                'client_id' => $order->getClientId(),
                'date' => $order->getDate(),
                'delivery_type' => $order->getDeliveryType()
            ];
            $orderId = $this->executeQueryRetrieveLastId();

            foreach ($order->getItems() as $item) {
                $table = $item->getType() === 'product' ? 'order_products' : 'order_services';
                $relatedField = $item->getType() === 'product' ? 'product_id' : 'service_id';
                $this->query = "INSERT INTO {$table} (order_id, {$relatedField}, quantity, price)
                                VALUES (:order_id, :related_id, :quantity, :price)";
                $this->params = [
                    'order_id' => $orderId,
                    'related_id' => $item->getRelatedId(),
                    'quantity' => $item->getQuantity(),
                    'price' => $item->getPrice()
                ];
                $this->executeNonQuery();
            }

            $this->commit();
            return $orderId;
        } catch (\Exception $e) {
            $this->rollBack();
            throw $e;
        }
    }

    public function updateOrder(Order $order): bool
    {
        $this->beginTransaction();
        try {

            $this->query = "UPDATE {$this->table} SET client_id = :client_id, date = :date, delivery_type = :delivery_type WHERE id = :id";
            $this->params = [
                'client_id' => $order->getClientId(),
                'date' => $order->getDate(),
                'delivery_type' => $order->getDeliveryType(),
                'id' => $order->getId()
            ];
            $this->executeNonQuery();

            $existingOrder = $this->getOrderById($order->getId());
            $existingItems = [];
            foreach ($existingOrder->getItems() as $item) {
                $existingItems[$item->getType()][$item->getRelatedId()] = $item;
            }

            foreach ($order->getItems() as $item) {
                $type = $item->getType();
                $relatedId = $item->getRelatedId();
                $table = $type === 'product' ? 'order_products' : 'order_services';

                if (isset($existingItems[$type][$relatedId])) {
                    $existingItem = $existingItems[$type][$relatedId];
                    if ($existingItem->getQuantity() != $item->getQuantity() || $existingItem->getPrice() != $item->getPrice()) {
                        $this->query = "UPDATE {$table} SET quantity = :quantity, price = :price WHERE id = :id";
                        $this->params = [
                            'quantity' => $item->getQuantity(),
                            'price' => $item->getPrice(),
                            'id' => $existingItem->getId()
                        ];
                        $this->executeNonQuery();
                    }
                    unset($existingItems[$type][$relatedId]);
                } else {
                    $relatedField = $type === 'product' ? 'product_id' : 'service_id';
                    $this->query = "INSERT INTO {$table} (order_id, {$relatedField}, quantity, price)
                                    VALUES (:order_id, :related_id, :quantity, :price)";
                    $this->params = [
                        'order_id' => $order->getId(),
                        'related_id' => $relatedId,
                        'quantity' => $item->getQuantity(),
                        'price' => $item->getPrice()
                    ];
                    $this->executeNonQuery();
                }
            }

            foreach ($existingItems as $typeItems) {
                foreach ($typeItems as $item) {
                    $table = $item->getType() === 'product' ? 'order_products' : 'order_services';
                    $this->query = "DELETE FROM {$table} WHERE id = :id";
                    $this->params = ['id' => $item->getId()];
                    $this->executeNonQuery();
                }
            }

            $this->commit();
            return true;
        } catch (\Exception $e) {
            $this->rollBack();
            throw $e;
        }
    }

    public function deleteOrder(int $id): bool
    {
        $this->beginTransaction();
        try {
            $this->query = "DELETE FROM order_products WHERE order_id = :order_id";
            $this->params = ['order_id' => $id];
            $this->executeNonQuery();

            $this->query = "DELETE FROM order_services WHERE order_id = :order_id";
            $this->params = ['order_id' => $id];
            $this->executeNonQuery();

            $this->query = "DELETE FROM {$this->table} WHERE id = :id";
            $this->params = ['id' => $id];
            $this->executeNonQuery();

            $this->commit();
            return true;
        } catch (\Exception $e) {
            $this->rollBack();
            throw $e;
        }
    }
}
