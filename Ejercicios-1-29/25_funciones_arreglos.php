<?php 

    $numeros = [1,2,3,4,5];

    //contar elementos de un arreglo 
    echo "<h4>Contar elementos de un arreglo</h4>";
    echo count($numeros);
    echo "<hr>";
    //agregar al final de un arreglo
    echo "<h4>Agregar al final de un arreglo</h4>";
    array_push($numeros,6);
    echo "<pre>";
    var_dump($numeros);
    echo "<hr>";
    //agregar al inicio del arreglo
    echo "<h4>Agrgear al inicio del arreglo</h4>";
    array_unshift($numeros, 100);
    echo "<pre>";
    var_dump($numeros);
    echo "<hr>";
    //Eliminar al final de un arreglo
    echo "<h4>Eliminar al final</h4>";
    $elimino = array_pop($numeros);
    echo $elimino;
    echo "<pre>";
    var_dump($numeros);
    echo "<hr>";
    //Eliminar al inicio
    echo "<h4>Eliminar al inicio</h4>";
    $elInicio = array_shift($numeros);
    echo $elInicio;
    echo "<pre>";
    var_dump($numeros);
    echo "<hr>";

    //verificar si existe un valor
    $personas = [
        "nombre" => "Irving",
        "curso" => "php 8"
    ];

    if (in_array("Irving",$personas)) {
        echo "El nombre esta en el arreglo";
    }else{
        echo "No encontre el nombre";
    }
    echo "<hr>";

    //funciones de ordenamiento:
    // orden ascendente
    sort($numeros);
    print_r($numeros);
    echo "<hr>";
    //orden descendente
    rsort($numeros);
    print_r($numeros);
    echo "<hr>";

    //combinar arreglos
    $a  = [1,2,3];
    $b = [4,5,6];
    $c = array_merge($a,$b);
    print_r($c);
    echo "<hr>";

    //buscar en un arreglo
    $posicion = array_search(6,$b);
    echo $b[$posicion];






?>