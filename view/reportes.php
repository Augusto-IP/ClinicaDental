<?php
session_start();
if (!isset($_SESSION['id_usuario'])) {
    header('Location: login.php');
    exit;
}
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../controller/PatientController.php';
require_once __DIR__ . '/../controller/AppointmentController.php';
require_once __DIR__ . '/../controller/BillingController.php';

$patientCtrl = new PatientController($pdo);
$appointmentCtrl = new AppointmentController($pdo);
$billingCtrl = new BillingController($pdo);

$billingTotals = $billingCtrl->getTotals();
$totales = [
    'pacientes' => $patientCtrl->getActiveCount(),
    'citas' => array_sum($appointmentCtrl->getCounts()),
    'pagos' => $billingTotals['pagado']['cantidad'] ?? 0,
    'ingresos' => $billingTotals['pagado']['total'] ?? '0.00',
];
$ultimosPagos = $billingCtrl->getAll();
$error = '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reportes - Clínica Dental</title>
    <link rel="stylesheet" href="../assertes/css/style_dash.css">
    <link rel="stylesheet" href="../assertes/css/reportes.css">
</head>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reportes - Clínica Dental</title>
    <link rel="stylesheet" href="../assertes/css/style_dash.css">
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
            <li><a href="pagos.php">Pagos</a></li>
            <li><a href="reportes.php" class="activo">Reportes</a></li>
            <li><a href="estadisticas.php">Estadísticas</a></li>
        </ul>
    </div>
</div>

<div class="contenedor">
    <div class="encabezado-pagina">
        <h1>Reportes</h1>
        <p>Resumen financiero y operativo de la clínica.</p>
    </div>

    <?php if ($error): ?>
        <div class="mensaje error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>

    <div class="cards-resumen">
        <article>
            <span>Pacientes activos</span>
            <strong><?php echo $totales['pacientes']; ?></strong>
        </article>
        <article>
            <span>Citas registradas</span>
            <strong><?php echo $totales['citas']; ?></strong>
        </article>
        <article>
            <span>Pagos completados</span>
            <strong><?php echo $totales['pagos']; ?></strong>
        </article>
        <article>
            <span>Ingresos</span>
            <strong>S/ <?php echo $totales['ingresos']; ?></strong>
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
                        <th>Fecha de pago</th>
                        <th>Monto</th>
                        <th>Método</th>
                        <th>Servicio</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($ultimosPagos) === 0): ?>
                        <tr>
                            <td colspan="4" class="sin-datos">No hay pagos registrados aún.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($ultimosPagos as $pago): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($pago['fecha_pago'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td>S/ <?php echo number_format($pago['monto'], 2); ?></td>
                                <td><?php echo htmlspecialchars($pago['metodo_pago'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($pago['servicio'], ENT_QUOTES, 'UTF-8'); ?></td>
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
