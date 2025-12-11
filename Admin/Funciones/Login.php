<?php
    session_start();
    require "Conecta.php";
    $con = conecta();

    $Correo = $_REQUEST["Correo"];
    $Password = $_REQUEST["Password"];
    $Password_Enc = md5($Password);

    $sql = "SELECT * FROM Empleados WHERE status = 1 and Eliminado = 0 and Correo = '$Correo' and Password = '$Password_Enc'";
    $res = $con -> query ($sql);
    $num = $res -> num_rows;

    if($num == 1){
        
        $row = $res -> fetch_array();
        $Id = $row["Id"];
        $Nombre = $row["Nombre"];
        $NombreCompleto = $row["Nombre"] . ' ' . $row["Apellidos"];
        $Correo = $row["Correo"];
        $Archivo = $row["Archivo"];

        $_SESSION['idUser'] = $Id;
        $_SESSION['nombreUser'] = $Nombre;
        $_SESSION['nombreCompletoUser'] = $NombreCompleto;
        $_SESSION['correoUser'] = $Correo;
        $_SESSION['archivoUser'] = $Archivo;
        

    }

    echo $num;

?>