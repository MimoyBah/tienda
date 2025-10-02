<?php 
// PRIMERO incluimos el header, que contiene la conexión a la base de datos
include 'template/header.php'; 

// --- AHORA QUE $pdo EXISTE, EJECUTAMOS LAS CONSULTAS ---

// Obtener estadísticas generales
$statsHoy = $pdo->query("
    SELECT 
        COUNT(*) as ventas_hoy,
        COALESCE(SUM(total), 0) as total_hoy
    FROM ventas 
    WHERE DATE(fecha_venta) = CURDATE()
")->fetch();

$statsMes = $pdo->query("
    SELECT 
        COUNT(*) as ventas_mes,
        COALESCE(SUM(total), 0) as total_mes
    FROM ventas 
    WHERE MONTH(fecha_venta) = MONTH(CURDATE()) 
    AND YEAR(fecha_venta) = YEAR(CURDATE())
")->fetch();

$totalProductos = $pdo->query("SELECT COUNT(*) as total FROM productos WHERE activo = 1")->fetch()['total'];
$totalClientes = $pdo->query("SELECT COUNT(*) as total FROM clientes")->fetch()['total'];
$totalEmpleados = $pdo->query("SELECT COUNT(*) as total FROM empleados WHERE activo = 1")->fetch()['total'];

// Productos con stock bajo (menos de 10 unidades)
$productosStockBajo = $pdo->query("
    SELECT nombre, stock 
    FROM productos 
    WHERE stock < 10 AND stock > 0 AND activo = 1
    ORDER BY stock ASC
    LIMIT 5
")->fetchAll();

// Últimas 5 ventas
$ultimasVentas = $pdo->query("
    SELECT 
        v.id_venta,
        v.fecha_venta,
        v.total,
        CONCAT(c.nombre, ' ', c.apellido) as cliente,
        v.estado
    FROM ventas v
    LEFT JOIN clientes c ON v.id_cliente = c.id_cliente
    ORDER BY v.fecha_venta DESC
    LIMIT 5
")->fetchAll();

// Top 5 productos más vendidos del mes
$topProductos = $pdo->query("
    SELECT 
        p.nombre,
        SUM(dv.cantidad) as cantidad_vendida,
        SUM(dv.cantidad * dv.precio_unitario) as total_ventas
    FROM detalle_ventas dv
    JOIN productos p ON dv.id_producto = p.id_producto
    JOIN ventas v ON dv.id_venta = v.id_venta
    WHERE MONTH(v.fecha_venta) = MONTH(CURDATE()) 
    AND YEAR(v.fecha_venta) = YEAR(CURDATE())
    GROUP BY p.id_producto, p.nombre
    ORDER BY cantidad_vendida DESC
    LIMIT 5
")->fetchAll();
?>

<style>
    .dashboard-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }
    .dashboard-card {
        background: white;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        transition: transform 0.3s, box-shadow 0.3s;
    }
    .dashboard-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
    .dashboard-card .icon {
        font-size: 40px;
        margin-bottom: 10px;
        display: block;
    }
    .dashboard-card.blue { border-left: 4px solid #2196F3; }
    .dashboard-card.blue .icon { color: #2196F3; }
    
    .dashboard-card.green { border-left: 4px solid #4CAF50; }
    .dashboard-card.green .icon { color: #4CAF50; }
    
    .dashboard-card.orange { border-left: 4px solid #FF9800; }
    .dashboard-card.orange .icon { color: #FF9800; }
    
    .dashboard-card.purple { border-left: 4px solid #9C27B0; }
    .dashboard-card.purple .icon { color: #9C27B0; }
    
    .dashboard-card.red { border-left: 4px solid #f44336; }
    .dashboard-card.red .icon { color: #f44336; }
    
    .dashboard-card h3 {
        margin: 0 0 5px 0;
        font-size: 14px;
        color: #666;
        text-transform: uppercase;
        font-weight: 500;
    }
    .dashboard-card .value {
        font-size: 32px;
        font-weight: bold;
        margin: 0;
        color: #333;
    }
    .content-section {
        background: white;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        margin-bottom: 20px;
    }
    .content-section h2 {
        margin: 0 0 20px 0;
        font-size: 20px;
        color: #333;
        border-bottom: 2px solid #f0f0f0;
        padding-bottom: 10px;
    }
    .table-simple {
        width: 100%;
        border-collapse: collapse;
    }
    .table-simple th {
        background: #f8f9fa;
        padding: 12px;
        text-align: left;
        font-weight: 600;
        color: #666;
        border-bottom: 2px solid #dee2e6;
    }
    .table-simple td {
        padding: 12px;
        border-bottom: 1px solid #f0f0f0;
    }
    .table-simple tr:hover {
        background: #f8f9fa;
    }
    .badge-status {
        padding: 4px 12px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 600;
    }
    .badge-completada {
        background: #d4edda;
        color: #155724;
    }
    .badge-pendiente {
        background: #fff3cd;
        color: #856404;
    }
    .alert-warning-custom {
        background: #fff3cd;
        border-left: 4px solid #ffc107;
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 20px;
    }
    .two-column {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }
    @media (max-width: 968px) {
        .two-column {
            grid-template-columns: 1fr;
        }
    }
    .product-ranking {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 15px;
        padding: 10px;
        background: #f8f9fa;
        border-radius: 8px;
    }
    .product-ranking .rank {
        font-size: 24px;
        font-weight: bold;
        color: #667eea;
        min-width: 40px;
    }
    .product-ranking .info {
        flex: 1;
    }
    .product-ranking .info strong {
        display: block;
        color: #333;
    }
    .product-ranking .info small {
        color: #666;
    }
    .btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 20px;
        background: #667eea;
        color: white;
        text-decoration: none;
        border-radius: 6px;
        font-weight: 500;
        transition: background 0.3s;
    }
    .btn:hover {
        background: #5a6fd8;
        color: white;
    }
</style>

<div class="card">
    <div class="content-header">
        <h1><i class="fas fa-tachometer-alt"></i> Dashboard</h1>
        <p style="margin: 0; color: #666;">Resumen general del sistema</p>
    </div>

    <!-- Alertas de stock bajo -->
    <?php if (count($productosStockBajo) > 0): ?>
    <div class="alert-warning-custom">
        <strong><i class="fas fa-exclamation-triangle"></i> Productos con stock bajo:</strong>
        <?php foreach ($productosStockBajo as $prod): ?>
            <span style="margin-left: 10px;">
                <strong><?= htmlspecialchars($prod['nombre']) ?></strong> (<?= $prod['stock'] ?> unidades)
            </span>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <!-- Tarjetas de estadísticas -->
    <div class="dashboard-grid">
        <div class="dashboard-card blue">
            <i class="fas fa-shopping-cart icon"></i>
            <h3>Ventas Hoy</h3>
            <p class="value"><?= $statsHoy['ventas_hoy'] ?></p>
            <small>$<?= number_format($statsHoy['total_hoy'], 2) ?></small>
        </div>

        <div class="dashboard-card green">
            <i class="fas fa-calendar-alt icon"></i>
            <h3>Ventas este Mes</h3>
            <p class="value"><?= $statsMes['ventas_mes'] ?></p>
            <small>$<?= number_format($statsMes['total_mes'], 2) ?></small>
        </div>

        <div class="dashboard-card orange">
            <i class="fas fa-box-open icon"></i>
            <h3>Productos Activos</h3>
            <p class="value"><?= $totalProductos ?></p>
        </div>

        <div class="dashboard-card purple">
            <i class="fas fa-users icon"></i>
            <h3>Clientes</h3>
            <p class="value"><?= $totalClientes ?></p>
        </div>

        <div class="dashboard-card red">
            <i class="fas fa-user-tie icon"></i>
            <h3>Empleados Activos</h3>
            <p class="value"><?= $totalEmpleados ?></p>
        </div>
    </div>

    <!-- Dos columnas -->
    <div class="two-column">
        <!-- Últimas ventas -->
        <div class="content-section">
            <h2><i class="fas fa-clock"></i> Últimas Ventas</h2>
            <?php if (count($ultimasVentas) > 0): ?>
            <table class="table-simple">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Cliente</th>
                        <th>Total</th>
                        <th>Fecha</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($ultimasVentas as $venta): ?>
                    <tr>
                        <td><strong>#<?= $venta['id_venta'] ?></strong></td>
                        <td><?= htmlspecialchars($venta['cliente'] ?? 'Cliente no registrado') ?></td>
                        <td><strong>$<?= number_format($venta['total'], 2) ?></strong></td>
                        <td><?= date('d/m/Y H:i', strtotime($venta['fecha_venta'])) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <a href="ventas/index.php" style="display: inline-block; margin-top: 10px; color: #667eea;">Ver todas las ventas →</a>
            <?php else: ?>
            <p style="color: #999; text-align: center; padding: 20px;">No hay ventas registradas</p>
            <?php endif; ?>
        </div>

        <!-- Top productos -->
        <div class="content-section">
            <h2><i class="fas fa-trophy"></i> Top 5 Productos del Mes</h2>
            <?php if (count($topProductos) > 0): ?>
                <?php $rank = 1; foreach ($topProductos as $prod): ?>
                <div class="product-ranking">
                    <div class="rank">#<?= $rank++ ?></div>
                    <div class="info">
                        <strong><?= htmlspecialchars($prod['nombre']) ?></strong>
                        <small><?= $prod['cantidad_vendida'] ?> unidades vendidas - $<?= number_format($prod['total_ventas'], 2) ?></small>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
            <p style="color: #999; text-align: center; padding: 20px;">No hay datos de ventas este mes</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Accesos rápidos -->
    <div class="content-section">
        <h2><i class="fas fa-bolt"></i> Accesos Rápidos</h2>
        <div style="display: flex; gap: 15px; flex-wrap: wrap;">
            <a href="ventas/nueva_venta.php" class="btn">
                <i class="fas fa-plus-circle"></i> Nueva Venta
            </a>
            <a href="productos/agregar.php" class="btn">
                <i class="fas fa-box"></i> Agregar Producto
            </a>
            <a href="clientes/agregar.php" class="btn">
                <i class="fas fa-user-plus"></i> Nuevo Cliente
            </a>
        </div>
    </div>
</div>

<?php include 'template/footer.php'; ?>