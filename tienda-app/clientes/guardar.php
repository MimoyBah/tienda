<?php
session_start();
require_once '../conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $sql = "INSERT INTO Clientes (nombre, apellido, email, telefono, rfc) 
            VALUES (?, ?, ?, ?, ?)";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $_POST['nombre'],
        $_POST['apellido'],
        $_POST['email'],
        $_POST['telefono'],
        $_POST['rfc'] ?? null // Asigna null si no se proporciona
    ]);

    $_SESSION['mensaje'] = "Cliente agregado exitosamente.";
    header("Location: index.php");
    exit;
}
?>