<?php
session_start();
require_once '../conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $sql = "UPDATE Clientes SET 
                nombre = ?, 
                apellido = ?, 
                email = ?, 
                telefono = ?
            WHERE id_cliente = ?";
            
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $_POST['nombre'],
        $_POST['apellido'],
        $_POST['email'],
        $_POST['telefono'],
        $_POST['id_cliente']
    ]);

    $_SESSION['mensaje'] = "Cliente actualizado exitosamente.";
    header("Location: index.php");
    exit;
}
?>