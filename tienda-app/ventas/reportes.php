<?php 
include '../template/header.php'; 
require_once '../conexion.php';

// Obtener mes y año actual o seleccionado
$mes = isset($_GET['mes']) ? (int)$_GET['mes'] : date('n');
$anio = isset($_GET['anio']) ? (int)$_GET['anio'] : date('Y');

// Validar mes y año
if ($mes < 1 || $mes > 12) $mes = date('n');
if ($anio < 2020 || $anio > 2030) $anio = date('Y');

// Obtener ventas por día del mes seleccionado
$sql = "SELECT 
    DATE(fecha_venta) as fecha,
    COUNT(*) as total_ventas,
    SUM(total) as monto_total,
    COUNT(DISTINCT id_cliente) as clientes_unicos
FROM ventas 
WHERE MONTH(fecha_venta) = ? AND YEAR(fecha_venta) = ?
GROUP BY DATE(fecha_venta)";

$stmt = $pdo->prepare($sql);
$stmt->execute([$mes, $anio]);
$ventasPorDia = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Crear array asociativo para búsqueda rápida
$ventasData = [];
foreach ($ventasPorDia as $venta) {
    $ventasData[$venta['fecha']] = $venta;
}

// Calcular día con más ventas y menos ventas
$maxVentas = 0;
$minVentas = PHP_INT_MAX;
$diaMaxVentas = null;
$diaMinVentas = null;

foreach ($ventasData as $fecha => $data) {
    if ($data['total_ventas'] > $maxVentas) {
        $maxVentas = $data['total_ventas'];
        $diaMaxVentas = $fecha;
    }
    if ($data['total_ventas'] < $minVentas && $data['total_ventas'] > 0) {
        $minVentas = $data['total_ventas'];
        $diaMinVentas = $fecha;
    }
}

// Calcular totales del mes
$sqlTotales = "SELECT 
    COUNT(*) as total_ventas_mes,
    COALESCE(SUM(total), 0) as monto_total_mes,
    COALESCE(AVG(total), 0) as promedio_venta
FROM ventas 
WHERE MONTH(fecha_venta) = ? AND YEAR(fecha_venta) = ?";

$stmtTotales = $pdo->prepare($sqlTotales);
$stmtTotales->execute([$mes, $anio]);
$totalesMes = $stmtTotales->fetch(PDO::FETCH_ASSOC);

// Nombres de meses
$meses = [
    1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
    5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
    9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
];

// Días de la semana
$diasSemana = ['Dom', 'Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb'];

// Calcular primer día del mes y total de días
$primerDia = mktime(0, 0, 0, $mes, 1, $anio);
$diasEnMes = date('t', $primerDia);
$primerDiaSemana = date('w', $primerDia);

// Calcular mes anterior y siguiente
$mesAnterior = $mes - 1;
$anioAnterior = $anio;
if ($mesAnterior < 1) {
    $mesAnterior = 12;
    $anioAnterior--;
}

$mesSiguiente = $mes + 1;
$anioSiguiente = $anio;
if ($mesSiguiente > 12) {
    $mesSiguiente = 1;
    $anioSiguiente++;
}
?>

