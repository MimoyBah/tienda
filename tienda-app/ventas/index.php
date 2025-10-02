<?php 
include '../template/header.php'; 
require_once '../conexion.php';

// Parámetros de búsqueda y filtros
$busqueda = $_GET['busqueda'] ?? '';
$fecha_inicio = $_GET['fecha_inicio'] ?? '';
$fecha_fin = $_GET['fecha_fin'] ?? '';
$metodo_pago = $_GET['metodo_pago'] ?? '';
$estado = $_GET['estado'] ?? '';

// Construir la consulta con filtros
$sql = "SELECT 
    v.id_venta,
    v.fecha_venta,
    v.total,
    v.metodo_pago,
    v.estado,
    CONCAT(c.nombre, ' ', c.apellido) as cliente,
    CONCAT(e.nombre, ' ', e.apellido) as empleado
FROM ventas v
LEFT JOIN clientes c ON v.id_cliente = c.id_cliente
LEFT JOIN empleados e ON v.id_empleado = e.id_empleado
WHERE 1=1";

$params = [];

// Aplicar filtro de búsqueda
if (!empty($busqueda)) {
    $sql .= " AND (CONCAT(c.nombre, ' ', c.apellido) LIKE ? OR v.id_venta = ?)";
    $params[] = "%$busqueda%";
    $params[] = $busqueda;
}

// Aplicar filtro de fechas
if (!empty($fecha_inicio)) {
    $sql .= " AND DATE(v.fecha_venta) >= ?";
    $params[] = $fecha_inicio;
}
if (!empty($fecha_fin)) {
    $sql .= " AND DATE(v.fecha_venta) <= ?";
    $params[] = $fecha_fin;
}

// Aplicar filtro de método de pago
if (!empty($metodo_pago)) {
    $sql .= " AND v.metodo_pago = ?";
    $params[] = $metodo_pago;
}

// Aplicar filtro de estado
if (!empty($estado)) {
    $sql .= " AND v.estado = ?";
    $params[] = $estado;
}

$sql .= " ORDER BY v.fecha_venta DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$ventas = $stmt->fetchAll();

// Calcular estadísticas de las ventas filtradas
$totalVentas = count($ventas);
$montoTotal = array_sum(array_column($ventas, 'total'));
?>

<style>
    .filters-section {
        background: white;
        padding: 20px;
        border-radius: 10px;
        margin-bottom: 20px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    .filters-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 15px;
        margin-top: 15px;
    }
    .filter-group label {
        display: block;
        margin-bottom: 5px;
        font-weight: 600;
        color: #333;
        font-size: 14px;
    }
    .filter-group input,
    .filter-group select {
        width: 100%;
        padding: 8px 12px;
        border: 1px solid #ddd;
        border-radius: 5px;
        font-size: 14px;
    }
    .stats-bar {
        display: flex;
        gap: 20px;
        background: #f8f9fa;
        padding: 15px 20px;
        border-radius: 8px;
        margin-bottom: 20px;
    }
    .stat-item {
        flex: 1;
    }
    .stat-item .label {
        font-size: 12px;
        color: #666;
        text-transform: uppercase;
        margin-bottom: 5px;
    }
    .stat-item .value {
        font-size: 24px;
        font-weight: bold;
        color: #333;
    }
    .actions-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }
    .badge-completada {
        background: #d4edda;
        color: #155724;
        padding: 4px 12px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 600;
    }
    .badge-pendiente {
        background: #fff3cd;
        color: #856404;
        padding: 4px 12px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 600;
    }
</style>

