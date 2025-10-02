<?php
session_start();
require_once '../conexion.php';

// Verificar que se recibió un ID de corte
if (!isset($_GET['id'])) {
    $_SESSION['mensaje'] = "No se especificó el corte a cerrar.";
    $_SESSION['tipo_alerta'] = 'danger';
    header("Location: index.php");
    exit();
}

$id_corte = $_GET['id'];

// Obtener información del corte
$stmt = $pdo->prepare("
    SELECT c.*, e.nombre as empleado_nombre, e.apellido as empleado_apellido,
           cj.numero_caja, cj.ubicacion
    FROM cortes_caja c
    LEFT JOIN empleados e ON c.id_empleado = e.id_empleado
    LEFT JOIN cajas cj ON c.id_caja = cj.id_caja
    WHERE c.id_corte = ? AND c.estado = 'Abierto'
");
$stmt->execute([$id_corte]);
$corte = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$corte) {
    $_SESSION['mensaje'] = "El corte no existe o ya está cerrado.";
    $_SESSION['tipo_alerta'] = 'warning';
    header("Location: index.php");
    exit();
}

// Calcular ventas del corte
$stmt_ventas = $pdo->prepare("
    SELECT COUNT(*) as cantidad, COALESCE(SUM(total), 0) as total
    FROM ventas
    WHERE id_corte = ?
");
$stmt_ventas->execute([$id_corte]);
$ventas = $stmt_ventas->fetch(PDO::FETCH_ASSOC);

$monto_esperado = $corte['monto_inicial'] + $ventas['total'];

// Si es POST, procesar el cierre
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $monto_final_real = $_POST['monto_final_real'];
        $diferencia = $monto_final_real - $monto_esperado;
        
        // Actualizar el corte
        $sql = "UPDATE cortes_caja 
                SET fecha_cierre = NOW(), 
                    monto_final_esperado = ?,
                    monto_final_real = ?,
                    diferencia = ?,
                    estado = 'Cerrado'
                WHERE id_corte = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$monto_esperado, $monto_final_real, $diferencia, $id_corte]);
        
        $_SESSION['mensaje'] = "Caja cerrada exitosamente. Diferencia: $" . number_format($diferencia, 2);
        $_SESSION['tipo_alerta'] = $diferencia >= 0 ? 'success' : 'warning';
        
        header("Location: index.php");
        exit();
        
    } catch (Exception $e) {
        $_SESSION['mensaje'] = "Error al cerrar la caja: " . $e->getMessage();
        $_SESSION['tipo_alerta'] = 'danger';
    }
}

include '../template/header.php';
?>

<style>
.info-box {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 8px;
    margin-bottom: 20px;
}
.info-row {
    display: flex;
    justify-content: space-between;
    padding: 10px 0;
    border-bottom: 1px solid #dee2e6;
}
.info-row:last-child {
    border-bottom: none;
}
.info-label {
    font-weight: 600;
    color: #495057;
}
.info-value {
    color: #212529;
}
.highlight-box {
    background: #fff3cd;
    border-left: 4px solid #ffc107;
    padding: 15px;
    border-radius: 4px;
    margin: 20px 0;
}
</style>