<style>
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }
    .stat-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }
    .stat-card.green {
        background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
    }
    .stat-card.orange {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    }
    .stat-card.blue {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    }
    .stat-card h3 {
        margin: 0 0 10px 0;
        font-size: 14px;
        opacity: 0.9;
    }
    .stat-card .value {
        font-size: 32px;
        font-weight: bold;
        margin: 0;
    }
    .calendar-controls {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        background: white;
        padding: 15px;
        border-radius: 10px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    .calendar-controls h2 {
        margin: 0;
    }
    .calendar-nav {
        display: flex;
        gap: 10px;
    }
    .calendar-nav a {
        padding: 8px 15px;
        background: #667eea;
        color: white;
        text-decoration: none;
        border-radius: 5px;
        transition: background 0.3s;
    }
    .calendar-nav a:hover {
        background: #764ba2;
    }
    .calendar {
        background: white;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    .calendar-header {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        background: #667eea;
        color: white;
        font-weight: bold;
        text-align: center;
    }
    .calendar-header div {
        padding: 15px;
    }
    .calendar-body {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
    }
    .calendar-day {
        aspect-ratio: 1;
        border: 1px solid #e0e0e0;
        padding: 10px;
        position: relative;
        cursor: pointer;
        transition: background 0.3s;
        min-height: 100px;
    }
    .calendar-day:hover {
        background: #f5f5f5;
    }
    .calendar-day.empty {
        background: #fafafa;
        cursor: default;
    }
    .calendar-day.empty:hover {
        background: #fafafa;
    }
    .day-number {
        font-weight: bold;
        font-size: 16px;
        margin-bottom: 5px;
    }
    .day-sales {
        font-size: 12px;
        color: #666;
    }
    .day-sales.has-sales {
        background: #e3f2fd;
        padding: 4px;
        border-radius: 4px;
        margin-top: 5px;
    }
    .day-sales.max-sales {
        background: #4caf50;
        color: white;
        font-weight: bold;
    }
    .day-sales.min-sales {
        background: #ff9800;
        color: white;
        font-weight: bold;
    }
    .legend {
        display: flex;
        gap: 20px;
        margin-top: 20px;
        padding: 15px;
        background: white;
        border-radius: 10px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    .legend-item {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .legend-color {
        width: 20px;
        height: 20px;
        border-radius: 4px;
    }
    .legend-color.max {
        background: #4caf50;
    }
    .legend-color.min {
        background: #ff9800;
    }
    .legend-color.normal {
        background: #e3f2fd;
    }
</style>

<div class="card">
    <div class="content-header">
        <h1><i class="bi bi-calendar-week"></i> Reportes de Ventas</h1>
    </div>

    <!-- Estadísticas del mes -->
    <div class="stats-grid">
        <div class="stat-card">
            <h3>Total Ventas del Mes</h3>
            <p class="value"><?= $totalesMes['total_ventas_mes'] ?></p>
        </div>
        <div class="stat-card green">
            <h3>Monto Total</h3>
            <p class="value">$<?= number_format($totalesMes['monto_total_mes'], 2) ?></p>
        </div>
        <div class="stat-card orange">
            <h3>Promedio por Venta</h3>
            <p class="value">$<?= number_format($totalesMes['promedio_venta'], 2) ?></p>
        </div>
        <div class="stat-card blue">
            <h3>Día con Más Ventas</h3>
            <p class="value"><?= $maxVentas ?> ventas</p>
            <small><?= $diaMaxVentas ? date('d/m/Y', strtotime($diaMaxVentas)) : 'N/A' ?></small>
        </div>
    </div>

    <!-- Controles del calendario -->
    <div class="calendar-controls">
        <h2><?= $meses[$mes] ?> <?= $anio ?></h2>
        <div class="calendar-nav">
            <a href="?mes=<?= $mesAnterior ?>&anio=<?= $anioAnterior ?>">
                <i class="bi bi-chevron-left"></i> Anterior
            </a>
            <a href="?mes=<?= date('n') ?>&anio=<?= date('Y') ?>">
                <i class="bi bi-calendar-today"></i> Hoy
            </a>
            <a href="?mes=<?= $mesSiguiente ?>&anio=<?= $anioSiguiente ?>">
                Siguiente <i class="bi bi-chevron-right"></i>
            </a>
        </div>
    </div>

    <!-- Calendario -->
    <div class="calendar">
        <div class="calendar-header">
            <?php foreach ($diasSemana as $dia): ?>
                <div><?= $dia ?></div>
            <?php endforeach; ?>
        </div>
        <div class="calendar-body">
            <?php 
            // Días vacíos al inicio
            for ($i = 0; $i < $primerDiaSemana; $i++) {
                echo '<div class="calendar-day empty"></div>';
            }
            
            // Días del mes
            for ($dia = 1; $dia <= $diasEnMes; $dia++) {
                $fechaActual = sprintf('%04d-%02d-%02d', $anio, $mes, $dia);
                $tieneVentas = isset($ventasData[$fechaActual]);
                $esMaximo = ($fechaActual == $diaMaxVentas);
                $esMinimo = ($fechaActual == $diaMinVentas);
                
                echo '<div class="calendar-day">';
                echo '<div class="day-number">' . $dia . '</div>';
                
                if ($tieneVentas) {
                    $data = $ventasData[$fechaActual];
                    $clase = $esMaximo ? 'max-sales' : ($esMinimo ? 'min-sales' : 'has-sales');
                    echo '<div class="day-sales ' . $clase . '">';
                    echo '<i class="bi bi-cart-check"></i> ' . $data['total_ventas'] . ' venta(s)<br>';
                    echo '<i class="bi bi-cash"></i> $' . number_format($data['monto_total'], 2);
                    echo '</div>';
                } else {
                    echo '<div class="day-sales">Sin ventas</div>';
                }
                
                echo '</div>';
            }
            ?>
        </div>
    </div>

    <!-- Leyenda -->
    <div class="legend">
        <div class="legend-item">
            <div class="legend-color max"></div>
            <span>Día con más ventas</span>
        </div>
        <div class="legend-item">
            <div class="legend-color min"></div>
            <span>Día con menos ventas</span>
        </div>
        <div class="legend-item">
            <div class="legend-color normal"></div>
            <span>Día con ventas</span>
        </div>
    </div>
</div>

<?php include '../template/footer.php'; ?>