<?php
declare(strict_types=1);
session_start();

// FRONT CONTROLLER 

// Definir rutas base del proyecto
define('BASE_PATH', dirname(__DIR__));
define('TEMPLATES_PATH', BASE_PATH . '/templates');

// Autoloader PSR-4 para el namespace AstroCore\
spl_autoload_register(function (string $class): void {
    $prefix = 'AstroCore\\';
    $baseDir = BASE_PATH . '/src/';

    // Verificar si la clase pertenece a nuestro namespace
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    // Convertir namespace a ruta de archivo
    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

// Instanciar el Router y despachar la petición entrante
$router = new AstroCore\Core\Router();
$router->dispatch();
