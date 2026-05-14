<?php
// Reporte de errores para desarrollo
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Verificamos si la sesión ya existe antes de iniciarla
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../modelo/Usuarios.php';

class AuthController {
    private $userModel;

    public function __construct(PDO $pdo) {
        $this->userModel = new Usuario($pdo);
    }

    public function login(string $correo, string $password): bool {
        try {
            $usuario = $this->userModel->getByEmail($correo);
            if ($usuario) {
                $storedPassword = $usuario['password'];
                $passwordVerified = password_verify($password, $storedPassword) || hash_equals($password, $storedPassword);

                if ($passwordVerified) {
                    session_regenerate_id(true);
                    $_SESSION['id_usuario'] = $usuario['id'];
                    $_SESSION['user_nombre'] = $usuario['nombre'];
                    $_SESSION['user_rol'] = $usuario['rol'];
                    return true;
                }
            }
            return false;

        } catch (PDOException $e) {
            error_log("Error en AuthController::login - " . $e->getMessage());
            return false;
        }
    }

    public function register(string $nombre, string $correo, string $password, string $rol = 'empleado'): array {
        try {
            $nombre = trim($nombre);
            $correo = trim($correo);
            $password = trim($password);

            if ($nombre === '' || $correo === '' || $password === '') {
                return ['success' => false, 'message' => 'Complete todos los campos.'];
            }

            if ($this->userModel->existsByEmail($correo)) {
                return ['success' => false, 'message' => 'El correo ya está registrado.'];
            }

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $created = $this->userModel->create($nombre, $correo, $hashedPassword, $rol);

            if (!$created) {
                return ['success' => false, 'message' => 'No se pudo crear el usuario.'];
            }

            return ['success' => true, 'message' => 'Registro completado correctamente. Ahora puede iniciar sesión.'];

        } catch (PDOException $e) {
            error_log("Error en AuthController::register - " . $e->getMessage());
            return ['success' => false, 'message' => 'Error al crear el usuario. Intente de nuevo.'];
        }
    }

    public function logout() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        session_unset();
        session_destroy();
        header("Location: login.php");
        exit();
    }
}