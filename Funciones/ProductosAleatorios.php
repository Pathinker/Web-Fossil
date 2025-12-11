<?php

require "Conecta.php";

$con = conecta();

$sql = "SELECT Id FROM Productos WHERE status = 1 and Eliminado = 0";
$res = $con->query($sql);
$num = $res->num_rows;

// Seleccionar 6 números únicos
$listaIds = array();

while ($row = $res->fetch_assoc()) {
    $listaIds[] = $row['Id'];
}

// Obtener 6 números aleatorios del array
$numerosAleatorios = array_rand($listaIds, 6);

foreach ($numerosAleatorios as $randomId) {
    $sql2 = "SELECT * FROM Productos WHERE Id = $randomId";
    $result = $con->query($sql2);

    // Mostrar los resultados de la consulta
    while ($row = $result->fetch_assoc()) { // Recuperar filas con fetch_assoc()

        $Productos[] = $row;
        
    }

}

// Cerrar la conexión
$con->close();

echo json_encode($Productos);
?>