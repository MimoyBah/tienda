<?php
require_once '../conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $numero_caja = $_POST['numero_caja'];
    $ubicacion = $_POST['ubicacion'];
    $activa = $_POST['activa'];

    if (!empty($numero_caja)) {
        $stmt = $pdo->prepare("INSERT INTO cajas (numero_caja, ubicacion, activa) VALUES (?, ?, ?)");
        
        if ($stmt->execute([$numero_caja, $ubicacion, $activa])) {
            header("Location: index.php?status=success");
        } else {
            header("Location: index.php?status=error");
        }
    } else {
        header("Location: agregar.php?status=empty");
    }
}
?>