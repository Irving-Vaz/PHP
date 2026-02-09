<?php 
    //arreglo asociativo: utilizan claves o keys, estas son personalizadas, en lugar de usar indices

    $persona = array(
        "nombre" => "Irving",
        "edad" => "21",
        "ciudad" => "Edo. Mexico"
    );

    $productos = [
        "nombre"  => "laptop",
        "precio" => 17000,
        "marca" => "HP"
    ];

    //acceso 
    echo $persona["nombre"];

    //agregar elementos
    $persona["profesion"] = "Estudiante";
    echo "<pre>";
    var_dump($persona);
    echo "<pre>";
?> 