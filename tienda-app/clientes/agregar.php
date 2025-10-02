<?php include '../template/header.php'; ?>

<div class="card">
    <div class="content-header">
        <h1>Agregar Nuevo Cliente</h1>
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
    
    <form action="guardar.php" method="POST" id="formCliente">
        <label for="id_cliente">ID Cliente:</label>
        <input type="text" id="id_cliente" name="id_cliente" required>
        <div id="mensaje-id-cliente" style="margin-top: 5px; font-weight: bold; font-size: 14px;"></div>

        <label for="nombre">Nombre:</label>
        <input type="text" id="nombre" name="nombre" required>

        <label for="apellido">Apellido:</label>
        <input type="text" id="apellido" name="apellido">

        <label for="email">Email:</label>
        <input type="email" id="email" name="email">

        <label for="telefono">Teléfono:</label>
        <input type="text" id="telefono" name="telefono">

        <label for="rfc">RFC:</label>
        <input type="text" id="rfc" name="rfc">
        
        <br><br>
        <button type="submit" class="btn btn-primary" id="btnGuardar">Guardar Cliente</button>
    </form>
</div>

<script>
let idClienteExiste = false;

document.getElementById('id_cliente').addEventListener('input', function() {
    const idCliente = this.value.trim();
    const mensajeDiv = document.getElementById('mensaje-id-cliente');
    const btnGuardar = document.getElementById('btnGuardar');
    
    if (idCliente.length > 0) {
        const formData = new FormData();
        formData.append('id_cliente', idCliente);
        
        fetch('verificar_id_cliente.php', {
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
                idClienteExiste = true;
            } else {
                mensajeDiv.style.color = 'green';
                btnGuardar.disabled = false;
                btnGuardar.style.opacity = '1';
                btnGuardar.style.cursor = 'pointer';
                idClienteExiste = false;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            mensajeDiv.innerHTML = '⚠️ Error al verificar ID Cliente';
            mensajeDiv.style.color = 'orange';
            btnGuardar.disabled = false;
            btnGuardar.style.opacity = '1';
            idClienteExiste = false;
        });
    } else {
        mensajeDiv.innerHTML = '';
        btnGuardar.disabled = false;
        btnGuardar.style.opacity = '1';
        btnGuardar.style.cursor = 'pointer';
        idClienteExiste = false;
    }
});

document.getElementById('formCliente').addEventListener('submit', function(e) {
    if (idClienteExiste) {
        e.preventDefault();
        alert('❌ No se puede guardar el cliente. El ID Cliente ya existe en la base de datos.');
        return false;
    }
});
</script>

<?php include '../template/footer.php'; ?>