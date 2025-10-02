<?php
require_once '../conexion.php';

if (isset($_POST['sku'])) {
    $sku = trim($_POST['sku']);
    
    if (!empty($sku)) {
        $sql = "SELECT COUNT(*) as existe FROM productos WHERE sku = :sku";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['sku' => $sku]);
        $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($resultado['existe'] > 0) {
            echo json_encode([
                'existe' => true,
                'mensaje' => '❌ Este SKU ya existe en la base de datos'
            ]);
        } else {
            echo json_encode([
                'existe' => false,
                'mensaje' => '✅ SKU disponible'
            ]);
        }
    } else {
        echo json_encode([
            'existe' => false,
            'mensaje' => ''
        ]);
    }
}
?>