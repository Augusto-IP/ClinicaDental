<?php
session_start();
if (!isset($_SESSION['id_usuario'])) {
    header('Location: login.php');
    exit;
}
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../controller/AppointmentController.php';
$controller = new AppointmentController($pdo);
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form_action'] ?? '') === 'create_cita') {
    $created = $controller->create([
        'paciente_id' => $_POST['paciente_id'] ?? 0,
        'odontologo_id' => $_POST['odontologo_id'] ?? 0,
        'servicio_id' => $_POST['servicio_id'] ?? 0,
        'fecha' => $_POST['fecha'] ?? '',
        'hora' => $_POST['hora'] ?? '',
        'motivo_consulta' => $_POST['motivo_consulta'] ?? '',
    ]);
    if ($created) {
        $success = 'Cita registrada correctamente.';
    } else {
        $error = 'No se pudo registrar la cita. Verifique los datos.';
    }
}

$citas = $controller->getAll();
$counts = $controller->getCounts();
$pacientesActivos = $controller->getPacientesActivos();
$doctoresActivos = $controller->getDoctoresActivos();
$serviciosActivos = $controller->getServiciosActivos();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Citas - Clínica Dental</title>
    <link rel="stylesheet" href="../assertes/css/style_dash.css">
    <link rel="stylesheet" href="../assertes/css/citas.css">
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
            <li><a href="citas.php" class="activo">Citas</a></li>
            <li><a href="pagos.php">Pagos</a></li>
            <li><a href="reportes.php">Reportes</a></li>
            <li><a href="estadisticas.php">Estadísticas</a></li>
        </ul>
    </div>
</div>

<div class="contenedor">
    <div class="encabezado-pagina">
        <h1>Citas</h1>
        <p>Agenda y seguimiento de citas con odontólogos.</p>
    </div>
    <div class="cards-resumen">
        <article>
            <span>Programadas</span>
            <strong><?php echo $counts['programada'] ?? 0; ?></strong>
        </article>
        <article>
            <span>Atendidas</span>
            <strong><?php echo $counts['atendida'] ?? 0; ?></strong>
        </article>
        <article>
            <span>Canceladas</span>
            <strong><?php echo $counts['cancelada'] ?? 0; ?></strong>
        </article>
    </div>

    <?php if ($error): ?>
        <div class="mensaje error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="mensaje exito"><?php echo htmlspecialchars($success, ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>

    <div class="panel-form">
        <h3>Registrar nueva cita</h3>
        <form method="post" class="form-inline">
            <input type="hidden" name="form_action" value="create_cita">
            <div class="campo-form">
                <label for="paciente_id">Paciente</label>
                <select name="paciente_id" id="paciente_id" required>
                    <option value="">Seleccione paciente</option>
                    <?php foreach ($pacientesActivos as $paciente): ?>
                        <option value="<?php echo $paciente['id']; ?>"><?php echo htmlspecialchars($paciente['nombre'] . ' ' . $paciente['apellido'], ENT_QUOTES, 'UTF-8'); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="campo-form">
                <label for="odontologo_id">Doctor</label>
                <select name="odontologo_id" id="odontologo_id" required>
                    <option value="">Seleccione doctor</option>
                    <?php foreach ($doctoresActivos as $doctor): ?>
                        <option value="<?php echo $doctor['id']; ?>"><?php echo htmlspecialchars($doctor['nombre'], ENT_QUOTES, 'UTF-8'); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="campo-form">
                <label for="servicio_id">Servicio</label>
                <select name="servicio_id" id="servicio_id" required>
                    <option value="">Seleccione servicio</option>
                    <?php foreach ($serviciosActivos as $servicio): ?>
                        <option value="<?php echo $servicio['id']; ?>"><?php echo htmlspecialchars($servicio['nombre'], ENT_QUOTES, 'UTF-8'); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="campo-form">
                <label for="fecha">Fecha</label>
                <input type="date" name="fecha" id="fecha" required>
            </div>
            <div class="campo-form">
                <label for="hora">Hora</label>
                <input type="time" name="hora" id="hora" required>
            </div>
            <div class="campo-form">
                <label for="motivo_consulta">Motivo</label>
                <textarea name="motivo_consulta" id="motivo_consulta" rows="2"></textarea>
            </div>
            <button type="submit" class="btn secundario">Guardar cita</button>
        </form>
    </div>

    <div class="panel">
        <div class="panel-header">
            <h2>Lista de citas</h2>
            <a href="#" class="btn secundario">Nueva cita</a>
        </div>
        <div class="tabla-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Hora</th>
                        <th>Paciente</th>
                        <th>Doctor</th>
                        <th>Servicio</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($citas) === 0): ?>
                        <tr>
                            <td colspan="6" class="sin-datos">No hay citas programadas.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($citas as $cita): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($cita['fecha'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars(substr($cita['hora'], 0, 5), ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($cita['paciente_nombre'] . ' ' . $cita['paciente_apellido'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($cita['doctor_nombre'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($cita['servicio_nombre'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td>
                                    <?php if ($cita['estado_cita'] === 'programada'): ?>
                                        <span class="badge ok">Programada</span>
                                    <?php elseif ($cita['estado_cita'] === 'atendida'): ?>
                                        <span class="badge secundario">Atendida</span>
                                    <?php else: ?>
                                        <span class="badge danger">Cancelada</span>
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
