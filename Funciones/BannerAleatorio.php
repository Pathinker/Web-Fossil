<?php

require "Conecta.php";

$con = conecta();

$sql = "SELECT Id FROM Promociones WHERE status = 1 and Eliminado = 0";
$res = $con->query($sql);
$num = $res->num_rows;

$listaIds = array();

while ($row = $res->fetch_assoc()) {
    $listaIds[] = $row['Id'];
}

// Obtener 1 número aleatorio del array
$randomIndex = array_rand($listaIds, 1);
$randomId = $listaIds[$randomIndex];

$sql2 = "SELECT * FROM Promociones WHERE Id = $randomId";
$result = $con->query($sql2);

// Mostrar los resultados de la consulta
$Banner = array();

while ($row = $result->fetch_assoc()) {
    $Banner[] = $row;
}

$con->close();

echo json_encode($Banner);

?>