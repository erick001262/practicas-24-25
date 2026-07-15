<?php
// Configuración de conexión
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "login";

// Crear la conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar la conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Obtener el ID del contacto a editar
if (isset($_POST['id']) && is_numeric($_POST['id'])) {
    $id = intval($_POST['id']);

    // Preparar la consulta para obtener los datos actuales del contacto
    $stmt = $conn->prepare("SELECT * FROM datos WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();      
        $email = $row['email'];
        $telefono = $row['telefono'];
        $fecha = $row['fecha'];
    } else {
        echo "No se encontraron datos para el ID proporcionado.";
        exit();
    }
    $stmt->close();
}

// Actualizar los datos del contacto
if (isset($_POST['update'])) {
    $id = intval($_POST['id']);
    $email = $conn->real_escape_string($_POST['email']);
    $telefono = $conn->real_escape_string($_POST['telefono']);
    $fecha = $conn->real_escape_string($_POST['fecha']);
    $nueva_contraseña = $_POST['contraseña'];

    if (!empty($nueva_contraseña)) {
        // Encriptar la nueva contraseña
        $contraseña_encriptada = password_hash($nueva_contraseña, PASSWORD_BCRYPT);
        $stmt = $conn->prepare("UPDATE datos SET nombre = ?, email = ?, telefono = ?, fecha = ?, contraseña = ? WHERE id = ?");
        $stmt->bind_param("sssssi", $nombre, $email, $telefono, $fecha, $contraseña_encriptada, $id);
    } else {
        // Si no hay nueva contraseña, no actualizar el campo de contraseña
        $stmt = $conn->prepare("UPDATE datos SET nombre = ?, email = ?, telefono = ?, fecha = ? WHERE id = ?");
        $stmt->bind_param("ssssi", $nombre, $email, $telefono, $fecha, $id);
    }
    
    if ($stmt->execute()) {
        echo "<p>Usuario actualizado con éxito.</p>";
        echo "<a href='http://localhost/deadpool/listado.php'>Volver al listado</a>";
    } else {
        echo "<p>Error al actualizar el usuario: " . $conn->error . "</p>";
    }
    $stmt->close();
}

// Cerrar la conexión
$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Usuario</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background-color: #87CEEB; /* Skyblue */
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .container {
            background-color: rgba(255, 255, 255, 0.9);
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            text-align: center;
            width: 300px;
        }
        input {
            padding: 10px;
            margin-bottom: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
            width: calc(100% - 22px);
        }
        button {
            padding: 10px;
            border: none;
            border-radius: 5px;
            color: white;
            background-color: blue;
            cursor: pointer;
        }
        button:hover {
            background-color: darkblue;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Editar Usuario</h2>
    <form method="POST" action="editar.php">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>">
        <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>" placeholder="Email" required>
        <input type="tel" name="telefono" value="<?php echo htmlspecialchars($telefono); ?>" placeholder="Teléfono" required>
        <input type="date" name="fecha" value="<?php echo htmlspecialchars($fecha); ?>" required>
        
        <!-- Campo para ingresar una nueva contraseña -->
        <input type="password" name="contraseña" placeholder="Nueva contraseña">
        
        <button type="submit" name="update">Guardar Cambios</button>
    </form>
</div>

</body>
</html>
