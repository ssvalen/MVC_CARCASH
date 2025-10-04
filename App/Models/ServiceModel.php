<?php
namespace App\Models;

use Core\Model;
use App\Entities\Service;

class ServiceModel extends Model {

    protected string $table = 'services';

    public function addService(Service $service): bool {
        $this->query = "INSERT INTO {$this->table} (name, description, price) 
                        VALUES (:name, :description, :price)";
        $this->params = [
            'name' => $service->getName(),
            'description' => $service->getDescription(),
            'price' => $service->getPrice()
        ];
        return $this->executeNonQuery();
    }

    public function updateService(Service $service): bool {
        $this->query = "UPDATE {$this->table} 
                        SET name = :name, description = :description, price = :price
                        WHERE id = :id";
        $this->params = [
            'id' => $service->getId(),
            'name' => $service->getName(),
            'description' => $service->getDescription(),
            'price' => $service->getPrice()
        ];
        return $this->executeNonQuery();
    }

    public function getServiceById(int $id): ?Service {
        $this->query = "SELECT * FROM {$this->table} WHERE id = :id";
        $this->params = ['id' => $id];
        $row = $this->fetchSingleRow();
        return $row ? $this->mapRowToService($row) : null;
    }

    public function getAllServices(): array {
        $this->query = "SELECT * FROM {$this->table} ORDER BY name";
        $this->params = [];
        $rows = $this->fetchAllRows();
        return array_map(fn($row) => $this->mapRowToService($row), $rows);
    }

    public function removeService(int $id): bool {
        $this->query = "DELETE FROM {$this->table} WHERE id = :id";
        $this->params = ['id' => $id];
        return $this->executeNonQuery();
    }

    private function mapRowToService(array $row): Service {
        return new Service(
            $row['id'],
            $row['name'],
            $row['description'],
            $row['price']
        );
    }
}
