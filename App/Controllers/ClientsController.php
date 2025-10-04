<?php
namespace App\Controllers;

use App\Models\ClientModel;
use App\Entities\Client;
use Core\ViewController;

class ClientsController {

    private ClientModel $model;
    private ViewController $view;

    public function __construct() {
        $this->model = new ClientModel();
        $this->view = new ViewController();
    }

    public function index(): void {
        $clients = $this->model->getAllClients();
        $this->view->render('clients/listClients', ['clients' => $clients]);
    }

    public function get(int $id): void {
        $client = $this->model->getClientById($id);
        header('Content-Type: application/json');
        echo json_encode($client ? $client->toArray() : null);
    }

    public function create(array $data): void {
        $client = new Client(0, $data['name'], $data['email'], $data['address']);
        $success = $this->model->addClient($client);

        header('Content-Type: application/json');
        echo json_encode([
            'success' => $success,
            'message' => $success ? 'Cliente agregado con éxito' : 'Error al agregar el cliente'
        ]);
    }

    public function update(int $id, array $data): void {
        $client = new Client($id, $data['name'], $data['email'], $data['address']);
        $success = $this->model->updateClient($client);

        header('Content-Type: application/json');
        echo json_encode([
            'success' => $success,
            'message' => $success ? 'Cliente actualizado' : 'Error al actualizar'
        ]);
    }

    public function delete(int $id): void {
        $success = $this->model->removeClient($id);

        header('Content-Type: application/json');
        echo json_encode([
            'success' => $success,
            'message' => $success ? 'Cliente eliminado' : 'Error al eliminar'
        ]);
    }
}
