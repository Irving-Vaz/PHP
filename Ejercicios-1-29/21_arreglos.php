<?php 

    //Es una estructura de datos que permite almacenar multiples valores


    //arreglos indexados: cualquier elemento agrado esta asociado a un indice
    //declaracion con array
    $frutas = array("manzana", "pera" , "uva");
    echo $frutas[0];
    echo "<hr>";

    echo "<pre>";
    var_dump($frutas);
    echo "<pre>";
    echo "<hr>";

    //sintaxis corta de array
    $colores = ["rojo", "blanco" , "negro"];
    echo "<pre>";
    var_dump($colores);
    echo"<pre>";
    echo "<hr>";

    //agregar un elemento al final del arreglo 
    $colores[] = "gris";
    $colores[1] = "azul";
    $colores[10] = "purpura";
    var_dump($colores);

?>