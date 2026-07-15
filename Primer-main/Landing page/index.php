<?php
$productos = [
    ["nombre" => "Producto 1", "precio" => 19.99, "imagen" => "file:///C:/xampp/htdocs/Primer-main/img/borrador.jpg"],
    ["nombre" => "Producto 2", "precio" => 20.99, "imagen" => "img/CINTA-ADHESIVA-DIUREX.jpg"],
    ["nombre" => "Producto 3", "precio" => 39.99, "imagen" => "img/cuadernoscribe.jpg"],
    ["nombre" => "Producto 4", "precio" => 49.99, "imagen" => "img/lapicera.jpg"],
    ["nombre" => "Producto 5", "precio" => 5.99, "imagen" => "img/lapiz-mirado.png"],
    ["nombre" => "Producto 6", "precio" => 6.99, "imagen" => "img/pluma-bic-negra.jpg"],
    ["nombre" => "Producto 7", "precio" => 29.99, "imagen" => "img/pritpegamento.webp"],
    ["nombre" => "Producto 8", "precio" => 30.99, "imagen" => "img/resistol.jpeg"],
    ["nombre" => "Producto 9", "precio" => 9.99, "imagen" => "img/Sacapuntas.jpg"],
];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="styles.css" rel="stylesheet" type="text/css">
    <title>Carrito de compras</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>
    <header id="header">
        <h1>Shopping Car</h1>
        <img class="carrito" src="img/carrito-de-compras.png" alt="carrito">
    </header>
    <div id="contenedor" class="contenedor">
        <?php foreach ($productos as $producto): ?>
            <div>
                <img src="<?php echo $producto['imagen']; ?>" alt="<?php echo $producto['nombre']; ?>">
                <div class="informacion">
                    <p><?php echo $producto['nombre']; ?></p>
                    <p class="precio">$<?php echo number_format($producto['precio'], 2); ?></p>
                    <button>Comprar</button>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <script src="app.js"></script>
</body>

</html>
