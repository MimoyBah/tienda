<?php include '../template/header.php'; ?>

<div class="card">
    <div class="content-header">
        <h1>Añadir Nueva Caja</h1>
    </div>
    <form action="guardar.php" method="POST">
        <label for="numero_caja">Número o Nombre de la Caja:</label>
        <input type="text" id="numero_caja" name="numero_caja" required>

        <label for="ubicacion">Ubicación (Opcional):</label>
        <input type="text" id="ubicacion" name="ubicacion">

        <label for="activa">Estado:</label>
        <select name="activa" id="activa">
            <option value="1">Activa</option>
            <option value="0">Inactiva</option>
        </select>
        <br><br>
        <button type="submit" class="btn btn-primary">Guardar Caja</button>
    </form>
</div>

<?php include '../template/footer.php'; ?>