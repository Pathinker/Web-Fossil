<?php

    require "Conecta.php";

    $Id_Producto = $_REQUEST["Id_Producto"];
    $Cantidad = $_REQUEST["Cantidad"];

    $con = conecta();

    $sql = "SELECT Costo FROM Productos WHERE status = 1 and Eliminado = 0";
    $res = $con->query($sql);
    $row = $res->fetch_assoc()

    $Costo = $row["Costo"];

?>