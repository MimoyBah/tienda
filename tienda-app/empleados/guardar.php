<?php
session_start();
require_once '../conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    try {
        // Validar que los campos obligatorios no estén vacíos
        if (empty($_POST['nombre']) || empty($_POST['apellido']) || empty($_POST['puesto'])) {
            throw new Exception("Todos los campos obligatorios deben ser completados.");
        }

        // Preparar la consulta
        $sql = "INSERT INTO empleados (nombre, apellido, puesto, activo) VALUES (?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        
        // Ejecutar la inserción
        $stmt->execute([
            trim($_POST['nombre']),
            trim($_POST['apellido']),
            trim($_POST['puesto']),
            $_POST['activo'] ?? 1
        ]);

        // Mensaje de éxito
        $_SESSION['mensaje'] = "Empleado registrado exitosamente con ID #" . $pdo->lastInsertId();
        $_SESSION['tipo_alerta'] = 'success';

    } catch (Exception $e) {
        // Mensaje de error
        $_SESSION['mensaje'] = "Error al registrar el empleado: " . $e->getMessage();
        $_SESSION['tipo_alerta'] = 'danger';
    }

    // Redirigir a la lista de empleados
    header("Location: index.php");
    exit();

} else {
    // Si se accede directamente sin POST, redirigir
    header("Location: crear.php");
    exit();
}
?>