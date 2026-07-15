<?php
session_start();

// Definir los usuarios permitidos
$valid_users = [
    'elsuper_410@hotmail.com' => '12345',
    'erickingsistemas15@gmail.com' => '54321',
    'ixonrogelio@gmail.com@gmail.com' => '67890',
    'lunadepapel.gto@gmail.com' => '09876',
];

// Verificar si el formulario fue enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Validar credenciales
    if (array_key_exists($email, $valid_users) && $valid_users[$email] === $password) {
        // Guardar el correo en la sesión
        $_SESSION['user'] = $email;

        // Guardar el correo en la base de datos
        $servername = "localhost";
        $username = "root";
        $db_password = "";
        $dbname = "login";

        // Crear conexión
        $conn = new mysqli($servername, $username, $db_password, $dbname);

        // Verificar conexión
        if ($conn->connect_error) {
            die("Conexión fallida: " . $conn->connect_error);
        }

        // Insertar correo en la tabla 'datos'
        $fecha = date('Y-m-d H:i:s'); // Fecha actual
        $sql = "INSERT INTO datos (email, fecha) VALUES ('$email', '$fecha')";

        if ($conn->query($sql) === TRUE) {
            header("Location: http://localhost/deadpool/listado.php"); // Redirigir a listado
            exit();
        } else {
            echo "Error al guardar el correo: " . $conn->error;
        }

        // Cerrar la conexión
        $conn->close();
    } else {
        echo "Correo no válido.";
    }
    
}
?>
