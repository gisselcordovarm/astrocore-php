<?php
declare(strict_types=1);

namespace AstroCore\Models;

//Clase encargada de la seguridad de acceso y criptografía 
 
class Autenticador
{
    
     //Inicializa la base de datos simulada en sesión de manera segura.
     
    public function __construct()
    {
        if (!isset($_SESSION['mock_db'])) {
            // Sembramos el usuario administrador por defecto con su hash seguro correspondiente
            $_SESSION['mock_db'] = [
                'admin@astrocore.io' => password_hash('Astro123*', PASSWORD_BCRYPT)
            ];
        }
    }

    // Valida la estructura sintáctica de un correo electrónico.
    public function validarEmail(string $email): bool
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    // Comprueba que la contraseña cumpla con los requisitos de complejidad.
    // Mínimo 8 caracteres, 1 Mayúscula, 1 Minúscula, 1 Número, 1 Carácter Especial.
    
    public function comprobarComplejidadPassword(string $password): bool
    {
        $patron = '/^(?=.*[-az])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&#])[A-Za-z\d@$!%*?&#]{8,}$/';
        return preg_match($patron, $password) === 1;
    }

    // Intenta autenticar al usuario con las credenciales proporcionadas.
    // Retorna un código de estado que el Controlador interpretará.
    
    public function login(string $email, string $password): string
    {
        if (!$this->validarEmail($email)) {
            return "SINTAXIS_INVALIDA";
        }

        // Verificar existencia en nuestra base de datos simulada
        if (!isset($_SESSION['mock_db'][$email])) {
            return "CREDENCIALES_ERRONEAS";
        }

        // Verificación criptográfica segura
        if (password_verify($password, $_SESSION['mock_db'][$email])) {
            // Buenas prácticas críticas: Regenerar el ID para evitar Session Fixation
            session_regenerate_id(true);
            $_SESSION['sesion_activa'] = true;
            $_SESSION['usuario'] = $email;
            return "SUCCESS";
        }

        return "CREDENCIALES_ERRONEAS";
    }

    /**
     * Registra un nuevo usuario en la base de datos simulada.
     * Aplica validaciones de formato y complejidad antes de almacenar.
     */
    public function registrarUsuario(string $email, string $password): string
    {
        if (!$this->validarEmail($email)) {
            return "SINTAXIS_INVALIDA";
        }
        if (!$this->comprobarComplejidadPassword($password)) {
            return "PASSWORD_DEBIL";
        }
        if (isset($_SESSION['mock_db'][$email])) {
            return "USUARIO_EXISTENTE";
        }

        // Almacenamos la contraseña aplicando Hashing con sal automatizada
        $_SESSION['mock_db'][$email] = password_hash($password, PASSWORD_BCRYPT);
        return "REGISTRO_OK";
    }
}
