<?php
// Configuración de la base de datos
$host = 'localhost';
$dbname = 'tienda';
$user = 'root';
$password = '';

// Opciones de PDO para el manejo de errores y caracteres
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    // Crear la conexión
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $password, $options);
} catch (\PDOException $e) {
    // Si la conexión falla, muestra un error
    throw new \PDOException($e->getMessage(), (int)$e->getCode());
}
?>