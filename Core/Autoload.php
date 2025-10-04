<?php
namespace Core;

class Autoload
{
    public function __construct()
    {
        spl_autoload_register(function ($className) {
            // Convertir namespace en ruta
            $classPath = str_replace('\\', DIRECTORY_SEPARATOR, $className) . '.php';

            // Directorio raíz del proyecto
            $baseDir = dirname(__DIR__); // "project/"

            // Ruta completa al archivo
            $file = $baseDir . DIRECTORY_SEPARATOR . $classPath;

            if (file_exists($file)) {
                require_once $file;
                return true;
            }

            throw new \Exception("No se pudo cargar la clase: $className ($file)");
        });
    }
}
