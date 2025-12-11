<?php

    session_start();

    if (!isset($_SESSION['idUser'])){ // Verificar si la sesión esta activa al comprobar la existencia de una de las variables.

        header("Location: Index.php");
        exit(); //Evitar ejecutar más código por precaución.

    }
    
    $Nombre = $_SESSION['nombreUser'];

?>

<html>

    <meta charset = "UTF-8">

    <head>

        <title>Lista Empleados</title>
        <link href = "Estilos/Empleados_Lista.css" rel = "stylesheet">
        <link href = "Estilos/Menu/Menu.css" rel = "stylesheet">
        <script src = "Funciones/Empleados_Lista_Elimina.js"></script>
        <script src = "Jquery/jquery-3.3.1.min.js"></script>
        <meta charset="UTF-8">

    </head>

    <header>    

        <div class = "Cabecera" id = "Titulo">

            Lista Empleados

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
        
        <div class = "Cabecera" id = "Regresar">

            <a href = "Empleados_Alta.php" id ="Text"> Registar Empleado </a>

        </div>

    </header>

    <div class = "Contenido">
        
        <?php
        //Empleados_Lista.php

            require "Funciones/Conecta.php";
            $con = conecta(); // Almacena los datos, en caso erroneo retorna error

            $sql = "SELECT * FROM Empleados WHERE status = 1 and Eliminado = 0"; // Código sql, consulta realizar las diferentes operaciones.
            // Seleccionar todos los empleados donde ambas condiciones sean validas
            // * Todos los campos.
            
            $res = $con -> query ($sql);

            //query Ejecuta la funcion mandada como parametro

            echo "<div class = \"Lista\">"; 

                echo "<div class =  \"Frente\">";

                    echo "<div id = \"ID\"> ID </div>";
                    echo "<div id = \"Nombre\"> Nombre  </div>";
                    echo "<div id = \"Apellidos\"> Apellidos </div>";
                    echo "<div id = \"Rol\"> Rol </div>";
                    echo "<div id = \"Status\"> Status <a/a><br></div>";  
                    echo "<div id = \"Detalles\"> Detalles <a/a><br></div>";  
                    echo "<div id = \"Opciones\"> Opciones <a/a><br></div>";  

                echo "</div>";

                echo "<div class = \"Datos\">";

                    while ($row = $res -> fetch_array() ){
                            //fetch separar los arreglos bidemensionales
                    
                        $Id = $row["Id"];
                        $Nombre = $row["Nombre"];
                        $Apellidos = $row["Apellidos"];
                        $Rol = $row["Rol"];

                        if($Rol == 1){

                            $Rol = "Gerente";

                        }

                        else if ($Rol == 2){

                            $Rol = "Ejecutivo";

                        }

                        echo "<div class = \"Contenedor\" id = \"Elemento_$Id\">";
                         // Asignar un ID dinámico empleado para evitar recargar la pagina y usar adecuadamente el ajax al esconder por ID.

                            echo "<div class = \"ID\"> $Id  </div>";
                            echo "<div class = \"Nombre\"> $Nombre  </div>";
                            echo "<div class = \"Apellidos\"> $Apellidos </div>";
                            echo "<div class = \"Rol\"> $Rol </div>";
                            echo "<div class = \"Status\"> <a onclick=\"Eliminar($Id, this.parentNode.id)\"> Eliminar </a><br></div>";
                            echo "<div class = \"Detalles\"> <a href=\"Empleados_Detalles.php?id=$Id\"> Ver Detalles </a><br></div>";
                            echo "<div class = \"Opciones\"> <a href=\"Empleados_Editar.php?id=$Id\"> Editar </a><br></div>";
                            //Obtener el id del contendeor con el parentNode.
                            //Se usan las  \ para evitar que las "" del href se mesclen con el "" del echo

                        echo "</div>";

                    }

                echo "</div>";

            echo "</div>";  

        ?>
            
    </div>

    <footer>

        Programación Para Internet

    </footer>

</html>