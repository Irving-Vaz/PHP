<?php 
    //Do While: Si necesitas al menos una iteracion segura y despues una evaluacion

        //validacion simple
    do {
        $respuesta = "no";
        echo "¿Continuar? (si/no): $respuesta";
    } while ($respuesta === "si"); 

    echo "<br>"; 


    //iteracion garantizada 

     $contador = 1;
    do {
        echo "Ejecucion #$contador";
        $contador = $contador + 1;
        echo "<br>";
    } while ($contador <= 3); 
?>