<?php 

    //funciones con valor de retorno: retornan un valor facilmente almacenable o para procesar

    function multiplicar($valor1, $valor2){
        return $valor1 + $valor2;
    }

    $total = multiplicar(7,7);

    if($total <100 ){
        echo "$total es un valor menor a cien";
    }
?>