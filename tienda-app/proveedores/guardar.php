    <?php
    session_start();
    // 1. Incluimos la conexión a la base de datos
    require_once '../conexion.php';

    // 2. Verificamos que la solicitud sea por el método POST
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        // 3. Validamos que los campos requeridos no estén vacíos
        if (
            isset($_POST['nombre_empresa']) && !empty($_POST['nombre_empresa']) &&
            isset($_POST['nombre_contacto']) && !empty($_POST['nombre_contacto']) &&
            isset($_POST['telefono']) && !empty($_POST['telefono']) &&
            isset($_POST['email']) && !empty($_POST['email'])
        ) {
            
            // Asignamos los datos del formulario a variables para más claridad
            $nombre_empresa = $_POST['nombre_empresa'];
            $nombre_contacto = $_POST['nombre_contacto'];
            $telefono = $_POST['telefono'];
            $email = $_POST['email'];

            // La consulta SQL es correcta, no se incluye el id_proveedor
            $sql = "INSERT INTO proveedores (nombre_empresa, nombre_contacto, telefono, email) 
                    VALUES (?, ?, ?, ?)";
            
            try {
                // 4. Preparamos y ejecutamos la consulta de forma segura
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    $nombre_empresa,
                    $nombre_contacto,
                    $telefono,
                    $email
                ]);

                // 5. Si todo sale bien, creamos un mensaje de éxito y redirigimos
                $_SESSION['mensaje'] = "Proveedor agregado exitosamente.";
                $_SESSION['tipo_mensaje'] = "success"; // Mensaje de tipo éxito (opcional, para estilos)
                header("Location: index.php");
                exit;

            } catch (PDOException $e) {
                // 6. Si ocurre un error en la base de datos, lo manejamos
                $_SESSION['mensaje'] = "Error al agregar el proveedor: " . $e->getMessage();
                $_SESSION['tipo_mensaje'] = "danger"; // Mensaje de tipo error (opcional)
                header("Location: agregar.php"); // Regresamos al formulario de agregar
                exit;
            }

        } else {
            // Si algún campo obligatorio está vacío
            $_SESSION['mensaje'] = "Todos los campos son obligatorios.";
            $_SESSION['tipo_mensaje'] = "warning"; // Mensaje de tipo advertencia
            header("Location: agregar.php"); // Regresamos al formulario
            exit;
        }
    } else {
        // Si alguien intenta acceder al script directamente sin enviar datos
        header("Location: index.php");
        exit;
    }
    ?>