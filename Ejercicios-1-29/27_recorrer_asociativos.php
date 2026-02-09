<?php 

    $persona = [
        "nombre" => "Irving",
        "edad" => 21,
        "ciudad" => "Edo. Mexico",
        "profesion" => "Estudiante"
    ];

    foreach ($persona as $key => $value) {
        if(is_int($value)>= 18){
            echo "El entero es $value";
        }
    }
?>