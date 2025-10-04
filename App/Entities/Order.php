<?php
namespace App\Entities;

class Order {
    private array $items = [];

    public function __construct(
        private int $id,
        private int $clientId,
        private string $date,
        private string $deliveryType 
    ) {}

    public function getId(): int { return $this->id; }
    public function getClientId(): int { return $this->clientId; }
    public function getDate(): string { return $this->date; }
    public function getDeliveryType(): string { return $this->deliveryType; } 

    /** @return OrderItem[] */
    public function getItems(): array { return $this->items; }

    public function addItem(OrderItem $item): void {
        $this->items[] = $item;
    }


    public function getTotal(): float {
        $sum = 0;
        foreach ($this->items as $item) {
            $sum += $item->getPrice() * $item->getQuantity();
        }
        return $sum;
    }

    public function toArray(): array {
        return [
            'id' => $this->id,
            'client_id' => $this->clientId,
            'date' => $this->date,
            'delivery_type' => $this->deliveryType,
            'total' => $this->getTotal(),
            'items' => array_map(fn($item) => $item->toArray(), $this->items)
        ];
    }
}
