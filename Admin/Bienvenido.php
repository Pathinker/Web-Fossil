<?php

    session_start();

    if (!isset($_SESSION['idUser'])){ // Verificar si la sesión esta activa al comprobar la existencia de una de las variables.

        header("Location: Index.php");
        exit(); //Evitar ejecutar más código por precaución.

    }

    $Nombre = $_SESSION['nombreUser'];
    $NombreCompleto = $_SESSION['nombreCompletoUser'];
    $Direccion = $_SESSION['archivoUser'];

    echo '<script> var NombrePHP = ' . json_encode($Nombre) . '; </script>';
    echo '<script> var DireccionPHP = ' . json_encode($Direccion) . '; </script>';

?>

<html>

    <head>

        <title> Bienvenido </title>
        <script src = "Jquery/jquery-3.3.1.min.js" type = "text/javascript"></script>
        <script src = "Funciones/Index.js" type = "text/javascript"></script>
        <script src = "Funciones/Bienvenido.js" type = "text/javascript"></script>
        <link href = "Estilos/Menu/Menu.css" rel = "stylesheet">
        <link href = "Estilos/Bienvenido.css" rel = "stylesheet">
        <meta charset="UTF-8">

    </head>

        <header>    

        <div class = "Cabecera" id = "Titulo">

                Bienvenido

        </div>

        <div class = "Cabecera" id = "Menu">

            <a class = "Elemento"  id = "Inicio" href="Bienvenido.php">Inicio</a>
            <a class = "Elemento"  id = "Empleados" href="Empleados_Lista.php">Empleados</a>
            <a class = "Elemento"  id = "Productos" href="Productos_Lista.php">Productos</a>
            <a class = "Elemento"  id = "Promociones" href="Promociones_Lista.php">Promociones</a>
            <a class = "Elemento"  id = "Pedidos" href="Pedidos.php">Pedidos</a>
            <a class = "Elemento"  id = "Bienvenido" ><div id = "Bien" > Bienvenido </div> <div id = "Variable" > <?php echo $Nombre ?></div></a>
            <a class = "Elemento"  id = "Sesion"  href="Cerrar_Sesion.php">Cerrar Sesión</a>

        </div>



    </header>

    <div id = "Contenedor">

        <div id = "Imagen">

            <img src = Imagenes/Persona.jpg alt = "Imagen_Persona" id = "Persona">
            

        </div>

        <div id = "Contenido">  

            <a> ¡Saludos, <b> <?php echo $NombreCompleto ?> </b>accediste satisfactoriamente al sistema de administración! </a>

        </div>

    </div>

</html>