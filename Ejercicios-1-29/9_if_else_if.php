<?php

    //Determinar el dia de la semana segun un numero
    $DiaNumero = 3;
    if($DiaNumero == 1){
        echo "Es lunes";  
    }elseif($DiaNumero == 2){
        echo "Es martes";
    }elseif($DiaNumero == 3){
        echo "Es miercoles";
    }elseif ($DiaNumero == 4) {
        echo "Es jueves";
    }elseif ($DiaNumero == 5) {
        echo "Es viernes";
    }elseif ($DiaNumero == 6) {
        echo "Es sabado";
    }elseif ($DiaNumero == 7) {
        echo "Es domingo";
    }else {
        echo "Dia invalido";
    }
?>