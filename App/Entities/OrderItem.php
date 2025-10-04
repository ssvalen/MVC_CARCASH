<?php
namespace App\Entities;

abstract class OrderItem {
    public function __construct(
        protected int $id,
        protected int $orderId,
        protected int $quantity,
        protected float $price
    ) {}

    public function getId(): int { return $this->id; }
    public function getOrderId(): int { return $this->orderId; }
    public function getQuantity(): int { return $this->quantity; }
    public function getPrice(): float { return $this->price; }

    abstract public function getDescription(): string;
    abstract public function getType(): string;
    abstract public function getRelatedId(): int;

    public function toArray(): array {
        return [
            'id' => $this->id,
            'order_id' => $this->orderId,
            'quantity' => $this->quantity,
            'price' => $this->price,
            'type' => $this->getType(),
            'related_id' => $this->getRelatedId()
        ];
    }
}
