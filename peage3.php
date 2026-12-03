<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="estilo3.css">
    <title>Document</title>
</head>
<body>
    <p> Lista de productos </p>
    <?php
    $productos=["Cuadernos", "Libro", "Laptop", "Borrador"];

    ?>
    <ul>
        <?php foreach ($productos as $producto) :?>

        <li> <?php echo $producto; ?> </li>
        <?php endforeach; ?> 

        </ul>
</body>
</html>