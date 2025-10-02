<?php
require_once '../conexion.php';

if (isset($_GET['id'])) {
    $id_caja = $_GET['id'];

    $stmt = $pdo->prepare("DELETE FROM cajas WHERE id_caja = ?");
    
    if ($stmt->execute([$id_caja])) {
        header("Location: index.php?status=deleted");
    } else {
        // Este error puede ocurrir si la caja está siendo usada en un corte de caja
        header("Location: index.php?status=delete_error");
    }
}
?>