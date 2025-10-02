<?php
// Incluimos la conexión aquí para que esté disponible en TODAS las páginas
require_once __DIR__ . '/../conexion.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Tienda</title>
    <link rel="stylesheet" href="/tienda-app/estilos.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body>

<div class="container-fluid">
    <aside class="sidebar">
        <div class="sidebar-header">
            <h2><i class="fas fa-store"></i> Mi Tienda</h2>
        </div>
        
        <nav class="sidebar-nav">
            <a href="/tienda-app/index.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="/tienda-app/ventas/"><i class="fas fa-shopping-cart"></i> Ventas</a>
            <a href="/tienda-app/productos/"><i class="fas fa-box-open"></i> Productos</a>
            <a href="/tienda-app/clientes/"><i class="fas fa-users"></i> Clientes</a>
            <a href="/tienda-app/empleados/"><i class="fas fa-user-tie"></i> Empleados</a>
            <a href="/tienda-app/proveedores/"><i class="fas fa-truck"></i> Proveedores</a>
            <a href="/tienda-app/cajas/"><i class="fas fa-cash-register"></i> Cajas</a>
            <a href="/tienda-app/cortes/"><i class="fas fa-calculator"></i> Cortes de Caja</a>
        </nav>
    </aside>

    <main class="main-content">
    



<?php
// PRIMERO incluimos el header, que contiene la conexión a la base de datos.
/* ### ## 2. `cajas/index.php` (Lista de Cajas)
Este archivo ahora incluye el `header` **primero**, y luego hace la consulta a la base de datos.

```php */

// AHORA que la variable $pdo ya existe, podemos usarla para hacer la consulta.
$cajas = $pdo->query("SELECT * FROM cajas ORDER BY numero_caja ASC")->fetchAll(PDO::FETCH_ASSOC);
?>


</div>

<?php 