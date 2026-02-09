<?php
    //if else: si no es verdedero entonces hacemos esto

    #Verificar si un numero es positivo o negativo 
    $numero = -5;
    if ($numero >= 0) {
        echo "tenemos un positivo o cero y es $numero";
    } else {
        echo "El numero $numero es negativo!";
    }
    echo "<hr>";

    //verificar si un usuario esta logeado
    $usuarioLogeado = false;
    if ($usuarioLogeado) {
        echo "bienvenido";
    } else {
        echo "Por favor inicie sesion";
    }
    

?>