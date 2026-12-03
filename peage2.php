<?php
$producto="Libro";
$precio=10;
$cantidad=2;
$total=$cantidad * $precio;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="estilo2.css">
    <title>PHP</title>
</head>
<body>
    <P> Producto: <?php echo $producto  ?>    </p>
    <P> Precio:   <?php echo $precio    ?>    </p>
    <P> Cantidad: <?php echo $cantidad  ?>    </p>
    <P> Total:    <?php echo $total     ?>    </p>
</body>
</html>