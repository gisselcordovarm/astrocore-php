<?php
declare(strict_types=1);

namespace AstroCore\Core;

use AstroCore\Controllers\AuthController;

// Enrutador del sistema 

class Router
{
    // Despacha la petición entrante al controlador y acción correspondientes.
     
    public function dispatch(): void
    {
        $route = $_GET['route'] ?? '';
        $controller = new AuthController();

        match ($route) {
            // Vistas (GET)
            '', 'login'          => $controller->mostrarLogin(),
            'registro'           => $controller->mostrarRegistro(),
            'recuperar'          => $controller->mostrarRecuperacion(),
            'dashboard'          => $controller->mostrarDashboard(),

            // Procesamiento de formularios (POST)
            'procesar-login'     => $controller->procesarLogin(),
            'procesar-registro'  => $controller->procesarRegistro(),
            'procesar-recuperar' => $controller->procesarRecuperacion(),

            // Acciones
            'logout'             => $controller->logout(),

            // Ruta no reconocida → volver al login
            default              => $controller->mostrarLogin()
        };
    }
}
