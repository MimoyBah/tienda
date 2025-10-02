<?php
include '../template/header.php';
require_once '../conexion.php';

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM Clientes WHERE id_cliente = ?");
$stmt->execute([$id]);
$cliente = $stmt->fetch();

if (!$cliente) {
    header('Location: index.php');
    exit;
}
?>

<div class="card">
    <div class="content-header">
        <h1>Editar Cliente</h1>
    </div>
    <form action="actualizar.php" method="POST">
        <input type="hidden" name="id_cliente" value="<?php echo $cliente['id_cliente']; ?>">

        <label for="nombre">Nombre:</label>
        <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($cliente['nombre']); ?>" required>

        <label for="apellido">Apellido:</label>
        <input type="text" id="apellido" name="apellido" value="<?php echo htmlspecialchars($cliente['apellido']); ?>">

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($cliente['email']); ?>">

        <label for="telefono">Teléfono:</label>
        <input type="text" id="telefono" name="telefono" value="<?php echo htmlspecialchars($cliente['telefono']); ?>">
        
        <br><br>
        <button type="submit" class="btn btn-primary">Actualizar Cliente</button>
    </form>
</div>

<?php include '../template/footer.php'; ?>