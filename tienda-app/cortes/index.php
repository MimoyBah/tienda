<?php 
include '../template/header.php';
require_once '../conexion.php';

// Obtener el corte activo si existe
$stmt = $pdo->query("
    SELECT c.*, e.nombre as empleado_nombre, e.apellido as empleado_apellido,
           cj.numero_caja, cj.ubicacion
    FROM cortes_caja c
    LEFT JOIN empleados e ON c.id_empleado = e.id_empleado
    LEFT JOIN cajas cj ON c.id_caja = cj.id_caja
    WHERE c.estado = 'Abierto'
    ORDER BY c.fecha_apertura DESC
    LIMIT 1
");
$corte_activo = $stmt->fetch(PDO::FETCH_ASSOC);

// Obtener historial de cortes (últimos 15)
$stmt_historial = $pdo->query("
    SELECT c.*, e.nombre as empleado_nombre, e.apellido as empleado_apellido,
           cj.numero_caja
    FROM cortes_caja c
    LEFT JOIN empleados e ON c.id_empleado = e.id_empleado
    LEFT JOIN cajas cj ON c.id_caja = cj.id_caja
    ORDER BY c.fecha_apertura DESC
    LIMIT 15
");
$historial = $stmt_historial->fetchAll(PDO::FETCH_ASSOC);

// Si hay un corte activo, calcular las ventas del día
$ventas_del_corte = [];
$total_ventas_corte = 0;
if ($corte_activo) {
    $stmt_ventas = $pdo->prepare("
        SELECT COUNT(*) as cantidad, COALESCE(SUM(total), 0) as total
        FROM ventas
        WHERE id_corte = ?
    ");
    $stmt_ventas->execute([$corte_activo['id_corte']]);
    $ventas_del_corte = $stmt_ventas->fetch(PDO::FETCH_ASSOC);
    $total_ventas_corte = $ventas_del_corte['total'];
}
?>

<style>
.status-badge {
    padding: 6px 16px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 600;
}
.status-abierto {
    background: #d4edda;
    color: #155724;
}
.status-cerrado {
    background: #f8d7da;
    color: #721c24;
}
.alert-box {
    padding: 20px;
    border-radius: 8px;
    margin-bottom: 20px;
}
.alert-success {
    background: #d4edda;
    border-left: 4px solid #28a745;
    color: #155724;
}
.alert-warning {
    background: #fff3cd;
    border-left: 4px solid #ffc107;
    color: #856404;
}
.info-card {
    background: #f8f9fa;
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 15px;
}
.info-card strong {
    color: #495057;
}
</style>

<div class="card">
    <div class="content-header">
        <h1><i class="fas fa-cash-register"></i> Administrar Cortes de Caja</h1>
        <p style="margin: 0; color: #666;">Gestiona la apertura y cierre de caja diaria</p>
    </div>

    <?php if (isset($_SESSION['mensaje'])): ?>
    <div class="alert-box alert-<?= $_SESSION['tipo_alerta'] ?? 'success' ?>">
        <strong><?= $_SESSION['mensaje'] ?></strong>
    </div>
    <?php unset($_SESSION['mensaje'], $_SESSION['tipo_alerta']); endif; ?>

    <!-- Estado actual de la caja -->
    <?php if ($corte_activo): ?>
    <div class="alert-box alert-success">
        <h2 style="margin-top: 0;"><i class="fas fa-check-circle"></i> Caja Abierta</h2>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-top: 15px;">
            <div class="info-card">
                <strong>ID Corte:</strong><br>
                #<?= $corte_activo['id_corte'] ?>
            </div>
            <div class="info-card">
                <strong>Caja:</strong><br>
                <?= htmlspecialchars($corte_activo['numero_caja'] ?? 'N/A') ?>
                <?php if ($corte_activo['ubicacion']): ?>
                    <br><small><?= htmlspecialchars($corte_activo['ubicacion']) ?></small>
                <?php endif; ?>
            </div>
            <div class="info-card">
                <strong>Empleado:</strong><br>
                <?= htmlspecialchars($corte_activo['empleado_nombre'] . ' ' . $corte_activo['empleado_apellido']) ?>
            </div>
            <div class="info-card">
                <strong>Apertura:</strong><br>
                <?= date('d/m/Y H:i', strtotime($corte_activo['fecha_apertura'])) ?>
            </div>
            <div class="info-card">
                <strong>Monto Inicial:</strong><br>
                $<?= number_format($corte_activo['monto_inicial'], 2) ?>
            </div>
            <div class="info-card">
                <strong>Ventas del día:</strong><br>
                <?= $ventas_del_corte['cantidad'] ?> ventas
            </div>
            <div class="info-card">
                <strong>Total Ventas:</strong><br>
                <span style="color: #28a745; font-size: 18px; font-weight: bold;">
                    $<?= number_format($total_ventas_corte, 2) ?>
                </span>
            </div>
            <div class="info-card">
                <strong>Esperado en Caja:</strong><br>
                <span style="font-size: 18px; font-weight: bold;">
                    $<?= number_format($corte_activo['monto_inicial'] + $total_ventas_corte, 2) ?>
                </span>
            </div>
        </div>

        <div style="margin-top: 20px;">
            <a href="cerrar_corte.php?id=<?= $corte_activo['id_corte'] ?>" class="btn btn-danger">
                <i class="fas fa-lock"></i> Cerrar Caja
            </a>
            <a href="../ventas/nueva_venta.php" class="btn btn-primary" style="margin-left: 10px;">
                <i class="fas fa-plus-circle"></i> Hacer Venta
            </a>
        </div>
    </div>
    <?php else: ?>
    <div class="alert-box alert-warning">
        <h2 style="margin-top: 0;"><i class="fas fa-exclamation-triangle"></i> No hay caja abierta</h2>
        <p>Debes abrir una caja para poder registrar ventas del día.</p>
        <a href="abrir_corte.php" class="btn btn-success">
            <i class="fas fa-unlock"></i> Abrir Caja
        </a>
    </div>
    <?php endif; ?>

    <!-- Historial de cortes -->
    <div style="margin-top: 30px;">
        <h2><i class="fas fa-history"></i> Historial de Cortes</h2>
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Caja</th>
                    <th>Empleado</th>
                    <th>Apertura</th>
                    <th>Cierre</th>
                    <th>Monto Inicial</th>
                    <th>Monto Final</th>
                    <th>Diferencia</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($historial as $corte): ?>
                <tr>
                    <td><strong>#<?= $corte['id_corte'] ?></strong></td>
                    <td><?= htmlspecialchars($corte['numero_caja'] ?? 'N/A') ?></td>
                    <td><?= htmlspecialchars($corte['empleado_nombre'] . ' ' . $corte['empleado_apellido']) ?></td>
                    <td><?= date('d/m/Y H:i', strtotime($corte['fecha_apertura'])) ?></td>
                    <td>
                        <?= $corte['fecha_cierre'] ? date('d/m/Y H:i', strtotime($corte['fecha_cierre'])) : '-' ?>
                    </td>
                    <td>$<?= number_format($corte['monto_inicial'], 2) ?></td>
                    <td>
                        <?= $corte['monto_final_real'] ? '$' . number_format($corte['monto_final_real'], 2) : '-' ?>
                    </td>
                    <td>
                        <?php if ($corte['diferencia'] !== null): ?>
                            <span style="color: <?= $corte['diferencia'] >= 0 ? 'green' : 'red' ?>; font-weight: bold;">
                                $<?= number_format($corte['diferencia'], 2) ?>
                            </span>
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </td>
                    <td>
                        <span class="status-badge status-<?= strtolower($corte['estado']) ?>">
                            <?= $corte['estado'] ?>
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../template/footer.php'; ?>