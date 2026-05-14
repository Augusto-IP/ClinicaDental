<?php
session_start();
if (!isset($_SESSION['id_usuario'])) {
    header('Location: login.php');
    exit;
}
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../controller/PatientController.php';

$controller = new PatientController($pdo);
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form_action'] ?? '') === 'create_paciente') {
    $created = $controller->create([
        'dni' => $_POST['dni'] ?? '',
        'nombre' => $_POST['nombre'] ?? '',
        'apellido' => $_POST['apellido'] ?? '',
        'telefono' => $_POST['telefono'] ?? '',
    ]);

    if ($created) {
        $success = 'Paciente registrado correctamente.';
    } else {
        $error = 'No se pudo registrar al paciente. Verifique los datos y que el DNI no exista.';
    }
}

$pacientes = $controller->getAll();
$activoCount = $controller->getActiveCount();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pacientes - Clínica Dental</title>
    <link rel="stylesheet" href="../assertes/css/style_dash.css">
    <link rel="stylesheet" href="../assertes/css/pacientes.css">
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
            <li><a href="pacientes.php" class="activo">Pacientes</a></li>
            <li><a href="doctores.php">Doctores</a></li>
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
        <h1>Gestión de Pacientes</h1>
        <p>Lista de pacientes registrados y su estado en el sistema.</p>
    </div>

    <div class="panel">
        <div class="panel-header">
            <h2>Pacientes activos</h2>
            <span class="btn secundario">Nuevo paciente</span>
        </div>
        <?php if ($error): ?>
            <div class="mensaje error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="mensaje exito"><?php echo htmlspecialchars($success, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>
        <div class="panel-form">
            <h3>Registrar paciente</h3>
            <form method="post">
                <input type="hidden" name="form_action" value="create_paciente">
                <div class="campo-form">
                    <label for="dni">DNI</label>
                    <input type="text" name="dni" id="dni" required placeholder="74859612">
                </div>
                <div class="campo-form">
                    <label for="nombre">Nombre</label>
                    <input type="text" name="nombre" id="nombre" required>
                </div>
                <div class="campo-form">
                    <label for="apellido">Apellido</label>
                    <input type="text" name="apellido" id="apellido" required>
                </div>
                <div class="campo-form">
                    <label for="telefono">Teléfono</label>
                    <input type="text" name="telefono" id="telefono">
                </div>
                <button type="submit" class="btn secundario">Guardar paciente</button>
            </form>
        </div>
        <div class="tabla-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>DNI</th>
                            <th>Nombre</th>
                            <th>Teléfono</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($pacientes) === 0): ?>
                            <tr>
                                <td colspan="4" class="sin-datos">No hay pacientes registrados.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($pacientes as $paciente): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($paciente['dni'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo htmlspecialchars($paciente['nombre'] . ' ' . $paciente['apellido'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo htmlspecialchars($paciente['telefono'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td>
                                        <?php if ($paciente['estado'] == 1): ?>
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
