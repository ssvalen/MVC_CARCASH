<?php

namespace Core;

class ViewController
{

    private string $basePath;

    public function __construct()
    {
        // Carpeta correcta de vistas
        $this->basePath = __DIR__ . '/../App/Views/';
    }

    public function render(string $view, array $data = [], bool $includeHeader = true, bool $includeFooter = true): void
    {
        extract($data);



        // Header
        if ($includeHeader) {
            $headerFile = $this->basePath . 'header.php';
            if (file_exists($headerFile)) require_once $headerFile;
        }

        //Importar configuración de rutas y elementos DOM

        $routesConfig = json_decode(
            file_get_contents(__DIR__ . '/../public/js/conf/routesConf.json'),
            true
        );
        echo "<script>const routesConfig = " . json_encode($routesConfig) . ";</script>";

        // Vista principal
        $viewFile = $this->basePath . $view . '.php';
        if (file_exists($viewFile)) {
            require_once $viewFile;
        } else {
            throw new \Exception("Vista no encontrada: {$viewFile}");
        }

        // Footer
        if ($includeFooter) {
            $footerFile = $this->basePath . 'footer.php';
            if (file_exists($footerFile)) require_once $footerFile;
        }
    }
}
