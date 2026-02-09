<?php
    //arreglo multidimencional: es un arreglo que contiene otros arreglos como elementos

    #arreglo bidimencional
    $estudiantes = [
        ["Juan", 20, "Ingeniero"],
        ["Maria", 23, "Enfermera"]
    ];

        echo $estudiantes [0][0]; //Juan
        echo "<hr>";
        echo $estudiantes [1][2]; //profesion

        //arreglo multidimencional asociativo

        $productos = [
            "laptop" => [
                "marca" => "hp",
                "precio" => 8000,
                "stock" => 5 
            ],
            "mouse" => [
                "marca" => "logitech",
                "precio" => 5000,
                "stock" => 20
            ]
        ];

        echo "<hr>";

        //adquirir precio lap
        echo $productos["laptop"]["precio"];
?>