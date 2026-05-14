<?php
session_start();
if (!isset($_SESSION['id_usuario'])) {
    header('Location: login.php');
    exit;
}
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../controller/ServiceController.php';
$controller = new ServiceController($pdo);
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form_action'] ?? '') === 'create_service') {
    $created = $controller->create([
        'nombre' => $_POST['nombre'] ?? '',
        'descripcion' => $_POST['descripcion'] ?? '',
        'precio' => $_POST['precio'] ?? '0',
    ]);
    if ($created) {
        $success = 'Servicio registrado correctamente.';
    } else {
        $error = 'No se pudo registrar el servicio. Verifique los datos.';
    }
}

$servicios = $controller->getAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Servicios - Clínica Dental</title>
    <link rel="stylesheet" href="../assertes/css/style_dash.css">
    <link rel="stylesheet" href="../assertes/css/servicios.css">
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
            <li><a href="doctores.php">Doctores</a></li>
            <li><a href="servicios.php" class="activo">Servicios</a></li>
            <li><a href="citas.php">Citas</a></li>
            <li><a href="pagos.php">Pagos</a></li>
            <li><a href="reportes.php">Reportes</a></li>
            <li><a href="estadisticas.php">Estadísticas</a></li>
        </ul>
    </div>
</div>

<div class="contenedor">
    <div class="encabezado-pagina">
        <h1>Servicios</h1>
        <p>Catálogo de servicios dentales disponibles.</p>
    </div>
    <div class="panel">
        <div class="panel-header">
            <h2>Lista de servicios</h2>
            <span class="btn secundario">Agregar servicio</span>
        </div>
        <?php if ($error): ?>
            <div class="mensaje error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="mensaje exito"><?php echo htmlspecialchars($success, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>
        <div class="panel-form">
            <h3>Registrar servicio</h3>
            <form method="post">
                <input type="hidden" name="form_action" value="create_service">
                <div class="campo-form">
                    <label for="nombre">Servicio</label>
                    <input type="text" name="nombre" id="nombre" required>
                </div>
                <div class="campo-form">
                    <label for="descripcion">Descripción</label>
                    <textarea name="descripcion" id="descripcion" rows="3" required></textarea>
                </div>
                <div class="campo-form">
                    <label for="precio">Precio</label>
                    <input type="number" step="0.01" min="0" name="precio" id="precio" required>
                </div>
                <button type="submit" class="btn secundario">Guardar servicio</button>
            </form>
        </div>
        <div class="tabla-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Servicio</th>
                        <th>Descripción</th>
                        <th>Precio</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($servicios) === 0): ?>
                        <tr>
                            <td colspan="4" class="sin-datos">No hay servicios registrados.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($servicios as $servicio): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($servicio['nombre'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($servicio['descripcion'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td>S/ <?php echo number_format($servicio['precio'], 2); ?></td>
                                <td>
                                    <?php if ($servicio['estado'] == 1): ?>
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
