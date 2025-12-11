<?php

require "Conecta.php";

$con = conecta();

$sql = "SELECT * FROM Productos WHERE status = 1 and Eliminado = 0";
$res = $con->query($sql);

// Inicializar un array para almacenar todos los elementos
$datosProducto = array();

while ($row = $res->fetch_assoc()) {
    $Id = $row["Id"];
    $Nombre = $row["Nombre"];
    $Codigo = $row["Codigo"];
    $Descripcion = $row["Descripcion"];
    $Costo = $row["Costo"];
    $Stock = $row["Stock"];
    $Archivo = $row["Archivo"];

    // Agregar cada elemento al array
    $datosProducto[] = array(
        "Id" => "$Id",
        "Nombre" => $Nombre,
        "Codigo" => $Codigo,
        "Descripcion" => $Descripcion,
        "Costo" => $Costo,
        "Stock" => $Stock,
        "Archivo" => $Archivo
    );
}

    echo json_encode($datosProducto);

?>