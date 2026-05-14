<?php
// Reporte de errores para desarrollo
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Verificamos si la sesión ya existe antes de iniciarla
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

class AuthController {
    private $db;

    // Recuerda pasarle el $pdo al instanciarlo
    public function __construct($pdo) {
        $this->db = $pdo;
    }

    public function login($correo, $password) {
        try {
            $sql = "SELECT * FROM usuarios WHERE correo = :correo LIMIT 1";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':correo' => $correo]);
            $usuario = $stmt->fetch();

            if ($usuario) {
                $storedPassword = $usuario['password'];
                $passwordVerified = false;

                if (password_verify($password, $storedPassword)) {
                    $passwordVerified = true;
                } elseif (hash_equals($password, $storedPassword)) {
                    // Fallback para contraseñas en texto plano mientras migra la base de datos
                    $passwordVerified = true;
                }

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