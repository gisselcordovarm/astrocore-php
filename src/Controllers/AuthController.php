<?php
declare(strict_types=1);

namespace AstroCore\Controllers;

use AstroCore\Models\Autenticador;

// Controlador de Autenticación del sistema 
class AuthController
{
    private Autenticador $auth;

    public function __construct()
    {
        $this->auth = new Autenticador();
    }

    //  HELPERS PRIVADOS

    private function render(string $template, array $data = []): void
    {
        // Extraer datos como variables locales para la vista
        extract($data);

        require TEMPLATES_PATH . '/layouts/header.php';
        require TEMPLATES_PATH . '/' . $template;
        require TEMPLATES_PATH . '/layouts/footer.php';
    }

    // Redirige al usuario a una ruta del sistema.
    private function redirect(string $route): void
    {
        header("Location: index.php?route={$route}");
        exit();
    }

    /**
     *Almacena un mensaje flash en sesión para mostrarlo en la próxima vista.
     * Los mensajes flash se consumen una sola vez (se eliminan al leerlos).
     * 
     * @param string $type 'error' | 'success'
     * @param string $message El texto del mensaje
     */

    private function setFlash(string $type, string $message): void
    {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }

    //Recupera y elimina el mensaje flash almacenado en sesión.
     
    private function getFlash(): ?array
    {
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        return $flash;
    }

   
    // VISTAS (GET) — Renderizan las páginas
    // Muestra el formulario de inicio de sesión.
     
    public function mostrarLogin(): void
    {
        $flash = $this->getFlash();
        $this->render('auth/login.php', [
            'pageTitle' => 'AstroCore - Login',
            'flash'     => $flash,
        ]);
    }

    // Muestra el formulario de registro de nueva identidad.
    public function mostrarRegistro(): void
    {
        $flash = $this->getFlash();
        $this->render('auth/registro.php', [
            'pageTitle' => 'AstroCore - Registro',
            'flash'     => $flash,
        ]);
    }

    // Muestra el formulario de recuperación de contraseña.
    public function mostrarRecuperacion(): void
    {
        $flash = $this->getFlash();
        $this->render('auth/recuperar.php', [
            'pageTitle' => 'AstroCore - Recuperación',
            'flash'     => $flash,
        ]);
    }

    /* Muestra el panel de control privado del operador.
     * Protegido: redirige al login si no hay sesión activa. */

    public function mostrarDashboard(): void
    {
        // Control de acceso defensivo
        if (!isset($_SESSION['sesion_activa']) || $_SESSION['sesion_activa'] !== true) {
            $this->redirect('login');
        }

        // Sanitización de salidas de datos
        $nombre_usuario = htmlspecialchars($_SESSION['usuario'], ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $hash_sesion = bin2hex(random_bytes(8)); // Token ficticio de alta seguridad para la interfaz

        $this->render('dashboard/index.php', [
            'pageTitle'       => 'AstroCore - Nube Neuronal',
            'nombre_usuario'  => $nombre_usuario,
            'hash_sesion'     => $hash_sesion,
        ]);
    }

    //  PROCESAMIENTO (POST) — Manejan los formularios
    
    //Procesa el formulario de inicio de sesión.

    public function procesarLogin(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('login');
        }

        $email    = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');

        $status = $this->auth->login($email, $password);

        if ($status === "SUCCESS") {
            $this->redirect('dashboard');
        }

        // Determinar mensaje de error según el código de estado del Modelo
        $msg = ($status === "SINTAXIS_INVALIDA")
            ? "Formato de Identity Link erróneo."
            : "Llave de acceso o usuario incorrectos.";

        $this->setFlash('error', $msg);
        $this->redirect('login');
    }

    // Procesa el formulario de registro de nuevo operador.
     
    public function procesarRegistro(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('registro');
        }

        $email    = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');

        $status = $this->auth->registrarUsuario($email, $password);

        if ($status === "REGISTRO_OK") {
            $this->setFlash('success', 'Identidad creada exitosamente. Ya puedes inicializar el enlace.');
            $this->redirect('login');
        }

        // Mapear código de error del Modelo a mensaje legible
        $msg = match ($status) {
            "SINTAXIS_INVALIDA" => "Estructura de correo no permitida.",
            "PASSWORD_DEBIL"    => "Cifrado débil. Use mayúsculas, minúsculas, números y símbolos.",
            "USUARIO_EXISTENTE" => "Este nodo ya se encuentra registrado en la red.",
            default             => "Falla desconocida.",
        };

        $this->setFlash('error', $msg);
        $this->redirect('registro');
    }

    // Procesa el formulario de recuperación de contraseña.
    public function procesarRecuperacion(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('recuperar');
        }

        $email = trim($_POST['email'] ?? '');

        if ($this->auth->validarEmail($email)) {
            $this->setFlash('success', 'Pulso emitido. Si el nodo existe, recibirá una señal de restauración.');
            $this->redirect('login');
        }

        $this->setFlash('error', 'Destino inalcanzable. Formato de correo inválido.');
        $this->redirect('recuperar');
    }

    // Cierra la sesión del operador de forma segura.

    public function logout(): void
    {
        //  Asegurar que la sesión está activa para poder modificarla
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Limpieza selectiva: Destruir Solo los datos de identidad
     
        unset($_SESSION['usuario_id']);
        unset($_SESSION['nombre_usuario']);
        unset($_SESSION['hash_sesion']);

        // Preparar el mensaje flash de despedida en la sesión que sigue viva
        $this->setFlash('success', 'Enlace terminado de forma segura. Hasta la próxima, Operador.');

        // Cortar la ejecución y redirigir al panel de autenticación
        $this->redirect('login');
        exit; 
    }
}
