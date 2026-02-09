<?php 

    //Operador Y --> and  o &&: true si ambos son true

        print(true && true);//true
        echo "<br>";
        var_dump(false && true);//false
        echo "<br>";
        var_dump(false && false);//false
        echo "<br>";
        var_dump(true && false); //false
        echo "<hr>";

    // Operador O --> or o ||: true si al menos uno es true

        var_dump(true || true); //true
        echo "<br>";
        var_dump(false || true); //true
        echo "<br>";
        var_dump(true || false); //true
        echo "<br>";
        var_dump(false || false); //false
        echo "<hr>";
    //Operador xor : true si solo uno es true

        var_dump(true xor true); //false
        echo "<br>";
        var_dump(false xor true); //true
        echo "<br>";
        var_dump(true xor false); //true
        echo "<br>";
        var_dump(false xor false); //false
        echo "<hr>";

    // Operador NOT --> ! : true si $a es false 

        var_dump(!true); //false
        echo "<br>";
        var_dump(!false); //true
        echo "<hr>";

?>