<?php
session_start();
if (!isset($_SESSION['id_usuario'])) {
    header('Location: login.php');
    exit;
}
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../controller/PatientController.php';
require_once __DIR__ . '/../controller/DoctorController.php';
require_once __DIR__ . '/../controller/ServiceController.php';

$patientCtrl = new PatientController($pdo);
$doctorCtrl = new DoctorController($pdo);
$serviceCtrl = new ServiceController($pdo);

$pacientes = $patientCtrl->getActiveCount();
$doctores = $doctorCtrl->getActiveCount();
$servicios = $serviceCtrl->getActiveCount();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Clínica Dental</title>
    <link rel="stylesheet" href="../assertes/css/style_dash.css">
    <link rel="stylesheet" href="../assertes/css/home.css">
</head>
<body>
<div class="topbar">
    <div class="lineaSupe">
        <div class="logo">🦷 DentalCare - Dashboard</div>
        <div class="usuario-box">
            <span>Bienvenido, <?php echo htmlspecialchars($_SESSION['user_nombre'] ?? 'Usuario', ENT_QUOTES, 'UTF-8'); ?></span>
            <a href="logout.php" class="btn-salir">Cerrar Sesión</a>
        </div>
    </div>
</div>

<div class="contenedor">
    <div class="encabezado-pagina">
        <h1>Panel de Control</h1>
        <p>Gestiona tu clínica dental desde aquí.</p>
    </div>

    <div class="lineaInfe">
        <ul>
            <li><a href="home.php" class="activo">Inicio</a></li>
            <li><a href="pacientes.php">Pacientes</a></li>
            <li><a href="doctores.php">Doctores</a></li>
            <li><a href="servicios.php">Servicios</a></li>
            <li><a href="citas.php">Citas</a></li>
            <li><a href="pagos.php">Pagos</a></li>
            <li><a href="reportes.php">Reportes</a></li>
            <li><a href="estadisticas.php">Estadísticas</a></li>
        </ul>
    </div>

    <div class="cards-resumen">
        <article>
            <span>Pacientes activos</span>
            <strong><?php echo $pacientes; ?></strong>
            <a href="pacientes.php" class="btn">Ver Pacientes</a>
        </article>
        <article>
            <span>Doctores activos</span>
            <strong><?php echo $doctores; ?></strong>
            <a href="doctores.php" class="btn">Ver Doctores</a>
        </article>
        <article>
            <span>Servicios disponibles</span>
            <strong><?php echo $servicios; ?></strong>
            <a href="servicios.php" class="btn">Ver Servicios</a>
        </article>
        <article>
            <span>Reportes</span>
            <strong>Panel completo</strong>
            <a href="reportes.php" class="btn">Ver Reportes</a>
        </article>
    </div>
</div>

<div class="footer-vet">
    <div class="footer-vet__contenido">
        <div class="footer-vet__columna">
            <h3>Clínica Dental</h3>
            <p>Excelencia en salud dental para toda la familia.</p>
        </div>
        <div class="footer-vet__columna">
            <h3>Servicios</h3>
            <ul>
                <li>Blanqueamiento</li>
                <li>Ortodoncia Invisible</li>
                <li>Implantes</li>
            </ul>
        </div>
        <div class="footer-vet__columna">
            <h3>Contacto</h3>
            <p>Pucallpa, Ucayali - Perú</p>
            <p>Tel: +51 123 456 789</p>
        </div>
        <div class="footer-vet__columna">
            <h3>Redes Sociales</h3>
            <div class="footer-vet__social">
                <a href="#">Facebook</a>
                <a href="#">Instagram</a>
                <a href="#">Twitter</a>
            </div>
        </div>
    </div>
    <div class="footer-vet__barra">
        <p>&copy; 2026 Clínica Dental. Todos los derechos reservados.</p>
    </div>
</div>

</body>
</html>