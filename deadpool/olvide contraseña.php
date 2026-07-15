<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];

    // Verifica que el correo proporcionado sea correcto
    if ($email === 'erickingsistemas15@gmail.com') {
        // Generar código de recuperación
        $recoveryCode = rand(100000, 999999);

        // Guardar el código de recuperación en la sesión
        session_start();
        $_SESSION['recovery_code'] = $recoveryCode;

        // Redirigir a la página donde se mostrará el código de recuperación
        header("Location: http://localhost/deadpool/recup%20codigo.php");
        exit();
    } else {
        echo "Correo no válido.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar contraseña</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background-color: #87CEEB;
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
        a {
            text-decoration: none;
            color: white;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Recuperar contraseña</h2>
        <form method="post" action="">
            <label for="email">Ingresa tu correo:</label>
            <input type="email" name="email" placeholder="Correo" required>
            <input type="submit" value="Enviar código de recuperación">
        </form>
    
    </div>
</body>
</html>
