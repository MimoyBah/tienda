<?php 
include '../template/header.php'; 
require_once '../conexion.php';

// Verificar que se recibió un ID de venta
if (!isset($_GET['id']) || empty($_GET['id'])) {
    $_SESSION['mensaje'] = "ID de venta no válido.";
    $_SESSION['tipo_alerta'] = 'danger';
    header("Location: index.php");
    exit();
}

$id_venta = $_GET['id'];

// Obtener datos de la venta
$sqlVenta = "SELECT 
    v.*,
    CONCAT(c.nombre, ' ', c.apellido) as cliente,
    c.email as cliente_email,
    c.telefono as cliente_telefono,
    CONCAT(e.nombre, ' ', e.apellido) as empleado
FROM ventas v
LEFT JOIN clientes c ON v.id_cliente = c.id_cliente
LEFT JOIN empleados e ON v.id_empleado = e.id_empleado
WHERE v.id_venta = ?";

$stmtVenta = $pdo->prepare($sqlVenta);
$stmtVenta->execute([$id_venta]);
$venta = $stmtVenta->fetch();

if (!$venta) {
    $_SESSION['mensaje'] = "Venta no encontrada.";
    $_SESSION['tipo_alerta'] = 'danger';
    header("Location: index.php");
    exit();
}

// Obtener productos de la venta
$sqlDetalle = "SELECT 
    dv.*,
    p.nombre as producto_nombre,
    p.sku
FROM detalle_ventas dv
JOIN productos p ON dv.id_producto = p.id_producto
WHERE dv.id_venta = ?";

$stmtDetalle = $pdo->prepare($sqlDetalle);
$stmtDetalle->execute([$id_venta]);
$productos = $stmtDetalle->fetchAll();
?>

