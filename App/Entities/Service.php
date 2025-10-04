<?php
namespace App\Entities;

class Service {
    

    public function __construct(
        private ?int $id, 
        private string $name,
        private string $description,
        private float $price
    ){}

    public function getId(): ?int { return $this->id; }
    public function getName(): string { return $this->name; }
    public function getDescription(): string { return $this->description; }
    public function getPrice(): float { return $this->price; }

    public function toArray(): array {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'price' => $this->price
        ];
    }
}
