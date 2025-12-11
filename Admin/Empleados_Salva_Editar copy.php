<?php
//Empleados_Elimina.php

require "Funciones/Conecta.php"; //Verificar si la contraseña es la misma encriptada, en dado caso no mandar.
require "Funciones/Salvar_Archivo.php";

$con = conecta();

//Recibe Variables
$Nombre = $_REQUEST["Nombre"];
$Apellidos = $_REQUEST["Apellidos"];
$Correo = $_REQUEST["Correo"];
$Password = $_REQUEST["Password"];
$Rol = $_REQUEST["Rol"];
$Id = $_REQUEST["Id"];

$sql = "SELECT * FROM Empleados WHERE status = 1 and Eliminado = 0 and Id = '$Id'"; 
$res = $con -> query ($sql);
$row = $res -> fetch_array(); 
$Secure = $row["Password"];

$sql2 = "UPDATE Empleados SET Nombre = '$Nombre', Apellidos = '$Apellidos', Correo = '$Correo', Rol = $Rol WHERE Id = $Id";

$res = $con -> query ($sql2);


if(isset($fileName1)){ // Actualizar la imagen unicmane si es nueva

        $Archivo_n = $file_name; // Pasar por archivo
        $Archivo = $fileName1;

        $sql3 = "UPDATE Empleados SET Archivo_n = '$Archivo_n', Archivo = '$Archivo' WHERE Id = $Id";

        $res = $con -> query ($sql3);
        
}


if($Secure != $Password){ // Actualizar contraseña unicamente si es una nueva.

        $passEnc = md5($Password);

        $sql3 = "UPDATE Empleados SET Password = '$passEnc' WHERE Id = $Id";
        $res = $con -> query ($sql3);

}

        header ("Location: Empleados_Lista.php"); //Redireccionamiento al <archivo></archivo>*/

?>      