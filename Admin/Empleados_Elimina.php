<?php
//Empleados_Elimina.php

require "Funciones/Conecta.php";

$con = conecta();
$Id = $_REQUEST["Id"];

//$sql = "DELETE FROM empleados WHERE id = $Id";
$sql = "UPDATE Empleados SET Eliminado = 1  WHERE Id = $Id";
$res = $con -> query($sql);

header ("Location: Empleados_Lista.php"); //Redireccionamiento al archivo

?>