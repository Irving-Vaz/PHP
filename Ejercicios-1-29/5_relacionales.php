<?php

    $x = 10;
    $y = "10";
    $z = 15;

    #var_dump imprime todo lo que sucede en los parentesis
    var_dump($x == $y);
    echo "<hr>";

    var_dump($x === $y);
    echo "<hr>";

    var_dump($x != $z);
    echo "<hr>";

    var_dump($x !== $y);
    echo "<hr>";

    var_dump($x < $z);
    echo "<hr>";

    var_dump($x > $z);
    echo "<hr>";

    #vave espacial
    /**
     *  -1 si el valor de la izquierda es menor que el de la derecha
     *  0 si los valores son iguales
     *  1 si el valor de la izquierda es mayor que el de la derecha
     */

    echo 5 <=> 3;
