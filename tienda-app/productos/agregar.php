<?php include '../template/header.php'; ?>

<div class="card">
    <div class="content-header">
        <h1>Agregar Nuevo Producto</h1>
    </div>
    
    <?php if (isset($_SESSION['error'])): ?>
        <div style="background-color: #f8d7da; color: #721c24; padding: 10px; border: 1px solid #f5c6cb; border-radius: 4px; margin-bottom: 15px;">
            <strong>⚠️ Error:</strong> <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
        </div>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['mensaje'])): ?>
        <div style="background-color: #d4edda; color: #155724; padding: 10px; border: 1px solid #c3e6cb; border-radius: 4px; margin-bottom: 15px;">
            <strong>✅ Éxito:</strong> <?php echo $_SESSION['mensaje']; unset($_SESSION['mensaje']); ?>
        </div>
    <?php endif; ?>
    
    <form action="guardar.php" method="POST" id="formProducto">
        <label for="sku">SKU:</label>
        <input type="text" id="sku" name="sku" required>
        <div id="mensaje-sku" style="margin-top: 5px; font-weight: bold; font-size: 14px;"></div>

        <label for="nombre">Nombre del Producto:</label>
        <input type="text" id="nombre" name="nombre" required>

        <label for="descripcion">Descripción:</label>
        <textarea id="descripcion" name="descripcion" rows="3"></textarea>

        <label for="precio_venta">Precio de Venta:</label>
        <input type="number" id="precio_venta" name="precio_venta" step="0.01" required>
        
        <label for="precio_costo">Precio de Costo:</label>
        <input type="number" id="precio_costo" name="precio_costo" step="0.01" required>

        <label for="stock">Stock Inicial:</label>
        <input type="number" id="stock" name="stock" required>

        <br><br>
        <button type="submit" class="btn btn-primary" id="btnGuardar">Guardar Producto</button>
    </form>
</div>

<script>
let skuExiste = false;

document.getElementById('sku').addEventListener('input', function() {
    const sku = this.value.trim();
    const mensajeDiv = document.getElementById('mensaje-sku');
    const btnGuardar = document.getElementById('btnGuardar');
    
    if (sku.length > 0) {
        // Crear FormData para enviar el SKU
        const formData = new FormData();
        formData.append('sku', sku);
        
        fetch('verificar_sku.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            mensajeDiv.innerHTML = data.mensaje;
            
            if (data.existe) {
                mensajeDiv.style.color = 'red';
                btnGuardar.disabled = true;
                btnGuardar.style.opacity = '0.5';
                btnGuardar.style.cursor = 'not-allowed';
                skuExiste = true;
            } else {
                mensajeDiv.style.color = 'green';
                btnGuardar.disabled = false;
                btnGuardar.style.opacity = '1';
                btnGuardar.style.cursor = 'pointer';
                skuExiste = false;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            mensajeDiv.innerHTML = '⚠️ Error al verificar SKU';
            mensajeDiv.style.color = 'orange';
            btnGuardar.disabled = false;
            btnGuardar.style.opacity = '1';
            skuExiste = false;
        });
    } else {
        mensajeDiv.innerHTML = '';
        btnGuardar.disabled = false;
        btnGuardar.style.opacity = '1';
        btnGuardar.style.cursor = 'pointer';
        skuExiste = false;
    }
});

// Validación adicional antes de enviar el formulario
document.getElementById('formProducto').addEventListener('submit', function(e) {
    if (skuExiste) {
        e.preventDefault();
        alert('❌ No se puede guardar el producto. El SKU ya existe en la base de datos.');
        return false;
    }
});
</script>

<?php include '../template/footer.php'; ?>