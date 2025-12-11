<?php
//Empleados_Elimina.php

require "Funciones/Conecta.php";
require "Funciones/Salvar_Archivo.php";

$con = conecta();

//Recibe Variables
$Nombre = $_REQUEST["Nombre"];
$Archivo_n = $file_name; // Pasar por archivo
$Archivo = $fileName1;

$sql = "INSERT INTO Promociones (Nombre, Archivo_n, Archivo) VALUES ('$Nombre', '$Archivo_n', '$Archivo')";

$res = $con -> query ($sql);

header ("Location: Promociones_Lista.php"); //Redireccionamiento al <archivo></archivo>

?>      