<div class="card">
    <div class="content-header">
        <h1><i class="fas fa-lock"></i> Cerrar Caja</h1>
        <p style="margin: 0; color: #666;">Cierra el corte de caja y registra el arqueo</p>
    </div>

    <?php if (isset($_SESSION['mensaje'])): ?>
    <div class="alert alert-<?= $_SESSION['tipo_alerta'] ?? 'info' ?>" style="padding: 15px; border-radius: 8px; margin-bottom: 20px;">
        <?= $_SESSION['mensaje'] ?>
    </div>
    <?php unset($_SESSION['mensaje'], $_SESSION['tipo_alerta']); endif; ?>

    <div class="info-box">
        <h3 style="margin-top: 0;"><i class="fas fa-info-circle"></i> Información del Corte</h3>
        
        <div class="info-row">
            <span class="info-label">ID Corte:</span>
            <span class="info-value">#<?= $corte['id_corte'] ?></span>
        </div>
        
        <div class="info-row">
            <span class="info-label">Caja:</span>
            <span class="info-value">
                <?= htmlspecialchars($corte['numero_caja'] ?? 'N/A') ?>
                <?php if ($corte['ubicacion']): ?>
                    - <?= htmlspecialchars($corte['ubicacion']) ?>
                <?php endif; ?>
            </span>
        </div>
        
        <div class="info-row">
            <span class="info-label">Empleado:</span>
            <span class="info-value"><?= htmlspecialchars($corte['empleado_nombre'] . ' ' . $corte['empleado_apellido']) ?></span>
        </div>
        
        <div class="info-row">
            <span class="info-label">Fecha de Apertura:</span>
            <span class="info-value"><?= date('d/m/Y H:i', strtotime($corte['fecha_apertura'])) ?></span>
        </div>
        
        <div class="info-row">
            <span class="info-label">Monto Inicial:</span>
            <span class="info-value">$<?= number_format($corte['monto_inicial'], 2) ?></span>
        </div>
        
        <div class="info-row">
            <span class="info-label">Ventas Realizadas:</span>
            <span class="info-value"><?= $ventas['cantidad'] ?> ventas</span>
        </div>
        
        <div class="info-row">
            <span class="info-label">Total Ventas:</span>
            <span class="info-value" style="color: #28a745; font-weight: bold;">
                $<?= number_format($ventas['total'], 2) ?>
            </span>
        </div>
        
        <div class="info-row" style="background: #e7f3ff; margin: 10px -20px -20px -20px; padding: 15px 20px;">
            <span class="info-label" style="font-size: 18px;">Monto Esperado en Caja:</span>
            <span class="info-value" style="font-size: 24px; color: #007bff; font-weight: bold;">
                $<?= number_format($monto_esperado, 2) ?>
            </span>
        </div>
    </div>

    <div class="highlight-box">
        <strong><i class="fas fa-exclamation-circle"></i> Importante:</strong>
        Cuenta el dinero físico en la caja y registra el monto real antes de cerrar.
    </div>

    <form action="cerrar_corte.php?id=<?= $id_corte ?>" method="POST">
        
        <label for="monto_final_real"><i class="fas fa-money-bill-wave"></i> Monto Real en Caja:</label>
        <input type="number" name="monto_final_real" id="monto_final_real" step="0.01" min="0" required 
               value="<?= number_format($monto_esperado, 2, '.', '') ?>" 
               style="font-size: 18px; padding: 12px;">
        <small style="color: #666;">
            Ingresa el dinero total que hay físicamente en la caja (efectivo)
        </small>

        <div id="diferencia_preview" style="margin-top: 20px; padding: 15px; border-radius: 8px; display: none;"></div>

        <br><br>
        <button type="submit" class="btn btn-danger">
            <i class="fas fa-lock"></i> Cerrar Caja
        </button>
        <a href="index.php" class="btn btn-secondary" style="background: #6c757d; margin-left: 10px;">
            <i class="fas fa-times"></i> Cancelar
        </a>
    </form>
</div>

<script>
// Calcular diferencia en tiempo real
document.getElementById('monto_final_real').addEventListener('input', function() {
    const montoReal = parseFloat(this.value) || 0;
    const montoEsperado = <?= $monto_esperado ?>;
    const diferencia = montoReal - montoEsperado;
    
    const previewDiv = document.getElementById('diferencia_preview');
    previewDiv.style.display = 'block';
    
    if (diferencia > 0) {
        previewDiv.style.background = '#d4edda';
        previewDiv.style.border = '2px solid #28a745';
        previewDiv.innerHTML = '<strong style="color: #155724;">✓ Sobrante: $' + diferencia.toFixed(2) + '</strong>';
    } else if (diferencia < 0) {
        previewDiv.style.background = '#f8d7da';
        previewDiv.style.border = '2px solid #dc3545';
        previewDiv.innerHTML = '<strong style="color: #721c24;">✗ Faltante: $' + Math.abs(diferencia).toFixed(2) + '</strong>';
    } else {
        previewDiv.style.background = '#d1ecf1';
        previewDiv.style.border = '2px solid #17a2b8';
        previewDiv.innerHTML = '<strong style="color: #0c5460;">✓ Caja Cuadrada (sin diferencias)</strong>';
    }
});
</script>

<?php include '../template/footer.php'; ?>