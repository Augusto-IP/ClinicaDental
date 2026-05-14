<?php
// Datos de la base de datos
$host     = 'localhost';
$db       = 'ClinicaDental_bd';
$user     = 'root'; 
$password = '';    
$charset  = 'utf8mb4';

// Configuración de la conexión (DSN)
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,     
    PDO::ATTR_EMULATE_PREPARES   => false,                  
];

try {
     // Crear la conexión
     $pdo = new PDO($dsn, $user, $password, $options);
     // Si llega aquí, la conexión fue exitosa
} catch (\PDOException $e) {
     // Si hay un error, lo muestra
     throw new \PDOException($e->getMessage(), (int)$e->getCode());
}
?>
