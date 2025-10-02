<?php 
include '../template/header.php'; 
require_once '../conexion.php';

// --- VERIFICAR SI HAY UNA CAJA ABIERTA ---
$stmt = $pdo->prepare("
    SELECT c.id_corte, cj.numero_caja, cj.activa
    FROM cortes_caja c
    LEFT JOIN cajas cj ON c.id_caja = cj.id_caja
    WHERE c.estado = 'Abierto' 
    LIMIT 1
");
$stmt->execute();
$corte_activo = $stmt->fetch(PDO::FETCH_ASSOC);

// Verificar si hay cajas activas en el sistema
$stmt_cajas_activas = $pdo->query("SELECT COUNT(*) as total FROM cajas WHERE activa = 1");
$cajas_activas = $stmt_cajas_activas->fetch()['total'];

if (!$corte_activo) {
    // No hay corte abierto
    echo '<div class="card">';
    echo '<div class="content-header">';
    echo '<h1><i class="fas fa-exclamation-triangle"></i> No se pueden registrar ventas</h1>';
    echo '</div>';
    
    if ($cajas_activas == 0) {
        // No hay cajas activas
        echo '<div style="background: #f8d7da; border-left: 4px solid #dc3545; padding: 20px; border-radius: 8px; margin-bottom: 20px;">';
        echo '<h2 style="margin-top: 0; color: #721c24;"><i class="fas fa-times-circle"></i> No hay cajas activas</h2>';
        echo '<p style="color: #721c24; font-size: 16px;">Para poder registrar ventas, primero debes:</p>';
        echo '<ol style="color: #721c24; font-size: 15px; line-height: 1.8;">';
        echo '<li><strong>Activar una caja</strong> desde el módulo de Administrar Cajas</li>';
        echo '<li><strong>Abrir un corte de caja</strong> para iniciar las operaciones del día</li>';
        echo '</ol>';
        echo '<div style="margin-top: 20px;">';
        echo '<a href="../cajas/index.php" class="btn btn-warning" style="background: #ffc107; margin-right: 10px;">';
        echo '<i class="fas fa-box"></i> Ir a Administrar Cajas';
        echo '</a>';
        echo '</div>';
        echo '</div>';
    } else {
        // Hay cajas activas pero no hay corte abierto
        echo '<div style="background: #fff3cd; border-left: 4px solid #ffc107; padding: 20px; border-radius: 8px; margin-bottom: 20px;">';
        echo '<h2 style="margin-top: 0; color: #856404;"><i class="fas fa-cash-register"></i> No hay corte de caja abierto</h2>';
        echo '<p style="color: #856404; font-size: 16px;">Tienes cajas activas, pero no has abierto un corte de caja para el día.</p>';
        echo '<p style="color: #856404; font-size: 15px;">Debes <strong>abrir una caja</strong> antes de poder registrar ventas.</p>';
        echo '<div style="margin-top: 20px;">';
        echo '<a href="../cortes/index.php" class="btn btn-success">';
        echo '<i class="fas fa-unlock"></i> Ir a Abrir Caja';
        echo '</a>';
        echo '</div>';
        echo '</div>';
    }
    
    echo '</div>';
    include '../template/footer.php';
    exit();
}

// Si la caja del corte activo está inactiva (por si acaso)
if ($corte_activo['activa'] == 0) {
    echo '<div class="card">';
    echo '<div class="content-header">';
    echo '<h1><i class="fas fa-exclamation-triangle"></i> Caja Inactiva</h1>';
    echo '</div>';
    echo '<div style="background: #f8d7da; border-left: 4px solid #dc3545; padding: 20px; border-radius: 8px;">';
    echo '<p style="color: #721c24; font-size: 16px;">La caja asociada al corte actual está inactiva.</p>';
    echo '<p style="color: #721c24;">Por favor, cierra el corte actual y abre uno nuevo con una caja activa.</p>';
    echo '<a href="../cortes/index.php" class="btn btn-warning" style="background: #ffc107;">';
    echo '<i class="fas fa-cash-register"></i> Ir a Cortes de Caja';
    echo '</a>';
    echo '</div>';
    echo '</div>';
    include '../template/footer.php';
    exit();
}

// Si llegamos aquí, todo está bien - hay corte abierto y la caja está activa
$id_corte_activo = $corte_activo['id_corte'];

// Obtener datos para los formularios
$clientes = $pdo->query("SELECT id_cliente, nombre, apellido FROM clientes ORDER BY nombre")->fetchAll(PDO::FETCH_ASSOC);
$productos = $pdo->query("SELECT id_producto, nombre, precio_venta, stock FROM productos WHERE activo = 1 AND stock > 0 ORDER BY nombre")->fetchAll(PDO::FETCH_ASSOC);

?>

<div class="card">
    <div class="content-header">
        <h1><i class="fas fa-plus-circle"></i> Registrar Nueva Venta</h1>
        <p style="margin: 0; color: #666;">
            Corte activo: #<?= $id_corte_activo ?> - Caja: <?= htmlspecialchars($corte_activo['numero_caja']) ?>
        </p>
    </div>
    
    <form action="guardar_venta.php" method="POST">

        <label for="id_cliente"><i class="fas fa-user"></i> Cliente:</label>
        <select name="id_cliente" id="id_cliente" required>
            <option value="">-- Seleccione un cliente --</option>
            <?php foreach ($clientes as $cliente): ?>
                <option value="<?= $cliente['id_cliente'] ?>">
                    <?= htmlspecialchars($cliente['nombre']) . ' ' . htmlspecialchars($cliente['apellido']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <hr style="margin: 20px 0; border-color: #eee;">
        <h3><i class="fas fa-box"></i> Productos</h3>

        <?php for ($i = 0; $i < 5; $i++): ?>
        <div style="background: #f9f9f9; padding: 15px; border-radius: 8px; margin-bottom: 15px;">
            <label><b>Producto <?= $i + 1 ?>:</b></label>
            <select name="productos[<?= $i ?>][id]">
                <option value="">-- Ninguno --</option>
                <?php foreach ($productos as $producto): ?>
                    <option value="<?= $producto['id_producto'] ?>">
                        <?= htmlspecialchars($producto['nombre']) . " ($" . number_format($producto['precio_venta'], 2) . ") - Stock: " . $producto['stock'] ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <label><b>Cantidad:</b></label>
            <input type="number" name="productos[<?= $i ?>][cantidad]" min="0" value="0">
        </div>
        <?php endfor; ?>

        <hr style="margin: 20px 0; border-color: #eee;">

        <label for="metodo_pago"><i class="fas fa-credit-card"></i> Método de Pago:</label>
        <select name="metodo_pago" id="metodo_pago" required>
            <option value="Efectivo">Efectivo</option>
            <option value="Tarjeta de Crédito">Tarjeta de Crédito</option>
            <option value="Transferencia">Transferencia</option>
        </select>

        <br><br>
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-save"></i> Finalizar Venta
        </button>
        <a href="index.php" class="btn btn-secondary" style="background: #6c757d; margin-left: 10px;">
            <i class="fas fa-times"></i> Cancelar
        </a>
    </form>
</div>

<?php include '../template/footer.php'; ?>