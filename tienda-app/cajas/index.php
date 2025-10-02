<?php
// Incluir la conexión a la base de datos
require_once '../config/database.php';

try {
    // Leer todas las cajas para mostrarlas en la tabla
    $cajas = $pdo->query("SELECT * FROM cajas ORDER BY numero_caja ASC")->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error al cargar las cajas: " . $e->getMessage());
}

include '../template/header.php';
?>

<div class="card">
    <div class="content-header">
        <h1>Administrar Cajas 📦</h1>
        <a href="agregar.php" class="btn btn-primary">
            <i class="fas fa-plus"></i> Añadir Nueva Caja
        </a>
    </div>
    

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Número / Nombre</th>
                <th>Ubicación</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($cajas) > 0): ?>
                <?php foreach ($cajas as $caja): ?>
                <tr>
                    <td><?php echo $caja['id_caja']; ?></td>
                    <td><?php echo htmlspecialchars($caja['numero_caja']); ?></td>
                    <td><?php echo htmlspecialchars($caja['ubicacion']); ?></td>
                    <td>
                        <?php if ($caja['activa']): ?>
                            <span style="color: green;">Activa</span>
                        <?php else: ?>
                            <span style="color: red;">Inactiva</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="editar.php?id=<?php echo $caja['id_caja']; ?>" class="btn btn-warning">Editar</a>
                        <a href="eliminar.php?id=<?php echo $caja['id_caja']; ?>" class="btn btn-danger" onclick="return confirm('¿Estás seguro?');">Eliminar</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5">No hay cajas registradas.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include '../template/footer.php'; ?>