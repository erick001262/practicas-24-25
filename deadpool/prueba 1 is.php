<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <form method="post" action="send.php" autocomplete="off">
        <h2>Inicia sesión</h2>
        
        <div class="input-group">
            <div class="input-container">
                <input list="emails" id="email" name="email" placeholder="Correo" required>
                <i class="fa-solid fa-envelope"></i>
                <datalist id="emails">
                    <option value="elsuper_410@hotmail.com">
                    <option value="erickingsistemas15@gmail.com">
                    <option value="ixonrogelio@gmail.com">
                    <option value="lunadepapel.gto@gmail.com">
                </datalist>
            </div>   

            <div class="input-container">
                <input type="password" id="password" name="password" placeholder="Contraseña" required>
                <i class="fa-solid fa-lock"></i>
            </div>
        </div>

        <div class="input-container">
            <input type="checkbox" id="terms" name="terms" required>
            <label for="terms">He leído y acepto los 
            <a href="http://localhost/mark24/term%20y%20cond.php" target="_blank">Términos y condiciones</a>
            </label>
        </div>

        <!-- Botón de envío -->
        <input type="submit" name="login" class="btn" value="Entrar" id="submit-btn" disabled>

        <!-- Enlace para recuperación de contraseña -->
        <div class="olvide mi contraseña">
            <a href="http://localhost/deadpool/olvide%20contrase%c3%b1a.php">¿Has olvidado tu contraseña?</a>
        </div>
    </form>

    <script>
        const termsCheckbox = document.getElementById('terms');
        const submitBtn = document.getElementById('submit-btn');

        // Habilitar o deshabilitar el botón de envío según el checkbox de términos
        termsCheckbox.addEventListener('change', function() {
            submitBtn.disabled = !this.checked;
        });
    </script>
</body>
</html>
