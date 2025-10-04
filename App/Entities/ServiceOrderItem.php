<?php
namespace App\Entities;

class ServiceOrderItem extends OrderItem {
    private int $serviceId;
    private string $description;

    public function __construct(
        int $id,
        int $orderId,
        int $serviceId,
        string $description,
        int $quantity,
        float $price
    ) {
        parent::__construct($id, $orderId, $quantity, $price);
        $this->serviceId = $serviceId;
        $this->description = $description;
    }

    public function getDescription(): string { return $this->description; }
    public function getServiceId(): int { return $this->serviceId; }

    public function getType(): string { return 'service'; }
    public function getRelatedId(): int { return $this->serviceId; }

    public function toArray(): array {
        return array_merge(parent::toArray(), [
            'service_id' => $this->serviceId,
            'description' => $this->description
        ]);
    }
}
