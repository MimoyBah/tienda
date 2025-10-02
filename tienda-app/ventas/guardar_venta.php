<?php
session_start();
require_once '../conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // VERIFICAR QUE HAY UNA CAJA ABIERTA
    $stmt = $pdo->prepare("SELECT id_corte FROM cortes_caja WHERE estado = 'Abierto' LIMIT 1");
    $stmt->execute();
    $corte_activo = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$corte_activo) {
        $_SESSION['mensaje'] = "No hay caja abierta. Debes abrir una caja antes de registrar ventas.";
        $_SESSION['tipo_alerta'] = 'danger';
        header("Location: index.php");
        exit();
    }

    $id_corte_activo = $corte_activo['id_corte'];
    
    // Iniciar una transacción
    $pdo->beginTransaction();

    try {
        $totalVenta = 0;
        $productosParaVenta = [];

        // 1. Validar y calcular el total. Verificar stock.
        foreach ($_POST['productos'] as $p) {
            // Solo procesar si se seleccionó un producto Y la cantidad es mayor a 0
            if (!empty($p['id']) && isset($p['cantidad']) && $p['cantidad'] > 0) {
                
                // Consultar el producto en la BD para obtener precio y stock real
                $stmt = $pdo->prepare("SELECT precio_venta, stock FROM productos WHERE id_producto = ?");
                $stmt->execute([$p['id']]);
                $productoDB = $stmt->fetch();

                if (!$productoDB) {
                    throw new Exception("El producto ID " . $p['id'] . " no existe.");
                }

                // Verificar si hay stock suficiente
                if ($productoDB['stock'] < $p['cantidad']) {
                    throw new Exception("Stock insuficiente para el producto ID " . $p['id'] . ". Solicitado: " . $p['cantidad'] . ", Disponible: " . $productoDB['stock']);
                }

                // Calcular subtotal y guardar en un array
                $totalVenta += $productoDB['precio_venta'] * $p['cantidad'];
                $productosParaVenta[] = [
                    'id' => $p['id'],
                    'cantidad' => $p['cantidad'],
                    'precio' => $productoDB['precio_venta']
                ];
            }
        }
        
        // Validar que se seleccionó al menos un producto
        if (empty($productosParaVenta)) {
            throw new Exception("Debe seleccionar al menos un producto con cantidad mayor a 0.");
        }

        // Obtener automáticamente el primer empleado activo disponible
        $stmtEmp = $pdo->query("SELECT id_empleado FROM empleados WHERE activo = 1 ORDER BY id_empleado ASC LIMIT 1");
        $empleadoSistema = $stmtEmp->fetch();

        // Si no hay empleados activos, mostrar error descriptivo
        if (!$empleadoSistema) {
            throw new Exception("No hay empleados registrados en el sistema. Debe registrar al menos un empleado desde el módulo de Empleados antes de hacer ventas.");
        }

        $id_empleado_sistema = $empleadoSistema['id_empleado'];

        // 2. Insertar en la tabla 'ventas' CON EL id_corte
        $sqlVenta = "INSERT INTO ventas (id_corte, id_cliente, id_empleado, total, metodo_pago, estado) 
                     VALUES (?, ?, ?, ?, ?, 'Completada')";
        $stmtVenta = $pdo->prepare($sqlVenta);
        $stmtVenta->execute([
            $id_corte_activo,  // <- AQUÍ SE GUARDA EL ID DEL CORTE
            $_POST['id_cliente'],
            $id_empleado_sistema,
            $totalVenta,
            $_POST['metodo_pago']
        ]);
        $id_venta = $pdo->lastInsertId();

        // 3. Insertar en 'detalle_ventas' y actualizar 'productos' (stock)
        foreach ($productosParaVenta as $p) {
            // Insertar detalle
            $sqlDetalle = "INSERT INTO detalle_ventas (id_venta, id_producto, cantidad, precio_unitario) 
                          VALUES (?, ?, ?, ?)";
            $stmtDetalle = $pdo->prepare($sqlDetalle);
            $stmtDetalle->execute([$id_venta, $p['id'], $p['cantidad'], $p['precio']]);

            // Actualizar stock
            $sqlStock = "UPDATE productos SET stock = stock - ? WHERE id_producto = ?";
            $stmtStock = $pdo->prepare($sqlStock);
            $stmtStock->execute([$p['cantidad'], $p['id']]);
        }

        // Si todo salió bien, confirmar la transacción
        $pdo->commit();

        $_SESSION['mensaje'] = "Venta #" . $id_venta . " registrada exitosamente por un total de $" . number_format($totalVenta, 2) . " (Corte #" . $id_corte_activo . ")";
        $_SESSION['tipo_alerta'] = 'success';

    } catch (Exception $e) {
        // Si algo falló, revertir todos los cambios
        $pdo->rollBack();
        
        $_SESSION['mensaje'] = "Error al registrar la venta: " . $e->getMessage();
        $_SESSION['tipo_alerta'] = 'danger';
    }

    // Redirigir al historial de ventas
    header("Location: index.php");
    exit();
}
?>