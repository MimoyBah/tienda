<?php
session_start();
require_once '../conexion.php';

// Obtener todos los empleados
$stmt = $pdo->query("SELECT * FROM empleados ORDER BY id_empleado DESC");
$empleados = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Empleados</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body>
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-people-fill"></i> Gestión de Empleados</h2>
            <a href="crear.php" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Nuevo Empleado
            </a>
        </div>

        <?php if (isset($_SESSION['mensaje'])): ?>
            <div class="alert alert-<?= $_SESSION['tipo_alerta'] ?? 'success' ?> alert-dismissible fade show" role="alert">
                <?= $_SESSION['mensaje'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php 
            unset($_SESSION['mensaje']); 
            unset($_SESSION['tipo_alerta']);
            ?>
        <?php endif; ?>

        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Apellido</th>
                                <th>Puesto</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($empleados)): ?>
                                <tr>
                                    <td colspan="6" class="text-center">No hay empleados registrados</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($empleados as $emp): ?>
                                    <tr>
                                        <td><?= $emp['id_empleado'] ?></td>
                                        <td><?= htmlspecialchars($emp['nombre']) ?></td>
                                        <td><?= htmlspecialchars($emp['apellido']) ?></td>
                                        <td><?= htmlspecialchars($emp['puesto']) ?></td>
                                        <td>
                                            <?php if ($emp['activo'] == 1): ?>
                                                <span class="badge bg-success">Activo</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger">Inactivo</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <a href="editar.php?id=<?= $emp['id_empleado'] ?>" class="btn btn-sm btn-warning" title="Editar">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <?php if ($emp['activo'] == 1): ?>
                                                <a href="eliminar.php?id=<?= $emp['id_empleado'] ?>" class="btn btn-sm btn-danger" 
                                                   onclick="return confirm('¿Desactivar este empleado?')" title="Desactivar">
                                                    <i class="bi bi-x-circle"></i>
                                                </a>
                                            <?php else: ?>
                                                <a href="activar.php?id=<?= $emp['id_empleado'] ?>" class="btn btn-sm btn-success" 
                                                   onclick="return confirm('¿Activar este empleado?')" title="Activar">
                                                    <i class="bi bi-check-circle"></i>
                                                </a>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="mt-3">
            <a href="../index.php" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Volver al inicio
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>