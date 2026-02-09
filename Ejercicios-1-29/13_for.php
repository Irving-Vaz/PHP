<?php 
    //Es una estrutura de control de bucle, tiene un inicio un fin y un acumulador

    for ($i=1; $i < 10; $i++) { 
        echo $i;
        echo "<hr>";
    }

    //tabla de multiplicar 

    $numero = 8;

    for ($i=1; $i < 11 ; $i++) { 
        $tabla = $numero . " X " . $i . "=" . ($numero * $i);
        echo $tabla . "<br>";
    }


?>