<?php
include '../template/header.php';
require_once '../conexion.php';

// Obtener el ID del producto y buscarlo en la BD
$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM Productos WHERE id_producto = ?");
$stmt->execute([$id]);
$producto = $stmt->fetch();

if (!$producto) {
    // Si no se encuentra el producto, redirigir
    header('Location: index.php');
    exit;
}
?>

<div class="card">
    <div class="content-header">
        <h1>Editar Producto</h1>
    </div>
    <form action="actualizar.php" method="POST">
        <input type="hidden" name="id_producto" value="<?php echo $producto['id_producto']; ?>">

        <label for="sku">SKU:</label>
        <input type="text" id="sku" name="sku" value="<?php echo htmlspecialchars($producto['sku']); ?>" required>

        <label for="nombre">Nombre del Producto:</label>
        <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($producto['nombre']); ?>" required>

        <label for="descripcion">Descripción:</label>
        <textarea id="descripcion" name="descripcion" rows="3"><?php echo htmlspecialchars($producto['descripcion']); ?></textarea>

        <label for="precio_venta">Precio de Venta:</label>
        <input type="number" id="precio_venta" name="precio_venta" step="0.01" value="<?php echo htmlspecialchars($producto['precio_venta']); ?>" required>
        
        <label for="precio_costo">Precio de Costo:</label>
        <input type="number" id="precio_costo" name="precio_costo" step="0.01" value="<?php echo htmlspecialchars($producto['precio_costo']); ?>" required>

        <label for="stock">Stock:</label>
        <input type="number" id="stock" name="stock" value="<?php echo htmlspecialchars($producto['stock']); ?>" required>

        <br><br>
        <button type="submit" class="btn btn-primary">Actualizar Producto</button>
    </form>
</div>

<?php include '../template/footer.php'; ?>