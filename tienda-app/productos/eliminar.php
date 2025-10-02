<?php
session_start();
require_once '../conexion.php';

// Verificar que se recibió un ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    $_SESSION['mensaje'] = "ID de producto no válido";
    $_SESSION['tipo_mensaje'] = "danger";
    header('Location: index.php');
    exit;
}

try {
    $id = $_GET['id'];
    
    // **CORREGIDO: usar el nombre correcto de la tabla (minúscula)**
$stmt = $pdo->prepare("DELETE FROM productos WHERE id_producto = ?");
    $resultado = $stmt->execute([$id]);
    
    if ($resultado && $stmt->rowCount() > 0) {
        $_SESSION['mensaje'] = "✅ Producto eliminado (desactivado) exitosamente";
        $_SESSION['tipo_mensaje'] = "success";
    } else {
        $_SESSION['mensaje'] = "⚠️ El producto no existe o ya fue eliminado";
        $_SESSION['tipo_mensaje'] = "warning";
    }
    
} catch (PDOException $e) {
    $_SESSION['mensaje'] = "❌ Error al eliminar el producto: " . $e->getMessage();
    $_SESSION['tipo_mensaje'] = "danger";
}

header("Location: index.php");
exit;
?>