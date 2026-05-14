<?php
session_start();
if (!isset($_SESSION['id_usuario'])) {
    header('Location: login.php');
    exit;
}
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../controller/DoctorController.php';
$controller = new DoctorController($pdo);
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form_action'] ?? '') === 'create_doctor') {
    $created = $controller->create([
        'nombre' => $_POST['nombre'] ?? '',
        'especialidad' => $_POST['especialidad'] ?? '',
        'telefono' => $_POST['telefono'] ?? '',
    ]);
    if ($created) {
        $success = 'Doctor registrado correctamente.';
    } else {
        $error = 'No se pudo registrar al doctor. Verifique los datos.';
    }
}

$doctores = $controller->getAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctores - Clínica Dental</title>
    <link rel="stylesheet" href="../assertes/css/style_dash.css">
    <link rel="stylesheet" href="../assertes/css/doctores.css">
</head>
<body>
<div class="topbar">
    <div class="lineaSupe">
        <div class="logo">🦷 DentalCare</div>
        <div class="usuario-box">
            <span>Bienvenido, <?php echo htmlspecialchars($_SESSION['user_nombre'] ?? 'Usuario', ENT_QUOTES, 'UTF-8'); ?></span>
            <a href="logout.php" class="btn-salir">Cerrar Sesión</a>
        </div>
    </div>
    <div class="lineaInfe">
        <ul>
            <li><a href="home.php">Inicio</a></li>
            <li><a href="pacientes.php">Pacientes</a></li>
            <li><a href="doctores.php" class="activo">Doctores</a></li>
            <li><a href="servicios.php">Servicios</a></li>
            <li><a href="citas.php">Citas</a></li>
            <li><a href="pagos.php">Pagos</a></li>
            <li><a href="reportes.php">Reportes</a></li>
            <li><a href="estadisticas.php">Estadísticas</a></li>
        </ul>
    </div>
</div>

<div class="contenedor">
    <div class="encabezado-pagina">
        <h1>Doctores</h1>
        <p>Listado de odontólogos registrados en la clínica.</p>
    </div>
    <div class="panel">
        <div class="panel-header">
            <h2>Doctores disponibles</h2>
            <span class="btn secundario">Agregar doctor</span>
        </div>
        <?php if ($error): ?>
            <div class="mensaje error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="mensaje exito"><?php echo htmlspecialchars($success, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>
        <div class="panel-form">
            <h3>Registrar doctor</h3>
            <form method="post">
                <input type="hidden" name="form_action" value="create_doctor">
                <div class="campo-form">
                    <label for="nombre">Nombre</label>
                    <input type="text" name="nombre" id="nombre" required>
                </div>
                <div class="campo-form">
                    <label for="especialidad">Especialidad</label>
                    <input type="text" name="especialidad" id="especialidad" required>
                </div>
                <div class="campo-form">
                    <label for="telefono">Teléfono</label>
                    <input type="text" name="telefono" id="telefono">
                </div>
                <button type="submit" class="btn secundario">Guardar doctor</button>
            </form>
        </div>
        <div class="tabla-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Especialidad</th>
                        <th>Teléfono</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($doctores) === 0): ?>
                        <tr>
                            <td colspan="4" class="sin-datos">No hay doctores registrados.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($doctores as $doctor): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($doctor['nombre'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($doctor['especialidad'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($doctor['telefono'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td>
                                    <?php if ($doctor['estado'] == 1): ?>
                                        <span class="badge ok">Activo</span>
                                    <?php else: ?>
                                        <span class="badge danger">Inactivo</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
