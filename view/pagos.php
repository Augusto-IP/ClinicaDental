<?php
session_start();
if (!isset($_SESSION['id_usuario'])) {
    header('Location: login.php');
    exit;
}
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../controller/BillingController.php';
$controller = new BillingController($pdo);
$pagos = $controller->getAll();
$totales = $controller->getTotals();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pagos - Clínica Dental</title>
    <link rel="stylesheet" href="../assertes/css/style_dash.css">
    <link rel="stylesheet" href="../assertes/css/pagos.css">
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
            <li><a href="servicios.php">Servicios</a></li>
            <li><a href="citas.php">Citas</a></li>
            <li><a href="pagos.php" class="activo">Pagos</a></li>
            <li><a href="reportes.php">Reportes</a></li>
            <li><a href="estadisticas.php">Estadísticas</a></li>
        </ul>
    </div>
</div>

<div class="contenedor">
    <div class="encabezado-pagina">
        <h1>Pagos</h1>
        <p>Historial de transacciones y estados de pago.</p>
    </div>
    <div class="cards-resumen">
        <article>
            <span>Pagos pagados</span>
            <strong><?php echo $totales['pagado']['cantidad'] ?? 0; ?></strong>
        </article>
        <article>
            <span>Pagos pendientes</span>
            <strong><?php echo $totales['pendiente']['cantidad'] ?? 0; ?></strong>
        </article>
        <article>
            <span>Total ingresado</span>
            <strong>S/ <?php echo $totales['pagado']['total'] ?? '0.00'; ?></strong>
        </article>
    </div>

    <div class="panel">
        <div class="panel-header">
            <h2>Últimos pagos</h2>
        </div>
        <div class="tabla-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Monto</th>
                        <th>Método</th>
                        <th>Paciente</th>
                        <th>Servicio</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($pagos) === 0): ?>
                        <tr>
                            <td colspan="6" class="sin-datos">No hay pagos registrados.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($pagos as $pago): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($pago['fecha_pago'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td>S/ <?php echo number_format($pago['monto'], 2); ?></td>
                                <td><?php echo htmlspecialchars($pago['metodo_pago'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($pago['paciente_nombre'] . ' ' . $pago['paciente_apellido'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($pago['servicio_nombre'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td>
                                    <?php if ($pago['estado_pago'] === 'pagado'): ?>
                                        <span class="badge ok">Pagado</span>
                                    <?php else: ?>
                                        <span class="badge warn">Pendiente</span>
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
