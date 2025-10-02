<?php
session_start();
require_once '../conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $sql = "UPDATE Proveedores SET 
                nombre_empresa = ?, 
                nombre_contacto = ?, 
                telefono = ?, 
                email = ? 
            WHERE id_proveedor = ?";
            
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $_POST['nombre_empresa'],
        $_POST['nombre_contacto'],
        $_POST['telefono'],
        $_POST['email'],
        $_POST['id_proveedor']
    ]);

    $_SESSION['mensaje'] = "Proveedor actualizado exitosamente.";
    header("Location: index.php");
    exit;
}
?>