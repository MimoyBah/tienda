<?php include '../template/header.php'; ?>
<div class="card">
    <div class="content-header">
        <h1>Gestión de Productos</h1>
        <a href="agregar.php" class="btn btn-primary">Agregar Producto</a>
    </div>
    
    <?php
    require_once '../conexion.php';
    
    try {
        // CORREGIDO: usar el nombre correcto de la tabla (minúsculas)
        $stmt = $pdo->query('SELECT * FROM productos WHERE activo = 1');
        
        if ($stmt === false) {
            throw new Exception("Error en la consulta SQL");
        }
        
        $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
    } catch (Exception $e) {
        echo "<div class='alert alert-danger'>Error al cargar productos: " . $e->getMessage() . "</div>";
        $productos = [];
    }
    ?>
    
    <table>
        <thead>
            <tr>
                <th>SKU</th>
                <th>Nombre</th>
                <th>Precio Costo</th>
                <th>Precio Venta</th>
                <th>Stock</th>
                <th>Stock Mínimo</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($productos)): ?>
                <tr>
                    <td colspan="7" class="text-center">No hay productos registrados</td>
                </tr>
            <?php else: ?>
                <?php foreach ($productos as $producto): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($producto['sku']); ?></td>
                        <td><?php echo htmlspecialchars($producto['nombre']); ?></td>
                        <td>$<?php echo number_format($producto['precio_costo'], 2); ?></td>
                        <td>$<?php echo number_format($producto['precio_venta'], 2); ?></td>
                        <td>
                            <?php 
                            $stock = $producto['stock'];
                            $stock_minimo = $producto['stock_minimo'];
                            $clase_stock = ($stock <= $stock_minimo) ? 'text-danger fw-bold' : 'text-success';
                            ?>
                            <span class="<?php echo $clase_stock; ?>">
                                <?php echo $stock; ?>
                            </span>
                        </td>
                        <td><?php echo $stock_minimo; ?></td>
                        <td>
                            <a href='editar.php?id=<?php echo $producto['id_producto']; ?>' class='btn btn-warning'>Editar</a>
                            <a href='eliminar.php?id=<?php echo $producto['id_producto']; ?>' class='btn btn-danger' onclick='return confirm("¿Estás seguro de eliminar este producto?")'>Eliminar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php include '../template/footer.php'; ?>