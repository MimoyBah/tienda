<?php
require_once '../conexion.php';
$id = $_GET['id'];

// Obtener los datos de la caja a editar
$stmt = $pdo->prepare("SELECT * FROM cajas WHERE id_caja = ?");
$stmt->execute([$id]);
$caja = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$caja) {
    die("Caja no encontrada.");
}

include '../template/header.php';
?>

<div class="card">
    <div class="content-header">
        <h1>Editar Caja: <?php echo htmlspecialchars($caja['numero_caja']); ?></h1>
    </div>
    <form action="actualizar.php" method="POST">
        <input type="hidden" name="id_caja" value="<?php echo $caja['id_caja']; ?>">

        <label for="numero_caja">Número o Nombre de la Caja:</label>
        <input type="text" id="numero_caja" name="numero_caja" value="<?php echo htmlspecialchars($caja['numero_caja']); ?>" required>

        <label for="ubicacion">Ubicación (Opcional):</label>
        <input type="text" id="ubicacion" name="ubicacion" value="<?php echo htmlspecialchars($caja['ubicacion']); ?>">

        <label for="activa">Estado:</label>
        <select name="activa" id="activa">
            <option value="1" <?php if ($caja['activa'] == 1) echo 'selected'; ?>>Activa</option>
            <option value="0" <?php if ($caja['activa'] == 0) echo 'selected'; ?>>Inactiva</option>
        </select>
        <br><br>
        <button type="submit" class="btn btn-primary">Actualizar Caja</button>
    </form>
</div>

<?php include '../template/footer.php'; ?>