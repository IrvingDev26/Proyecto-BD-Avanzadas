<?php
$host = 'localhost';
$db   = 'bd';
$user = 'root';
$pass = 'Contraseña';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

// Opciones por si falla
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, // Que traiga los datos como array asociativo
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    // Si falla la conexión, matamos el proceso y mostramos el error
    die("Error de conexión: " . $e->getMessage());
}
?>