<style>
    .invoice-container {
        max-width: 900px;
        margin: 0 auto;
        background: white;
        padding: 40px;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    .invoice-header {
        display: flex;
        justify-content: space-between;
        align-items: start;
        margin-bottom: 40px;
        padding-bottom: 20px;
        border-bottom: 3px solid #667eea;
    }
    .invoice-header .company {
        flex: 1;
    }
    .invoice-header .company h1 {
        margin: 0 0 5px 0;
        color: #667eea;
        font-size: 32px;
    }
    .invoice-header .invoice-info {
        text-align: right;
    }
    .invoice-header .invoice-info h2 {
        margin: 0 0 10px 0;
        color: #333;
        font-size: 24px;
    }
    .invoice-header .invoice-info .invoice-number {
        font-size: 18px;
        color: #666;
        margin-bottom: 5px;
    }
    .invoice-details {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 30px;
        margin-bottom: 30px;
    }
    .detail-section {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 8px;
    }
    .detail-section h3 {
        margin: 0 0 15px 0;
        color: #333;
        font-size: 16px;
        border-bottom: 2px solid #dee2e6;
        padding-bottom: 10px;
    }
    .detail-section p {
        margin: 8px 0;
        color: #666;
    }
    .detail-section p strong {
        color: #333;
        display: inline-block;
        min-width: 120px;
    }
    .products-table {
        width: 100%;
        border-collapse: collapse;
        margin: 30px 0;
    }
    .products-table thead {
        background: #667eea;
        color: white;
    }
    .products-table th {
        padding: 15px;
        text-align: left;
        font-weight: 600;
    }
    .products-table td {
        padding: 15px;
        border-bottom: 1px solid #e0e0e0;
    }
    .products-table tbody tr:hover {
        background: #f8f9fa;
    }
    .products-table .text-right {
        text-align: right;
    }
    .totals-section {
        margin-top: 30px;
        display: flex;
        justify-content: flex-end;
    }
    .totals-box {
        width: 300px;
        background: #f8f9fa;
        padding: 20px;
        border-radius: 8px;
    }
    .totals-box .total-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 10px;
        padding-bottom: 10px;
    }
    .totals-box .total-row.final {
        border-top: 2px solid #667eea;
        padding-top: 15px;
        margin-top: 15px;
        font-size: 20px;
        font-weight: bold;
        color: #667eea;
    }
    .action-buttons {
        display: flex;
        gap: 15px;
        margin-top: 30px;
        padding-top: 30px;
        border-top: 2px solid #e0e0e0;
    }
    .badge-estado {
        padding: 6px 15px;
        border-radius: 20px;
        font-size: 14px;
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
    .badge-cancelada {
        background: #f8d7da;
        color: #721c24;
    }
    @media print {
        .action-buttons, .sidebar, header {
            display: none !important;
        }
        .invoice-container {
            box-shadow: none;
            padding: 20px;
        }
    }
</style>

<div class="invoice-container">
    <!-- Encabezado -->
    <div class="invoice-header">
        <div class="company">
            <h1><i class="bi bi-shop"></i> Mi Tienda</h1>
            <p style="margin: 0; color: #666;">Sistema de Gestión de Ventas</p>
        </div>
        <div class="invoice-info">
            <h2>VENTA</h2>
            <div class="invoice-number">#<?= str_pad($venta['id_venta'], 6, '0', STR_PAD_LEFT) ?></div>
            <div style="margin-top: 10px;">
                <span class="badge-estado badge-<?= strtolower($venta['estado']) ?>">
                    <?= htmlspecialchars($venta['estado']) ?>
                </span>
            </div>
        </div>
    </div>

    <!-- Detalles de venta y cliente -->
    <div class="invoice-details">
        <div class="detail-section">
            <h3><i class="bi bi-person-fill"></i> Información del Cliente</h3>
            <p><strong>Nombre:</strong> <?= htmlspecialchars($venta['cliente']) ?></p>
            <?php if ($venta['cliente_email']): ?>
            <p><strong>Email:</strong> <?= htmlspecialchars($venta['cliente_email']) ?></p>
            <?php endif; ?>
            <?php if ($venta['cliente_telefono']): ?>
            <p><strong>Teléfono:</strong> <?= htmlspecialchars($venta['cliente_telefono']) ?></p>
            <?php endif; ?>
        </div>

        <div class="detail-section">
            <h3><i class="bi bi-calendar-check"></i> Detalles de la Venta</h3>
            <p><strong>Fecha:</strong> <?= date('d/m/Y H:i', strtotime($venta['fecha_venta'])) ?></p>
            <p><strong>Método de Pago:</strong> <?= htmlspecialchars($venta['metodo_pago']) ?></p>
            <p><strong>Atendido por:</strong> <?= htmlspecialchars($venta['empleado']) ?></p>
        </div>
    </div>

    <!-- Tabla de productos -->
    <table class="products-table">
        <thead>
            <tr>
                <th>SKU</th>
                <th>Producto</th>
                <th class="text-right">Cantidad</th>
                <th class="text-right">Precio Unit.</th>
                <th class="text-right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $subtotalGeneral = 0;
            foreach ($productos as $prod): 
                $subtotal = $prod['cantidad'] * $prod['precio_unitario'];
                $subtotalGeneral += $subtotal;
            ?>
            <tr>
                <td><code><?= htmlspecialchars($prod['sku']) ?></code></td>
                <td><strong><?= htmlspecialchars($prod['producto_nombre']) ?></strong></td>
                <td class="text-right"><?= $prod['cantidad'] ?></td>
                <td class="text-right">$<?= number_format($prod['precio_unitario'], 2) ?></td>
                <td class="text-right"><strong>$<?= number_format($subtotal, 2) ?></strong></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- Totales -->
    <div class="totals-section">
        <div class="totals-box">
            <div class="total-row">
                <span>Subtotal:</span>
                <span>$<?= number_format($venta['subtotal'] ?? $subtotalGeneral, 2) ?></span>
            </div>
            <?php if (isset($venta['impuestos']) && $venta['impuestos'] > 0): ?>
            <div class="total-row">
                <span>Impuestos:</span>
                <span>$<?= number_format($venta['impuestos'], 2) ?></span>
            </div>
            <?php endif; ?>
            <?php if (isset($venta['descuento']) && $venta['descuento'] > 0): ?>
            <div class="total-row">
                <span>Descuento:</span>
                <span>-$<?= number_format($venta['descuento'], 2) ?></span>
            </div>
            <?php endif; ?>
            <div class="total-row final">
                <span>TOTAL:</span>
                <span>$<?= number_format($venta['total'], 2) ?></span>
            </div>
        </div>
    </div>

    <!-- Botones de acción -->
    <div class="action-buttons">
        <a href="index.php" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Volver
        </a>
        <button onclick="window.print()" class="btn btn-primary">
            <i class="bi bi-printer"></i> Imprimir
        </button>
        <a href="index.php" class="btn btn-primary">
            <i class="bi bi-file-earmark-pdf"></i> Descargar PDF
        </a>
    </div>
</div>

<?php include '../template/footer.php'; ?>