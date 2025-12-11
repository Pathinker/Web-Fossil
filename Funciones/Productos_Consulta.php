<?php

require "Conecta.php";

$con = conecta();

$Id = $_GET["Id"]; // Cambiado de $_REQUEST a $_GET

$sql = "SELECT * FROM Productos WHERE status = 1 and Eliminado = 0 and Id = '$Id'";
$res = $con->query($sql);
$row = $res->fetch_assoc();

$Nombre = $row["Nombre"];
$Codigo = $row["Codigo"];
$Descripcion = $row["Descripcion"];
$Costo = $row["Costo"];
$Stock = $row["Stock"];
$Archivo = $row["Archivo"];

// Cerrar la conexión
$con->close();

// Crear un array asociativo con los datos
$datosProducto = array(
    "Nombre" => $Nombre,
    "Codigo" => $Codigo,
    "Descripcion" => $Descripcion,
    "Costo" => $Costo,
    "Stock" => $Stock,
    "Archivo" => $Archivo
);

// Enviar datos como JSON
echo json_encode($datosProducto);
?>