<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="estilo.css">
    <title>Lista de productos emo</title>
</head>
<body>
    <p> Lista de productos</p>
    <?php
    $productos = ["Libro", "Cuaderno", "Lapiz", "Borrador"]; 
    ?>

    <ul>
        <?php foreach ($productos as $producto) { ?>
            <li><?php echo $producto; ?></li>
        <?php } ?>
     </ul>
</body>
</html>