<?php

    require "Conecta.php";
    $con = conecta();

    $Correo = $_REQUEST["Correo"];

    $sql = "SELECT Correo FROM Empleados WHERE status = 1 and Eliminado = 0 and Correo = '$Correo'";
    $res = $con -> query ($sql);
    $num = $res -> num_rows;

    echo $num;

?>