<?php include '../template/header.php'; ?>

<div class="card">
    <div class="content-header">
        <h1>Lista de Proveedores</h1>
        <a href="agregar.php" class="btn btn-primary">Agregar Nuevo Proveedor</a>
    </div>
    
    <?php
    require_once '../conexion.php';
    
    // Obtener lista de proveedores
    $sql = "SELECT * FROM proveedores ORDER BY id_proveedor DESC";
    $stmt = $pdo->query($sql);
    ?>
    
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Empresa</th>
                <th>Contacto</th>
                <th>Teléfono</th>
                <th>Email</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($stmt->rowCount() > 0) {
                while ($row = $stmt->fetch()) {
                    echo "<tr>
                            <td>#" . $row['id_proveedor'] . "</td>
                            <td>" . htmlspecialchars($row['nombre_empresa']) . "</td>
                            <td>" . htmlspecialchars($row['nombre_contacto'] ?: 'N/A') . "</td>
                            <td>" . htmlspecialchars($row['telefono'] ?: 'N/A') . "</td>
                            <td>" . htmlspecialchars($row['email'] ?: 'N/A') . "</td>
                            <td>
                                <a href='editar.php?id=" . $row['id_proveedor'] . "' class='btn btn-warning'>Editar</a>
                                <a href='eliminar.php?id=" . $row['id_proveedor'] . "' class='btn btn-danger' onclick='return confirm(\"¿Estás seguro de eliminar este proveedor?\")'>Eliminar</a>
                            </td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='6' class='text-center'>No hay proveedores registrados</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<?php include '../template/footer.php'; ?>