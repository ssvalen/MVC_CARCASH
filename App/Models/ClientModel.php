<?php
namespace App\Models;

use Core\Model;
use App\Entities\Client;

class ClientModel extends Model {

    protected string $table = 'clients';

    /**
     * Agregar un nuevo cliente
     */
    public function addClient(Client $client): bool {
        $this->query = "INSERT INTO {$this->table} (name, email, address) 
                        VALUES (:name, :email, :address)";
        $this->params = [
            'name' => $client->getName(),
            'email' => $client->getEmail(),
            'address' => $client->getAddress()
        ];
        return $this->executeNonQuery();
    }

    /**
     * Actualizar cliente
     */
    public function updateClient(Client $client): bool {
        $this->query = "UPDATE {$this->table} 
                        SET name=:name, email=:email, address=:address
                        WHERE id=:id";
        $this->params = [
            'id' => $client->getId(),
            'name' => $client->getName(),
            'email' => $client->getEmail(),
            'address' => $client->getAddress()
        ];
        return $this->executeNonQuery();
    }

    /**
     * Obtener cliente por ID
     */
    public function getClientById(int $id): ?Client {
        $this->query = "SELECT * FROM {$this->table} WHERE id=:id";
        $this->params = ['id' => $id];
        $row = $this->fetchSingleRow();
        return $row ? new Client($row['id'], $row['name'], $row['email'], $row['address']) : null;
    }

    /**
     * Obtener todos los clientes
     */
    public function getAllClients(): array {
        $this->query = "SELECT * FROM {$this->table} ORDER BY id ASC";
        $this->params = [];
        $rows = $this->fetchAllRows();
        $clients = [];
        foreach ($rows as $row) {
            $clients[] = new Client($row['id'], $row['name'], $row['email'], $row['address']);
        }
        return $clients;
    }

    /**
     * Eliminar cliente
     */
    public function removeClient(int $id): bool {
        $this->query = "DELETE FROM {$this->table} WHERE id=:id";
        $this->params = ['id' => $id];
        return $this->executeNonQuery();
    }
}
