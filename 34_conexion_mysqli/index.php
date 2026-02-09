<?php 

    //conexion con mysqli
    $servidor = "localhost";
    $usuario = "root";
    $password = "";
    $bd = "curso";
    $conexion = mysqli_connect($servidor, $usuario, $password, $bd);
    
    $nombre = "Irving";
    $email = "l231190068@milpaalta2.tecmn.mx";

    $sql = "INSERT INTO t_usuarios (nombre, email)
        VALUES ('$nombre', '$email')";
    if (mysqli_query($conexion, $sql)) {
        echo "usuario agregado con exito ";
    }else {
        echo "el usuario no se agrego" . mysqli_error($conexion);
    }

    mysqli_close($conexion);