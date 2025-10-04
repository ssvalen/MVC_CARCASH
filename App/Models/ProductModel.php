<?php
namespace App\Models;

use Core\Model;
use App\Entities\Product;

class ProductModel extends Model
{
    protected string $table = 'products';

    private function mapRowToProduct(array $row): Product
    {
        return new Product($row['id'], $row['name'], $row['description'], $row['price']);
    }

    /** Agregar un nuevo producto */
    public function addProduct(Product $product): bool
    {
        $this->query = "INSERT INTO {$this->table} (name, description, price) 
                        VALUES (:name, :description, :price)";
        $this->params = [
            'name' => $product->getName(),
            'description' => $product->getDescription(),
            'price' => $product->getPrice()
        ];
        return $this->executeNonQuery();
    }

    /** Actualizar producto existente */
    public function updateProduct(Product $product): bool
    {
        $this->query = "UPDATE {$this->table} 
                        SET name = :name, description = :description, price = :price
                        WHERE id = :id";
        $this->params = [
            'id' => $product->getId(),
            'name' => $product->getName(),
            'description' => $product->getDescription(),
            'price' => $product->getPrice()
        ];
        return $this->executeNonQuery();
    }

    /** Obtener producto por ID */
    public function getProductById(int $id): ?Product
    {
        $this->query = "SELECT * FROM {$this->table} WHERE id = :id";
        $this->params = ['id' => $id];
        $row = $this->fetchSingleRow();
        return $row ? $this->mapRowToProduct($row) : null;
    }
    /** Obtener todos los productos */
    public function getAllProducts(): array
    {
        $this->query = "SELECT * FROM {$this->table} ORDER BY name";
        $this->params = [];
        $rows = $this->fetchAllRows();
        return array_map(fn($row) => $this->mapRowToProduct($row), $rows);
    }

    /** Eliminar producto por ID */
    public function removeProduct(int $id): bool
    {
        $this->query = "DELETE FROM {$this->table} WHERE id = :id";
        $this->params = ['id' => $id];
        return $this->executeNonQuery();
    }
}
