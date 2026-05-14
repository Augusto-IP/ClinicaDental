<?php
session_start();
if (isset($_SESSION['id_usuario'])) {
    header('Location: home.php');
    exit;
}

require_once __DIR__ . '/../controller/AuthController.php';
require_once __DIR__ . '/../config/database.php';

$mensaje = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $correo = trim($_POST['correo'] ?? '');
    $clave = trim($_POST['clave'] ?? '');
    $confirmar = trim($_POST['confirmar'] ?? '');

    if ($nombre === '' || $correo === '' || $clave === '' || $confirmar === '') {
        $mensaje = 'Complete todos los campos.';
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $mensaje = 'Ingrese un correo válido.';
    } elseif ($clave !== $confirmar) {
        $mensaje = 'Las contraseñas no coinciden.';
    } else {
        $auth = new AuthController($pdo);
        $resultado = $auth->register($nombre, $correo, $clave);

        if ($resultado['success']) {
            header('Location: login.php?registered=1');
            exit;
        }

        $mensaje = $resultado['message'];
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Registro de usuario para la clínica dental">
    <title>Registro - Clínica Dental</title>
    <link rel="stylesheet" href="../assertes/css/Login.css">
    <link rel="stylesheet" href="../assertes/css/register.css">
</head>
<body>
    <main>
        <div class="caja">
            <form action="" method="post" id="frmRegister">
                <h1>Registrar cuenta</h1>
                <p>Ingrese sus datos para crear una cuenta.</p>
                <?php if ($mensaje !== ''): ?>
                    <div class="alerta-login"><?php echo htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8'); ?></div>
                <?php endif; ?>
                <label for="nombre">Nombre completo</label>
                <input type="text" name="nombre" id="nombre" placeholder="Ingrese su nombre completo" value="<?php echo htmlspecialchars($_POST['nombre'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">

                <label for="correo">Correo electrónico</label>
                <input type="email" name="correo" id="correo" placeholder="usuario@clinicadental.com" value="<?php echo htmlspecialchars($_POST['correo'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">

                <label for="clave">Contraseña</label>
                <input type="password" name="clave" id="clave" placeholder="Ingrese una contraseña segura">

                <label for="confirmar">Confirmar contraseña</label>
                <input type="password" name="confirmar" id="confirmar" placeholder="Repita la contraseña">

                <div class="links">
                    <a href="login.php">Ya tengo cuenta</a>
                    <a href="home.php">Volver al inicio</a>
                </div>

                <div class="buttons">
                    <button type="submit" id="btnPrimary">Registrar</button>
                    <button type="reset" id="btnSecondary">Limpiar</button>
                </div>
            </form>
        </div>
    </main>
</body>
</html>
