<?php
require_once '/../config.php/database.php'; // Llamamos a la conexión

// 1. Preparamos la consulta SQL
$stmt = $pdo->query("SELECT nombre, descripcion, precio FROM servicios WHERE estado = 1");

// 2. Mostramos los resultados en tarjetas (Cards)
echo "<h2>Nuestros Servicios</h2>";
while ($row = $stmt->fetch()) {
    echo "<div>";
    echo "<h3>" . htmlspecialchars($row['nombre']) . "</h3>";
    echo "<p>" . htmlspecialchars($row['descripcion']) . "</p>";
    echo "<span>Precio: S/ " . $row['precio'] . "</span>";
    echo "</div><hr>";
}
?>