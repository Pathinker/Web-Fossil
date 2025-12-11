<?php

require "Conecta.php";

$con = conecta();
$Id = $_GET["Id"];

$sql = "SELECT Id FROM Productos WHERE status = 1 and Eliminado = 0";
$res = $con->query($sql);
$num = $res->num_rows;

// Seleccionar 4 números únicos (en lugar de 6)
$listaIds = array();

while ($row = $res->fetch_assoc()) {
    $listaIds[] = $row['Id'];
}

// Obtener 4 números aleatorios del array
$numerosAleatorios = array_rand($listaIds, 4);

$Productos = array(); // Inicializar el array de productos

foreach ($numerosAleatorios as $randomId) {
    // Validar que el ID obtenido no sea igual al ID recibido
    if ($randomId != $Id) {
        $sql2 = "SELECT * FROM Productos WHERE Id = $randomId";
        $result = $con->query($sql2);

        // Mostrar los resultados de la consulta
        while ($row = $result->fetch_assoc()) {
            $Productos[] = $row;
        }
    }
}

// Cerrar la conexión
$con->close();

echo json_encode($Productos);
?>