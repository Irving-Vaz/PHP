<?php 

    //Switch : Es una estructura de control multicasos
    $DiaNumero= 5;
    switch ($DiaNumero) {
        case 1:
            echo "Hoy es Lunes";
            break;
        case 2:
            echo "Hoy es martes";
            break;
        case 3:
            echo "Hoy es miercoles";
            break;
        case 4:
            echo "hoy es jueves";
            break;
        case 5:
            echo "Hoy es viernes";
            break;
        case 6:
            echo "Hoy es sabado";
            break;
        case 7:
            echo "Hoy es domingo";
            break;
        default:
            echo "Dia invalido";
            break;
    }

?>