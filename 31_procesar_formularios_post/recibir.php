<?php 
     /*var_dump($_POST);
    $materia = $_POST['materia'];
    $nombre = $_POST['nombre'];

    if($materia == 'web'){
        echo "Felicidades por estudiar";
    } */

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        echo "Procesado con exito";
    }else {
        echo "El formulario no se proceso";
    }