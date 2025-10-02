<?php
require_once '../conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_caja = $_POST['id_caja'];
    $numero_caja = $_POST['numero_caja'];
    $ubicacion = $_POST['ubicacion'];
    $activa = $_POST['activa'];

    if (!empty($numero_caja) && !empty($id_caja)) {
        $stmt = $pdo->prepare("UPDATE cajas SET numero_caja = ?, ubicacion = ?, activa = ? WHERE id_caja = ?");
        
        if ($stmt->execute([$numero_caja, $ubicacion, $activa, $id_caja])) {
            header("Location: index.php?status=updated");
        } else {
            header("Location: index.php?status=error");
        }
    }
}
?>