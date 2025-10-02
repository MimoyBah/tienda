<?php
session_start();
require_once '../conexion.php';

// Verificar que se recibió un ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    $_SESSION['mensaje'] = "ID de empleado no válido.";
    $_SESSION['tipo_alerta'] = 'danger';
    header("Location: index.php");
    exit();
}

// Obtener los datos del empleado
$stmt = $pdo->prepare("SELECT * FROM empleados WHERE id_empleado = ?");
$stmt->execute([$_GET['id']]);
$empleado = $stmt->fetch();

// Verificar si existe el empleado
if (!$empleado) {
    $_SESSION['mensaje'] = "Empleado no encontrado.";
    $_SESSION['tipo_alerta'] = 'danger';
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Empleado</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body>
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-warning">
                        <h4 class="mb-0"><i class="bi bi-pencil-square"></i> Editar Empleado #<?= $empleado['id_empleado'] ?></h4>
                    </div>
                    <div class="card-body">
                        <form action="actualizar.php" method="POST">
                            <input type="hidden" name="id_empleado" value="<?= $empleado['id_empleado'] ?>">

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="nombre" class="form-label">Nombre *</label>
                                    <input type="text" class="form-control" id="nombre" name="nombre" 
                                           value="<?= htmlspecialchars($empleado['nombre']) ?>" required maxlength="100">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="apellido" class="form-label">Apellido *</label>
                                    <input type="text" class="form-control" id="apellido" name="apellido" 
                                           value="<?= htmlspecialchars($empleado['apellido']) ?>" required maxlength="100">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="puesto" class="form-label">Puesto *</label>
                                <select class="form-select" id="puesto" name="puesto" required>
                                    <option value="">Seleccione un puesto...</option>
                                    <option value="Gerente" <?= $empleado['puesto'] == 'Gerente' ? 'selected' : '' ?>>Gerente</option>
                                    <option value="Vendedor" <?= $empleado['puesto'] == 'Vendedor' ? 'selected' : '' ?>>Vendedor</option>
                                    <option value="Cajero" <?= $empleado['puesto'] == 'Cajero' ? 'selected' : '' ?>>Cajero</option>
                                    <option value="Almacenista" <?= $empleado['puesto'] == 'Almacenista' ? 'selected' : '' ?>>Almacenista</option>
                                    <option value="Supervisor" <?= $empleado['puesto'] == 'Supervisor' ? 'selected' : '' ?>>Supervisor</option>
                                    <option value="Asistente" <?= $empleado['puesto'] == 'Asistente' ? 'selected' : '' ?>>Asistente</option>
                                    <option value="Otro" <?= $empleado['puesto'] == 'Otro' ? 'selected' : '' ?>>Otro</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="activo" class="form-label">Estado</label>
                                <select class="form-select" id="activo" name="activo">
                                    <option value="1" <?= $empleado['activo'] == 1 ? 'selected' : '' ?>>Activo</option>
                                    <option value="0" <?= $empleado['activo'] == 0 ? 'selected' : '' ?>>Inactivo</option>
                                </select>
                            </div>

                            <div class="alert alert-info">
                                <i class="bi bi-info-circle"></i> Los campos marcados con * son obligatorios
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="index.php" class="btn btn-secondary">
                                    <i class="bi bi-arrow-left"></i> Cancelar
                                </a>
                                <button type="submit" class="btn btn-warning">
                                    <i class="bi bi-save"></i> Actualizar Empleado
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>