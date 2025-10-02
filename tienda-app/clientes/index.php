<?php include '../template/header.php'; ?>

<div class="card">
    <div class="content-header">
        <h1>Gestión de Clientes</h1>
        <a href="agregar.php" class="btn btn-primary">Agregar Cliente</a>
    </div>
    
    <?php if (isset($_SESSION['mensaje'])): ?>
        <div style="background-color: #d4edda; color: #155724; padding: 10px; border: 1px solid #c3e6cb; border-radius: 4px; margin-bottom: 15px;">
            <strong>✅ Éxito:</strong> <?php echo $_SESSION['mensaje']; unset($_SESSION['mensaje']); ?>
        </div>
    <?php endif; ?>
    
    <table>
        <thead>
            <tr>
                <th>ID Cliente</th>
                <th>Nombre Completo</th>
                <th>Email</th>
                <th>Teléfono</th>
                <th>RFC</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php
            require_once '../conexion.php';
            $stmt = $pdo->query('SELECT * FROM clientes ORDER BY id_cliente');
            while ($row = $stmt->fetch()) {
                echo "<tr>
                        <td>".htmlspecialchars($row['id_cliente'])."</td>
                        <td>".htmlspecialchars($row['nombre']) . " " . htmlspecialchars($row['apellido'])."</td>
                        <td>".htmlspecialchars($row['email'])."</td>
                        <td>".htmlspecialchars($row['telefono'])."</td>
                        <td>".htmlspecialchars($row['rfc'])."</td>
                        <td>
                            <a href='editar.php?id=".$row['id_cliente']."'>Editar</a> | 
                            <a href='eliminar.php?id=".$row['id_cliente']."' onclick='return confirm(\"¿Estás seguro de eliminar a este cliente?\");'>Eliminar</a>
                        </td>
                      </tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<?php include '../template/footer.php'; ?>