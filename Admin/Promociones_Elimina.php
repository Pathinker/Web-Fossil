<?php
//Empleados_Elimina.php

require "Funciones/Conecta.php";

$con = conecta();
$Id = $_REQUEST["Id"];

//$sql = "DELETE FROM empleados WHERE id = $Id";
$sql = "UPDATE Promociones SET Eliminado = 1  WHERE Id = $Id";
$res = $con -> query($sql);

header ("Location: Productos_Lista.php"); //Redireccionamiento al archivo

?>