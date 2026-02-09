<?php 
    //arreglos mixtos: tienen indices y llaves

    $arreglomixto = [
        "curso" => "php 8",
        0 => "Facultad autodidacta",
        "tipo" => "backend",
        1 => "progra web"
    ];

    echo $arreglomixto["curso"];
    echo "<br>";
    echo $arreglomixto[1];
?>