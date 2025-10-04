<?php
namespace App\Controllers;

use App\Models\ProductModel;
use App\Entities\Product;
use Core\ViewController;

class ProductsController {

    private ProductModel $model;
    private ViewController $view;

    public function __construct() {
        $this->model = new ProductModel();
        $this->view = new ViewController();
    }

    public function index(): void {
        $products = $this->model->getAllProducts();
        $this->view->render('products/listProducts', ['products' => $products]);
    }

    public function get(int $id): void {
        $product = $this->model->getProductById($id);
        header('Content-Type: application/json');
        echo json_encode($product ? $product->toArray() : null);
    }

    public function create(array $data): void {
        $product = new Product(0, $data['name'], $data['description'], (float)$data['price']);
        $success = $this->model->addProduct($product);

        header('Content-Type: application/json');
        echo json_encode([
            'success' => $success,
            'message' => $success ? 'Producto agregado con éxito' : 'Error al agregar el producto'
        ]);
    }

    public function update(int $id, array $data): void {
        $product = new Product($id, $data['name'], $data['description'], (float)$data['price']);
        $success = $this->model->updateProduct($product);

        header('Content-Type: application/json');
        echo json_encode([
            'success' => $success,
            'message' => $success ? 'Producto actualizado' : 'Error al actualizar'
        ]);
    }

    public function delete(int $id): void {
        $success = $this->model->removeProduct($id);

        header('Content-Type: application/json');
        echo json_encode([
            'success' => $success,
            'message' => $success ? 'Producto eliminado' : 'Error al eliminar'
        ]);
    }
}
