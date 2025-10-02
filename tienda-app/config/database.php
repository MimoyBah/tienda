<?php
// config/database.php
$host = 'localhost';
$dbname = 'tienda';
$username = 'root'; // Usuario por defecto de XAMPP
$password = ''; // Password por defecto de XAMPP (vacío)

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
?>  