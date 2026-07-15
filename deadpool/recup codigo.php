<?php
session_start();

// Verificar si el código de recuperación está almacenado en la sesión
if (isset($_SESSION['recovery_code'])) {
    $recoveryCode = $_SESSION['recovery_code'];
} else {
    // Redirigir al formulario si no hay código de recuperación
    header("Location: recuperacion.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Código de Recuperación</title>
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
    </style>
</head>
<body>
    <div class="container">
        <h2>Tu código de recuperación es:</h2>
        <p><strong><?php echo $recoveryCode; ?></strong></p>
        <a href="http://localhost/deadpool/prueba%201.php">Volver</a>
    </div>
</body>
</html>
