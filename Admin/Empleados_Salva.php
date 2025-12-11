<?php
//Empleados_Elimina.php

require "Funciones/Conecta.php";
require "Funciones/Salvar_Archivo.php";

$con = conecta();

//Recibe Variables
$Nombre = $_REQUEST["Nombre"];
$Apellidos = $_REQUEST["Apellidos"];
$Correo = $_REQUEST["Correo"];
$Password = $_REQUEST["Password"];
$Rol = $_REQUEST["Rol"];
$Archivo_n = $file_name; // Pasar por archivo
$Archivo = $fileName1;
$passEnc = md5($Password);

$sql = "INSERT INTO Empleados (Nombre, Apellidos, Correo, Password, Rol
        , Archivo_n, Archivo) VALUES ('$Nombre', '$Apellidos', '$Correo',
        '$passEnc', $Rol, '$Archivo_n', '$Archivo')";

$res = $con -> query ($sql);

header ("Location: Empleados_Lista.php"); //Redireccionamiento al <archivo></archivo>

?>      