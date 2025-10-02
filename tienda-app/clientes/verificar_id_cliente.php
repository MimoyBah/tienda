<?php
require_once '../conexion.php';

if (isset($_POST['id_cliente'])) {
    $id_cliente = trim($_POST['id_cliente']);
    
    if (!empty($id_cliente)) {
        $sql = "SELECT COUNT(*) as existe FROM clientes WHERE id_cliente = :id_cliente";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['id_cliente' => $id_cliente]);
        $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($resultado['existe'] > 0) {
            echo json_encode([
                'existe' => true,
                'mensaje' => 'Este ID Cliente ya existe en la base de datos'
            ]);
        } else {
            echo json_encode([
                'existe' => false,
                'mensaje' => 'ID Cliente disponible'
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