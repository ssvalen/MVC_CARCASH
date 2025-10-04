<?php
namespace App\Entities;

class ProductOrderItem extends OrderItem {
    private int $productId;
    private string $description;

    public function __construct(
        int $id,
        int $orderId,
        int $productId,
        string $description,
        int $quantity,
        float $price
    ) {
        parent::__construct($id, $orderId, $quantity, $price);
        $this->productId = $productId;
        $this->description = $description;
    }

    public function getDescription(): string { return $this->description; }
    public function getProductId(): int { return $this->productId; }

    public function getType(): string { return 'product'; }
    public function getRelatedId(): int { return $this->productId; }

    public function toArray(): array {
        return array_merge(parent::toArray(), [
            'product_id' => $this->productId,
            'description' => $this->description
        ]);
    }
}
