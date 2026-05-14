<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Clínica Dental</title>
    <!-- Vinculación del CSS externo -->
    <link rel="stylesheet" href="../assertes/css/style_dash.css">
</head>
<body>
<?php
session_start();
if(!isset($_SESSION['id_usuario'])){
    header('Location: login.php');
    exit;
}
?>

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

    <div class="cards-resumen">
        <article>
            <span>Pacientes</span>
            <strong>Gestión de pacientes y citas.</strong>
            <a href="#" class="btn">Ver Pacientes</a>
        </article>
        <article>
            <span>Reportes</span>
            <strong>Genera reportes de la clínica.</strong>
            <a href="#" class="btn">Ver Reportes</a>
        </article>
        <article>
            <span>Configuración</span>
            <strong>Ajustes del sistema.</strong>
            <a href="#" class="btn">Configurar</a>
        </article>
        <article>
            <span>Estadísticas</span>
            <strong>Ver métricas generales.</strong>
            <a href="#" class="btn">Ver Estadísticas</a>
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