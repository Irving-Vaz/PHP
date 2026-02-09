<?php
    //WHILE: es una estructura de control de repeticion que se ejecuta mientras su condicion sea verdadera


    #Bucle infinito
    /* while (true) {
        echo "hola";
    } */


        //contar numeros
        $numero1 = 1;
        while ($numero1 <= 3) {
            echo "el  numero es $numero1";
            echo "<br>";
            $numero1 = $numero1 + 1;
        }


        //repetir un mensaje con while

        $veces = 0;
        while ($veces < 4) {
            echo "$veces . - Hola k ase";
            echo "<br>";
            $veces ++;
        }
?>