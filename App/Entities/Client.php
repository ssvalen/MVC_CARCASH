<?php
namespace App\Entities;

class Client {

    public function __construct(
        private int $id,
        private string $name,
        private string $email,
        private string $address
    ) {}

    public function getId(): int { return $this->id; }
    public function getName(): string { return $this->name; }
    public function getEmail(): string { return $this->email; }
    public function getAddress(): string { return $this->address; }

    public function setName(string $name): void { $this->name = $name; }
    public function setEmail(string $email): void { $this->email = $email; }
    public function setAddress(string $address): void { $this->address = $address; }

    public function toArray(): array {
        return ['id'=>$this->id,'name'=>$this->name,'email'=>$this->email,'address'=>$this->address];
    }
}
