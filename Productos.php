<?php

//Empleados_Lista.php

    require "Funciones/Conecta.php";
    $con = conecta(); // Almacena los datos, en caso erroneo retorna error

    $sql = "SELECT * FROM Productos WHERE Status = 1 and Eliminado = 0"; // Código sql, consulta realizar las diferentes operaciones.
    // Seleccionar todos los empleados donde ambas condiciones sean validas
    // * Todos los campos.
    
    $res = $con -> query ($sql);
    $num = $res->num_rows;

    echo '<script> var NumeroPHP = ' . json_encode($num) . '; </script>';

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GatoBlanco</title>
    <link rel="stylesheet" href="style.css">
    <script src = "Jquery/jquery-3.3.1.min.js" type = "text/javascript"></script>
    <script src = "Funciones/Mostrar_Productos.js" type = "text/javascript"></script>
</head>
<body>
    <section class="navegador">
        <nav>
            <div class="logo">
                <a href=""><img src="gato-blanco-logo-FC1422A5DE-seeklogo.com.png" alt=""></a>
            </div>
            <div class="secciones">
                <a href="Index.php">Home</a>
                <a href="Productos.php">Productos</a>
                <a href="Contacto.php">Contacto</a>
                <a href="Carrito.php">Carrito</a>
            </div>
        </nav>
    </section>
    <section class="todos-productos">
        <h1>Encuentra todos los productos para tu mascota</h1>
        <div class="lista-todos-productos">
        </div>
    </section>
    <footer >
        <h1>Todos los derechos reservados a GatoBlanco®</h1>
        <h2>Siguenos en:</h2>
        <div class="redes">
            <a href="">@GatoBlanco<svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-brand-instagram" width="52" height="52" viewBox="0 0 24 24" stroke-width="2" stroke="#ffffff" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M4 4m0 4a4 4 0 0 1 4 -4h8a4 4 0 0 1 4 4v8a4 4 0 0 1 -4 4h-8a4 4 0 0 1 -4 -4z" />
                <path d="M12 12m-3 0a3 3 0 1 0 6 0a3 3 0 1 0 -6 0" />
                <path d="M16.5 7.5l0 .01" />
              </svg></a>
            <a href="">@GatoBlanco<svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-brand-tiktok" width="52" height="52" viewBox="0 0 24 24" stroke-width="2" stroke="#ffffff" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M21 7.917v4.034a9.948 9.948 0 0 1 -5 -1.951v4.5a6.5 6.5 0 1 1 -8 -6.326v4.326a2.5 2.5 0 1 0 4 2v-11.5h4.083a6.005 6.005 0 0 0 4.917 4.917z" />
              </svg></a>
            <a href="">@GatoBlanco<svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-brand-facebook" width="52" height="52" viewBox="0 0 24 24" stroke-width="2" stroke="#ffffff" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M7 10v4h3v7h4v-7h3l1 -4h-4v-2a1 1 0 0 1 1 -1h3v-4h-3a5 5 0 0 0 -5 5v2h-3" />
              </svg></a>
        </div>
    </footer>
</body>
</html>