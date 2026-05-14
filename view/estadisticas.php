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

$datos = [
    'pacientes' => $patientCtrl->getActiveCount(),
    'citas_programadas' => $appointmentCtrl->getCounts()['programada'] ?? 0,
    'citas_atendidas' => $appointmentCtrl->getCounts()['atendida'] ?? 0,
    'citas_canceladas' => $appointmentCtrl->getCounts()['cancelada'] ?? 0,
    'pagos_tarjeta' => $billingCtrl->getMethodDistribution()['tarjeta'] ?? 0,
    'pagos_efectivo' => $billingCtrl->getMethodDistribution()['efectivo'] ?? 0,
    'pagos_transferencia' => $billingCtrl->getMethodDistribution()['transferencia'] ?? 0,
    'pagos_yape' => $billingCtrl->getMethodDistribution()['yape/plin'] ?? 0,
];
$error = '';

$totalPagos = $datos['pagos_tarjeta'] + $datos['pagos_efectivo'] + $datos['pagos_transferencia'] + $datos['pagos_yape'];
function porcentaje($valor, $total) {
    return $total > 0 ? round(($valor / $total) * 100) : 0;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estadísticas - Clínica Dental</title>
    <link rel="stylesheet" href="../assertes/css/style_dash.css">
    <link rel="stylesheet" href="../assertes/css/estadisticas.css">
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
            <li><a href="reportes.php">Reportes</a></li>
            <li><a href="estadisticas.php" class="activo">Estadísticas</a></li>
        </ul>
    </div>
</div>

<div class="contenedor">
    <div class="encabezado-pagina">
        <h1>Estadísticas</h1>
        <p>Visualiza el desempeño de la clínica en citas, pagos y pacientes.</p>
    </div>

    <?php if ($error): ?>
        <div class="mensaje error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>

    <div class="cards-resumen">
        <article>
            <span>Pacientes activos</span>
            <strong><?php echo $datos['pacientes']; ?></strong>
        </article>
        <article>
            <span>Citas programadas</span>
            <strong><?php echo $datos['citas_programadas']; ?></strong>
        </article>
        <article>
            <span>Citas atendidas</span>
            <strong><?php echo $datos['citas_atendidas']; ?></strong>
        </article>
        <article>
            <span>Citas canceladas</span>
            <strong><?php echo $datos['citas_canceladas']; ?></strong>
        </article>
    </div>

    <div class="panel">
        <div class="panel-header">
            <h2>Distribución de pagos</h2>
        </div>
        <div class="stats-grid">
            <div class="stat-card">
                <h3>Efectivo</h3>
                <p>S/ <?php echo number_format($datos['pagos_efectivo'], 2); ?></p>
                <div class="progress-bar">
                    <div class="progress-fill" style="width: <?php echo porcentaje($datos['pagos_efectivo'], $totalPagos); ?>%;"></div>
                </div>
            </div>
            <div class="stat-card">
                <h3>Tarjeta</h3>
                <p>S/ <?php echo number_format($datos['pagos_tarjeta'], 2); ?></p>
                <div class="progress-bar">
                    <div class="progress-fill" style="width: <?php echo porcentaje($datos['pagos_tarjeta'], $totalPagos); ?>%;"></div>
                </div>
            </div>
            <div class="stat-card">
                <h3>Transferencia</h3>
                <p>S/ <?php echo number_format($datos['pagos_transferencia'], 2); ?></p>
                <div class="progress-bar">
                    <div class="progress-fill" style="width: <?php echo porcentaje($datos['pagos_transferencia'], $totalPagos); ?>%;"></div>
                </div>
            </div>
            <div class="stat-card">
                <h3>Yape / Plin</h3>
                <p>S/ <?php echo number_format($datos['pagos_yape'], 2); ?></p>
                <div class="progress-bar">
                    <div class="progress-fill" style="width: <?php echo porcentaje($datos['pagos_yape'], $totalPagos); ?>%;"></div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
