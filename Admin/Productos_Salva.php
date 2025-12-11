<?php
//Empleados_Elimina.php

require "Funciones/Conecta.php";
require "Funciones/Salvar_Archivo.php";

$con = conecta();

//Recibe Variables
$Nombre = $_REQUEST["Nombre"];
$Codigo = $_REQUEST["Codigo"];
$Descripcion = $_REQUEST["Descripcion"];
$Costo = $_REQUEST["Costo"];
$Stock = $_REQUEST["Stock"];
$Archivo_n = $file_name; // Pasar por archivo
$Archivo = $fileName1;

$sql = "INSERT INTO Productos (Nombre, Codigo, Descripcion, Costo, Stock
        , Archivo_n, Archivo) VALUES ('$Nombre', '$Codigo', '$Descripcion',
        $Costo, $Stock, '$Archivo_n', '$Archivo')";

$res = $con -> query ($sql);

header ("Location: Productos_Lista.php"); //Redireccionamiento al <archivo></archivo>

?>      