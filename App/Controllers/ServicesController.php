<?php
namespace App\Controllers;

use App\Models\ServiceModel;
use App\Entities\Service;
use Core\ViewController;

class ServicesController {

    private ServiceModel $model;
    private ViewController $view;

    public function __construct() {
        $this->model = new ServiceModel();
        $this->view = new ViewController();
    }

    /**
     * Listar todos los servicios
     */
    public function index(): void {
        $services = $this->model->getAllServices();
        $this->view->render('services/listServices', ['services' => $services]);
    }

    /**
     * Obtener un servicio en formato JSON
     */
    public function get(int $id): void {
        $service = $this->model->getServiceById($id);
        header('Content-Type: application/json');
        echo json_encode($service ? $service->toArray() : null);
    }

    /**
     * Crear un nuevo servicio
     */
    public function create(array $data): void {
        $service = new Service(
            null, 
            $data['name'], 
            $data['description'], 
            (float)$data['price']
        );
        $success = $this->model->addService($service);

        header('Content-Type: application/json');
        echo json_encode([
            'success' => $success,
            'message' => $success ? 'Servicio agregado con éxito' : 'Error al agregar el servicio'
        ]);
    }

    /**
     * Actualizar un servicio existente
     */
    public function update(int $id, array $data): void {
        $service = new Service(
            $id, 
            $data['name'], 
            $data['description'], 
            (float)$data['price']
        );
        $success = $this->model->updateService($service);

        header('Content-Type: application/json');
        echo json_encode([
            'success' => $success,
            'message' => $success ? 'Servicio actualizado' : 'Error al actualizar'
        ]);
    }

    /**
     * Eliminar un servicio
     */
    public function delete(int $id): void {
        $success = $this->model->removeService($id);

        header('Content-Type: application/json');
        echo json_encode([
            'success' => $success,
            'message' => $success ? 'Servicio eliminado' : 'Error al eliminar'
        ]);
    }
}
