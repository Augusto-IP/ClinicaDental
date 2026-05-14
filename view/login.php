<?php
session_start();
require_once __DIR__ . '/../controller/AuthController.php';
require_once __DIR__ . '/../config/database.php';
$mensaje = '';

if(isset($_SESSION['id_usuario'])){
    header('Location: home.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = trim($_POST['txtUser'] ?? '');
    $clave = trim($_POST['txtPass'] ?? '');

    if ($correo === '' || $clave === '') {
        $mensaje = 'Complete todos los campos.';
    } else {
        $auth = new AuthController($pdo);

        if ($auth->login($correo, $clave)) {
            header('Location: home.php');
            exit;
        }

        $mensaje = 'Correo o clave incorrectos.';
    }
}

if (isset($_GET['registered']) && $_GET['registered'] === '1') {
    $mensaje = 'Registro exitoso. Inicie sesión con su nueva cuenta.';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="bc tech">
    <meta name="robots" content="noindex,nofollow">
    <meta name="description" content="Login del sistema de la clínica dental">
    <link rel="stylesheet" href="../assertes/css/Login.css">
    <title>Login Clínica Dental</title>
</head>
<body>
    <main>
        <div class="caja">
            <form action="" method="post" id="frmLogin">
                <h1>Acceso al sistema</h1>
                <p>Ingrese sus credenciales</p>
                <?php if($mensaje !== ''): ?>
                    <div class="alerta-login"><?= htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8') ?></div>
                <?php endif; ?>
                <label for="txtUser">Correo</label>
                <input type="email" name="txtUser" id="txtUser" placeholder="admin@clinicadental.com" value="<?= htmlspecialchars($_POST['txtUser'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                <label for="txtPass">Clave</label>
                <input type="password" name="txtPass" id="txtPass" placeholder="Ingrese su clave">
                <div class="links">
                    <div class="chkMostrar">
                        <input type="checkbox" name="chk" id="chk">
                        <label for="chk">Mostrar contraseña</label>
                    </div>
                    <div>
                        <a href="register.php">Crear cuenta</a>
                        <br>
                        <a href="home.php">Volver al inicio</a>
                    </div>
                </div>
                <div class="buttons">
                    <button type="submit" id="btnPrimary">Ingresar</button>
                    <button type="reset" id="btnSecondary">Cancelar</button>
                </div>
                <small class="demo">Demo: admin@clinicadental.com/ admin123</small>
            </form>
        </div>
    </main>
    <script src="../assertes/js/app.js"></script>
</body>
</html>