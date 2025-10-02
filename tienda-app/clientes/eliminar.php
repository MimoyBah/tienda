<?php
session_start();
require_once '../conexion.php';

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$id = $_GET['id'];

try {
    // Intentamos eliminar al cliente
    $stmt = $pdo->prepare("DELETE FROM Clientes WHERE id_cliente = ?");
    $stmt->execute([$id]);
    $_SESSION['mensaje'] = "Cliente eliminado exitosamente.";

} catch (PDOException $e) {
    // Si falla (por tener ventas asociadas), mostramos un error
    // El código '23000' es un error de integridad de restricción (foreign key)
    if ($e->getCode() == '23000') {
        $_SESSION['mensaje'] = "No se puede eliminar el cliente porque tiene ventas registradas.";
        $_SESSION['tipo_alerta'] = 'danger';
    } else {
        $_SESSION['mensaje'] = "Error al eliminar el cliente: " . $e->getMessage();
        $_SESSION['tipo_alerta'] = 'danger';
    }
}

header("Location: index.php");
exit;
?>