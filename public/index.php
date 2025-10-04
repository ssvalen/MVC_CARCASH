<?php
require_once __DIR__ . '/../Core/Autoload.php';

use Core\Autoload;
use Core\Router;

// Inicializar autoload
new Autoload();

// Definir la ruta
$route = $_GET['route'] ?? 'home';

// Usar el Router
$router = new Router();
$router->handleRoute($route);
