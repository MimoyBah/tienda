<?php
require_once '../conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        // Verificar si el SKU ya existe antes de insertar
        $verificar_sql = "SELECT COUNT(*) as existe FROM productos WHERE sku = :sku";
        $verificar_stmt = $pdo->prepare($verificar_sql);
        $verificar_stmt->execute(['sku' => $_POST['sku']]);
        $resultado = $verificar_stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($resultado['existe'] > 0) {
            $_SESSION['error'] = "El SKU '{$_POST['sku']}' ya existe en la base de datos. Por favor, utiliza un SKU diferente.";
            header("Location: agregar.php");
            exit;
        }
        
        // Si el SKU no existe, proceder con la inserción
        $sql = "INSERT INTO productos (sku, nombre, descripcion, precio_venta, precio_costo, stock) 
                VALUES (:sku, :nombre, :descripcion, :precio_venta, :precio_costo, :stock)";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'sku' => $_POST['sku'],
            'nombre' => $_POST['nombre'],
            'descripcion' => $_POST['descripcion'],
            'precio_venta' => $_POST['precio_venta'],
            'precio_costo' => $_POST['precio_costo'],
            'stock' => $_POST['stock']
        ]);

        $_SESSION['mensaje'] = "Producto agregado exitosamente.";
        header("Location: index.php");
        exit;
        
    } catch (PDOException $e) {
        // Manejar errores de base de datos
        if ($e->getCode() == 23000) { // Error de clave duplicada
            $_SESSION['error'] = "El SKU ya existe en la base de datos.";
        } else {
            $_SESSION['error'] = "Error al guardar el producto: " . $e->getMessage();
        }
        header("Location: agregar.php");
        exit;
    }
}
?>