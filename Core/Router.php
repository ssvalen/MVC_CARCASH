<?php
namespace Core;

use Core\ViewController;

class Router {

    private ViewController $view;
    private string $controllersNamespace = '\App\Controllers\\';
    private string $controllersPath;
    private string $viewsPath;

    public function __construct() {
        $this->view = new ViewController();
        // Normaliza rutas
        $this->controllersPath = realpath(__DIR__ . '/../App/Controllers') . DIRECTORY_SEPARATOR;
        $this->viewsPath = realpath(__DIR__ . '/../App/Views') . DIRECTORY_SEPARATOR;
    }

    public function handleRoute(string $route, array $data = []): void {

        // Normaliza la ruta 
        $route = trim($route, '/');

        // Separar partes de la ruta
        $parts = explode('/', $route);
        $controllerName = ucfirst($parts[0] ?: 'Home') . 'Controller';
        $method = $parts[1] ?? 'index';
        $id = $parts[2] ?? null;

        $controllerFile = $this->controllersPath . $controllerName . '.php';
        $controllerFile = str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $controllerFile);
        $controllerClass = $this->controllersNamespace . $controllerName;

        if(file_exists($controllerFile)) {
            require_once $controllerFile;

            if(class_exists($controllerClass)) {
                $controller = new $controllerClass();

                if(method_exists($controller, $method)) {
                    if($_SERVER['REQUEST_METHOD'] === 'POST') {
                        $id !== null ? $controller->$method((int)$id, $_POST) : $controller->$method($_POST);
                    } else {
                        $id !== null ? $controller->$method((int)$id) : $controller->$method();
                    }
                    return;
                }
            }
        }

        // buscar vista estática
        $viewFile = $this->viewsPath . $route . '.php';
        if(file_exists($viewFile)) {
            $this->view->render($route, $data);
            return;
        }

        // Si no existe vista
        $this->view->render('404');
    }
}
