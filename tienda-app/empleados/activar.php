<?php
session_start();
require_once '../conexion.php';

if (isset($_GET['id']) && !empty($_GET['id'])) {
    
    try {
        // Reactivar el empleado
        $sql = "UPDATE empleados SET activo = 1 WHERE id_empleado = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$_GET['id']]);

        $_SESSION['mensaje'] = "Empleado activado exitosamente.";
        $_SESSION['tipo_alerta'] = 'success';

    } catch (Exception $e) {
        $_SESSION['mensaje'] = "Error al activar el empleado: " . $e->getMessage();
        $_SESSION['tipo_alerta'] = 'danger';
    }

} else {
    $_SESSION['mensaje'] = "ID de empleado no válido.";
    $_SESSION['tipo_alerta'] = 'danger';
}

header("Location: index.php");
exit();
?>