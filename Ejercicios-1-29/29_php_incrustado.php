<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Incustrado</title>
</head>
<body>
    <h1>Bienvenido</h1>
    <?php 
        $nombre = "Irving";
        echo "<p>Hola $nombre</p>";
    ?>

    <p> Este es un bucle de controles div </p>

    <ul>
    <?php
        $usuario = "usuario1";
        $edad = 21;
        for ($i=0; $i <10 ; $i++) :
            echo "<li>Elemento $i</li>";
        endfor;   
    ?>
    </ul>

     <h2>Usuario: <?= $nombre ?></h2>
     <p>Edad: <?= $edad ?></p>
</body>
</html>