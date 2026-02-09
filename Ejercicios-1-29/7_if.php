<?php
    /**¿Que es uan estructura de control
     * Es un bloque de codigo que nos ayuda con el flujo de ejecucion de nuestro codigo
     */


    #Estructura If --> Si la condicion es verdadera se ejecuta
    /** Estructura 
     * if (condicion){
     *  codigo..
     * }
     */
    if (true) {
        echo "Esta estructura se ejecuto de manera correctra";
    }
    echo "<hr>";


    //Verificar que un numero es mayor que 10
    $numero = 15;
    if ($numero > 10) {
        #interpolacion meter variables directamente dentro de un texto
        echo "El numero $numero es mayor que 10";
    }
    echo "<hr>";

    //verificar si una variable esta denifida y no esta vacia
        #es un guardia de seguridad que revisa si una variable existe y si tiene valor
    $texto = "Hola k tal";
    if (isset($texto) && !empty($texto)) {
        echo "Texto valido: $texto";
    }

    echo "<hr>";

    //verificar si una persona tiene acceso
    $estaRegistrado = true;
    if ($estaRegistrado) {
        echo "Acceso concedido al sistema";
    }

?>