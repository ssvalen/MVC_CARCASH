<?php
namespace App\Controllers;

use App\Models\ClientModel;
use App\Models\ProductModel;
use App\Models\ServiceModel;
use App\Models\OrderModel;

class DashboardController
{
    private ClientModel $clientModel;
    private ProductModel $productModel;
    private ServiceModel $serviceModel;
    private OrderModel $orderModel;

    public function __construct()
    {
        $this->clientModel = new ClientModel();
        $this->productModel = new ProductModel();
        $this->serviceModel = new ServiceModel();
        $this->orderModel = new OrderModel();
    }

    /**
     * Devuelve todos los datos necesarios para el dashboard en JSON
     */
    public function getData(): void
    {
        $clients = $this->clientModel->getAllClients();
        $products = $this->productModel->getAllProducts();
        $services = $this->serviceModel->getAllServices();
        $orders = $this->orderModel->getAllOrders();

        // Mapear clientes
        $clientsData = array_map(fn($c) => $c->toArray(), $clients);

        // Mapear productos
        $productsData = array_map(fn($p) => $p->toArray(), $products);

        // Mapear servicios
        $servicesData = array_map(fn($s) => $s->toArray(), $services);

        // Mapear órdenes
        $ordersData = array_map(function($o) use ($clients) {
            $client = null;
            foreach ($clients as $c) {
                if ($c->getId() === $o->getClientId()) {
                    $client = $c;
                    break;
                }
            }

            return [
                'id' => $o->getId(),
                'client_name' => $client ? $client->getName() : 'N/A',
                'date' => $o->getDate(),
                'delivery_type' => $o->getDeliveryType(),
                'total_items' => count($o->getItems()),
                'total_amount' => $o->getTotal()
            ];
        }, $orders);

        header('Content-Type: application/json');
        echo json_encode([
            'clients' => $clientsData,
            'products' => $productsData,
            'services' => $servicesData,
            'orders' => $ordersData
        ]);
    }
}
