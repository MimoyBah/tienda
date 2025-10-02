<?php
session_start();
require_once '../conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $sql = "UPDATE Productos SET 
                sku = :sku, 
                nombre = :nombre, 
                descripcion = :descripcion, 
                precio_venta = :precio_venta, 
                precio_costo = :precio_costo, 
                stock = :stock 
            WHERE id_producto = :id";
            
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'sku' => $_POST['sku'],
        'nombre' => $_POST['nombre'],
        'descripcion' => $_POST['descripcion'],
        'precio_venta' => $_POST['precio_venta'],
        'precio_costo' => $_POST['precio_costo'],
        'stock' => $_POST['stock'],
        'id' => $_POST['id_producto']
    ]);

    $_SESSION['mensaje'] = "Producto actualizado exitosamente.";
    header("Location: index.php");
    exit;
}
?>