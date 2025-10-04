<?php

namespace App\Controllers;

use App\Models\OrderModel;
use App\Models\ClientModel;
use App\Models\ProductModel;
use App\Models\ServiceModel;

use App\Entities\Order;
use App\Entities\ProductOrderItem;
use App\Entities\ServiceOrderItem;

use Core\ViewController;

class OrdersController
{
    private OrderModel $orderModel;
    private ClientModel $clientModel;
    private ProductModel $productModel;
    private ServiceModel $serviceModel;
    private ViewController $view;

    public function __construct()
    {
        $this->orderModel = new OrderModel();
        $this->clientModel = new ClientModel();
        $this->productModel = new ProductModel();
        $this->serviceModel = new ServiceModel();
        $this->view = new ViewController();
    }

    /** Lista todas las órdenes */
    public function index(): void
    {
        $orders = $this->orderModel->getAllOrders();
        $clients = $this->clientModel->getAllClients();

        $clientsById = [];
        foreach ($clients as $client) {
            $clientsById[$client->getId()] = $client;
        }

        $this->view->render('orders/listOrders', [
            'orders' => $orders,
            'clientsById' => $clientsById
        ]);
    }

    /** Vista para crear orden  */
    public function create(): void
    {
        $clients = $this->clientModel->getAllClients();
        $products = $this->productModel->getAllProducts();
        $services = $this->serviceModel->getAllServices();

        $this->view->render('orders/createOrder', [
            'clients' => $clients,
            'products' => $products,
            'services' => $services
        ]);
    }

    /** Vista para editar orden paso a paso */
    public function edit(int $id): void
    {
        $order = $this->orderModel->getOrderById($id);
        if ($order) {
            $client = $this->clientModel->getClientById($order->getClientId());
            $products = $this->productModel->getAllProducts();
            $services = $this->serviceModel->getAllServices();
        }

        $this->view->render('orders/editOrder', [
            'order' => $order,
            'client' => $client ?? null,
            'products' => $products ?? null,
            'services' => $services ?? null
        ]);
    }

    /** Inserta la orden con productos y servicios */
    public function insertOrder(array $data): void
    {
        if (empty($data['products']) && empty($data['services'])) {
            echo json_encode([
                'success' => false,
                'message' => 'Debe agregar al menos un producto o servicio'
            ]);
            return;
        }

        // CORRECCIÓN: capturar delivery_type al crear la orden
        $deliveryType = $data['delivery_type'] ?? 'Local';
        $order = new Order(
            0,
            $data['client_id'],
            $data['date'],
            $deliveryType
        );

        if (!empty($data['products'])) {
            foreach ($data['products'] as $product) {
                $order->addItem(new ProductOrderItem(
                    0,
                    0,
                    $product['product_id'],
                    $product['product_name'] ?? '',
                    $product['quantity'],
                    $product['price']
                ));
            }
        }

        if (!empty($data['services'])) {
            foreach ($data['services'] as $service) {
                $order->addItem(new ServiceOrderItem(
                    0,
                    0,
                    $service['service_id'],
                    $service['service_name'] ?? '',
                    $service['quantity'],
                    $service['price']
                ));
            }
        }

        $orderId = $this->orderModel->createOrder($order);

        header('Content-Type: application/json');
        echo json_encode([
            'success' => $orderId > 0,
            'order_id' => $orderId,
            'total' => $order->getTotal(),
            'message' => $orderId > 0 ? 'Orden creada con éxito' : 'Error al crear la orden'
        ]);
    }

    /** Actualiza la orden */
    public function updateOrder(int $id, array $data): void
    {
        $existingOrder = $this->orderModel->getOrderById($id);
        if (!$existingOrder) {
            echo json_encode(['success' => false, 'message' => 'Orden no encontrada']);
            return;
        }

        if (empty($data['products']) && empty($data['services'])) {
            echo json_encode([
                'success' => false,
                'message' => 'Debe agregar al menos un producto o servicio'
            ]);
            return;
        }


        $deliveryType = $data['delivery_type'] ?? $existingOrder->getDeliveryType();
        $order = new Order(
            $id,
            $data['client_id'],
            $existingOrder->getDate(),
            $deliveryType
        );

        if (!empty($data['products'])) {
            foreach ($data['products'] as $product) {
                $order->addItem(new ProductOrderItem(
                    0,
                    $id,
                    $product['product_id'],
                    $product['product_name'] ?? '',
                    $product['quantity'],
                    $product['price']
                ));
            }
        }

        if (!empty($data['services'])) {
            foreach ($data['services'] as $service) {
                $order->addItem(new ServiceOrderItem(
                    0,
                    $id,
                    $service['service_id'],
                    $service['service_name'] ?? '',
                    $service['quantity'],
                    $service['price']
                ));
            }
        }

        $success = $this->orderModel->updateOrder($order);

        echo json_encode([
            'success' => $success,
            'total' => $order->getTotal(),
            'message' => $success ? 'Orden actualizada con éxito' : 'Error al actualizar la orden'
        ]);
    }

    /** Eliminar una orden */
    public function delete(int $id): void
    {
        $success = $this->orderModel->deleteOrder($id);
        echo json_encode([
            'success' => $success,
            'message' => $success ? 'Orden eliminada' : 'Error al eliminar la orden'
        ]);
    }
}
