<?php
session_start();
require_once '../conexion.php';

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$id = $_GET['id'];

try {
    // Intentamos eliminar al proveedor
    $stmt = $pdo->prepare("DELETE FROM Proveedores WHERE id_proveedor = ?");
    $stmt->execute([$id]);
    $_SESSION['mensaje'] = "Proveedor eliminado exitosamente.";

} catch (PDOException $e) {
    // Si falla (por tener productos asociados), mostramos un error
    if ($e->getCode() == '23000') {
        $_SESSION['mensaje'] = "No se puede eliminar el proveedor porque tiene productos asociados.";
        $_SESSION['tipo_alerta'] = 'danger';
    } else {
        $_SESSION['mensaje'] = "Error al eliminar el proveedor: " . $e->getMessage();
        $_SESSION['tipo_alerta'] = 'danger';
    }
}

header("Location: index.php");
exit;
?>