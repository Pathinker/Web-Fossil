<?php

    require "Conecta.php";
    $con = conecta();

    $Codigo = $_REQUEST["Codigo"];

    $sql = "SELECT Codigo FROM Productos WHERE status = 1 and Eliminado = 0 and Codigo = '$Codigo'";
    $res = $con -> query ($sql);
    $num = $res -> num_rows;

    echo $num;

?>