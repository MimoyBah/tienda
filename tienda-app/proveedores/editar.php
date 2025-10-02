<?php
include '../template/header.php';
require_once '../conexion.php';

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM Proveedores WHERE id_proveedor = ?");
$stmt->execute([$id]);
$proveedor = $stmt->fetch();

if (!$proveedor) {
    header('Location: index.php');
    exit;
}
?>

<div class="card">
    <div class="content-header">
        <h1>Editar Proveedor</h1>
    </div>
    <form action="actualizar.php" method="POST">
        <input type="hidden" name="id_proveedor" value="<?php echo $proveedor['id_proveedor']; ?>">

        <label for="nombre_empresa">Nombre de la Empresa:</label>
        <input type="text" id="nombre_empresa" name="nombre_empresa" value="<?php echo htmlspecialchars($proveedor['nombre_empresa']); ?>" required>

        <label for="nombre_contacto">Nombre del Contacto:</label>
        <input type="text" id="nombre_contacto" name="nombre_contacto" value="<?php echo htmlspecialchars($proveedor['nombre_contacto']); ?>">

        <label for="telefono">Teléfono:</label>
        <input type="text" id="telefono" name="telefono" value="<?php echo htmlspecialchars($proveedor['telefono']); ?>">
        
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($proveedor['email']); ?>">

        <br><br>
        <button type="submit" class="btn btn-primary">Actualizar Proveedor</button>
    </form>
</div>

<?php include '../template/footer.php'; ?>