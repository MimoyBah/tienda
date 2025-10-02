<?php
session_start();
require_once '../conexion.php';

// Verificar si ya hay un corte abierto
$stmt = $pdo->query("SELECT id_corte FROM cortes_caja WHERE estado = 'Abierto' LIMIT 1");
$corte_existente = $stmt->fetch();

if ($corte_existente) {
    $_SESSION['mensaje'] = "Ya existe una caja abierta. Debes cerrarla antes de abrir una nueva.";
    $_SESSION['tipo_alerta'] = 'warning';
    header("Location: index.php");
    exit();
}

// Si es POST, procesar la apertura
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $id_caja = $_POST['id_caja'];
        $monto_inicial = $_POST['monto_inicial'];
        
        // Verificar que la caja seleccionada esté activa
        $stmt_caja_check = $pdo->prepare("SELECT activa FROM cajas WHERE id_caja = ?");
        $stmt_caja_check->execute([$id_caja]);
        $caja_seleccionada = $stmt_caja_check->fetch();
        
        if (!$caja_seleccionada || $caja_seleccionada['activa'] != 1) {
            throw new Exception("La caja seleccionada está inactiva. Por favor actívala primero desde el módulo de Cajas.");
        }
        
        // Obtener el primer empleado activo
        $stmt_emp = $pdo->query("SELECT id_empleado FROM empleados WHERE activo = 1 ORDER BY id_empleado ASC LIMIT 1");
        $empleado = $stmt_emp->fetch();
        
        if (!$empleado) {
            throw new Exception("No hay empleados activos en el sistema.");
        }
        
        // Insertar el nuevo corte
        $sql = "INSERT INTO cortes_caja (id_empleado, id_caja, fecha_apertura, monto_inicial, estado) 
                VALUES (?, ?, NOW(), ?, 'Abierto')";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$empleado['id_empleado'], $id_caja, $monto_inicial]);
        
        $_SESSION['mensaje'] = "Caja abierta exitosamente. Puedes comenzar a registrar ventas.";
        $_SESSION['tipo_alerta'] = 'success';
        
        header("Location: index.php");
        exit();
        
    } catch (Exception $e) {
        $_SESSION['mensaje'] = "Error al abrir la caja: " . $e->getMessage();
        $_SESSION['tipo_alerta'] = 'danger';
    }
}

// Obtener las cajas disponibles
$cajas = $pdo->query("SELECT id_caja, numero_caja, ubicacion FROM cajas WHERE activa = 1 ORDER BY numero_caja")->fetchAll(PDO::FETCH_ASSOC);

include '../template/header.php';
?>

<div class="card">
    <div class="content-header">
        <h1><i class="fas fa-unlock"></i> Abrir Caja</h1>
        <p style="margin: 0; color: #666;">Inicia un nuevo corte de caja para el día</p>
    </div>

    <?php if (isset($_SESSION['mensaje'])): ?>
    <div class="alert alert-<?= $_SESSION['tipo_alerta'] ?? 'info' ?>" style="padding: 15px; border-radius: 8px; margin-bottom: 20px;">
        <?= $_SESSION['mensaje'] ?>
    </div>
    <?php unset($_SESSION['mensaje'], $_SESSION['tipo_alerta']); endif; ?>

    <form action="abrir_corte.php" method="POST">
        
        <label for="id_caja"><i class="fas fa-cash-register"></i> Seleccionar Caja:</label>
        <select name="id_caja" id="id_caja" required>
            <option value="">-- Seleccione una caja --</option>
            <?php foreach ($cajas as $caja): ?>
                <option value="<?= $caja['id_caja'] ?>">
                    <?= htmlspecialchars($caja['numero_caja']) ?>
                    <?= $caja['ubicacion'] ? ' - ' . htmlspecialchars($caja['ubicacion']) : '' ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="monto_inicial"><i class="fas fa-money-bill-wave"></i> Monto Inicial:</label>
        <input type="number" name="monto_inicial" id="monto_inicial" step="0.01" min="0" value="0.00" required>
        <small style="color: #666;">Dinero en efectivo con el que inicia la caja</small>

        <br><br>
        <button type="submit" class="btn btn-success">
            <i class="fas fa-unlock"></i> Abrir Caja
        </button>
        <a href="index.php" class="btn btn-secondary" style="background: #6c757d; margin-left: 10px;">
            <i class="fas fa-times"></i> Cancelar
        </a>
    </form>
</div>

<?php include '../template/footer.php'; ?>