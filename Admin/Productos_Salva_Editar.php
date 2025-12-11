<?php
//Empleados_Elimina.php

require "Funciones/Conecta.php"; //Verificar si la contraseña es la misma encriptada, en dado caso no mandar.
require "Funciones/Salvar_Archivo.php";

$con = conecta();

//Recibe Variables
$Nombre = $_REQUEST["Nombre"];
$Codigo = $_REQUEST["Codigo"];
$Descripcion = $_REQUEST["Descripcion"];
$Costo = $_REQUEST["Costo"];
$Stock = $_REQUEST["Stock"];
$Id = $_REQUEST["Id"];

$sql = "UPDATE Productos SET Nombre = '$Nombre', Codigo = '$Codigo', Descripcion = '$Descripcion', Costo = $Costo, Stock = $Stock WHERE Id = $Id";

$res = $con -> query ($sql);


if(isset($fileName1)){ // Actualizar la imagen unicamente si es nueva

        $Archivo_n = $file_name; // Pasar por archivo
        $Archivo = $fileName1;

        $sql2 = "UPDATE Productos SET Archivo_n = '$Archivo_n', Archivo = '$Archivo' WHERE Id = $Id";

        $res = $con -> query ($sql2);
        
}

header ("Location: Productos_Lista.php");

?>