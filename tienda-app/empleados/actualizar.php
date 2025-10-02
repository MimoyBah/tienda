<?php
session_start();
require_once '../conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    try {
        // Validar que los campos obligatorios no estén vacíos
        if (empty($_POST['id_empleado']) || empty($_POST['nombre']) || empty($_POST['apellido']) || empty($_POST['puesto'])) {
            throw new Exception("Todos los campos obligatorios deben ser completados.");
        }

        // Preparar la consulta de actualización
        $sql = "UPDATE empleados SET nombre = ?, apellido = ?, puesto = ?, activo = ? WHERE id_empleado = ?";
        $stmt = $pdo->prepare($sql);
        
        // Ejecutar la actualización
        $stmt->execute([
            trim($_POST['nombre']),
            trim($_POST['apellido']),
            trim($_POST['puesto']),
            $_POST['activo'] ?? 1,
            $_POST['id_empleado']
        ]);

        // Mensaje de éxito
        $_SESSION['mensaje'] = "Empleado #" . $_POST['id_empleado'] . " actualizado exitosamente.";
        $_SESSION['tipo_alerta'] = 'success';

    } catch (Exception $e) {
        // Mensaje de error
        $_SESSION['mensaje'] = "Error al actualizar el empleado: " . $e->getMessage();
        $_SESSION['tipo_alerta'] = 'danger';
    }

    // Redirigir a la lista de empleados
    header("Location: index.php");
    exit();

} else {
    // Si se accede directamente sin POST, redirigir
    header("Location: index.php");
    exit();
}
?>