<div class="card">
    <div class="content-header">
        <h1><i class="bi bi-cart-check-fill"></i> Historial de Ventas</h1>
    </div>

    <!-- Barra de acciones -->
    <div class="actions-bar">
        <div>
            <a href="nueva_venta.php" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Nueva Venta
            </a>
            <a href="reportes.php" class="btn btn-primary">
                <i class="bi bi-graph-up"></i> Ver Reportes
            </a>
        </div>
    </div>

    <!-- Filtros de búsqueda -->
    <div class="filters-section">
        <h3 style="margin: 0 0 15px 0;"><i class="bi bi-funnel"></i> Filtros de Búsqueda</h3>
        <form method="GET" action="">
            <div class="filters-grid">
                <div class="filter-group">
                    <label>Buscar por cliente o ID:</label>
                    <input type="text" name="busqueda" placeholder="Nombre del cliente o ID de venta" value="<?= htmlspecialchars($busqueda) ?>">
                </div>
                <div class="filter-group">
                    <label>Fecha Inicio:</label>
                    <input type="date" name="fecha_inicio" value="<?= htmlspecialchars($fecha_inicio) ?>">
                </div>
                <div class="filter-group">
                    <label>Fecha Fin:</label>
                    <input type="date" name="fecha_fin" value="<?= htmlspecialchars($fecha_fin) ?>">
                </div>
                <div class="filter-group">
                    <label>Método de Pago:</label>
                    <select name="metodo_pago">
                        <option value="">Todos</option>
                        <option value="Efectivo" <?= $metodo_pago == 'Efectivo' ? 'selected' : '' ?>>Efectivo</option>
                        <option value="Tarjeta de Crédito" <?= $metodo_pago == 'Tarjeta de Crédito' ? 'selected' : '' ?>>Tarjeta de Crédito</option>
                        <option value="Transferencia" <?= $metodo_pago == 'Transferencia' ? 'selected' : '' ?>>Transferencia</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label>Estado:</label>
                    <select name="estado">
                        <option value="">Todos</option>
                        <option value="Completada" <?= $estado == 'Completada' ? 'selected' : '' ?>>Completada</option>
                        <option value="Pendiente" <?= $estado == 'Pendiente' ? 'selected' : '' ?>>Pendiente</option>
                        <option value="Cancelada" <?= $estado == 'Cancelada' ? 'selected' : '' ?>>Cancelada</option>
                    </select>
                </div>
            </div>
            <div style="margin-top: 15px; display: flex; gap: 10px;">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search"></i> Buscar
                </button>
                <a href="index.php" class="btn btn-secondary">
                    <i class="bi bi-x-circle"></i> Limpiar Filtros
                </a>
            </div>
        </form>
    </div>

    <!-- Estadísticas -->
    <div class="stats-bar">
        <div class="stat-item">
            <div class="label">Total de Ventas</div>
            <div class="value"><?= $totalVentas ?></div>
        </div>
        <div class="stat-item">
            <div class="label">Monto Total</div>
            <div class="value">$<?= number_format($montoTotal, 2) ?></div>
        </div>
        <div class="stat-item">
            <div class="label">Promedio por Venta</div>
            <div class="value">$<?= $totalVentas > 0 ? number_format($montoTotal / $totalVentas, 2) : '0.00' ?></div>
        </div>
    </div>

    <!-- Tabla de ventas -->
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead style="background: #667eea; color: white;">
                <tr>
                    <th style="padding: 15px; text-align: left;">ID</th>
                    <th style="padding: 15px; text-align: left;">Fecha</th>
                    <th style="padding: 15px; text-align: left;">Cliente</th>
                    <th style="padding: 15px; text-align: left;">Empleado</th>
                    <th style="padding: 15px; text-align: left;">Método de Pago</th>
                    <th style="padding: 15px; text-align: right;">Total</th>
                    <th style="padding: 15px; text-align: center;">Estado</th>
                    <th style="padding: 15px; text-align: center;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($ventas) > 0): ?>
                    <?php foreach ($ventas as $venta): ?>
                    <tr style="border-bottom: 1px solid #e0e0e0;">
                        <td style="padding: 12px;"><strong>#<?= $venta['id_venta'] ?></strong></td>
                        <td style="padding: 12px;"><?= date('d/m/Y H:i', strtotime($venta['fecha_venta'])) ?></td>
                        <td style="padding: 12px;"><?= htmlspecialchars($venta['cliente']) ?></td>
                        <td style="padding: 12px;"><?= htmlspecialchars($venta['empleado']) ?></td>
                        <td style="padding: 12px;"><?= htmlspecialchars($venta['metodo_pago']) ?></td>
                        <td style="padding: 12px; text-align: right;"><strong>$<?= number_format($venta['total'], 2) ?></strong></td>
                        <td style="padding: 12px; text-align: center;">
                            <span class="badge-<?= strtolower($venta['estado']) ?>">
                                <?= htmlspecialchars($venta['estado']) ?>
                            </span>
                        </td>
                        <td style="padding: 12px; text-align: center;">
                            <a href="ver_venta.php?id=<?= $venta['id_venta'] ?>" class="btn btn-sm btn-primary" title="Ver Detalle">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" style="padding: 40px; text-align: center; color: #999;">
                            <i class="bi bi-inbox" style="font-size: 48px; display: block; margin-bottom: 10px;"></i>
                            No se encontraron ventas con los filtros seleccionados
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php 