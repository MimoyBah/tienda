<?php 
// QUITA esta línea: session_start();
include '../template/header.php'; 
?>

<div class="card">
    <div class="content-header">
        <h1>Agregar Nuevo Proveedor</h1>
        <a href="index.php" class="btn btn-secondary">Volver a la Lista</a>
    </div>

    <?php if (isset($_SESSION['mensaje'])): ?>
        <div class="alert alert-<?php echo $_SESSION['tipo_mensaje']; ?>">
            <?php echo $_SESSION['mensaje']; ?>
        </div>
        <?php unset($_SESSION['mensaje'], $_SESSION['tipo_mensaje']); ?>
    <?php endif; ?>

    <form action="guardar.php" method="POST" class="form-container">
        <div class="form-group">
            <label for="nombre_empresa">Nombre de la Empresa *</label>
            <input type="text" id="nombre_empresa" name="nombre_empresa" required class="form-control">
        </div>
        
        <div class="form-group">
            <label for="nombre_contacto">Nombre de Contacto</label>
            <input type="text" id="nombre_contacto" name="nombre_contacto" class="form-control">
        </div>
        
        <div class="form-group">
            <label for="telefono">Teléfono</label>
            <input type="text" id="telefono" name="telefono" class="form-control">
        </div>
        
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" class="form-control">
        </div>
        
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Guardar Proveedor</button>
            <a href="index.php" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>

<?php include '../template/footer.php'; ?>