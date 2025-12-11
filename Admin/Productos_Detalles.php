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

        <title>Productos Detalles</title>
        <link href = "Estilos/Productos_Detalles.css" rel = "stylesheet">
        <link href = "Estilos/Menu/Menu.css" rel = "stylesheet">
        <meta charset="UTF-8">

    </head>

    <header>    

        <div class = "Cabecera" id = "Titulo">

            Producto Detalles 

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

            <a href = "Productos_Lista.php">Regresar al Listado</a>

        </div> 

    </header>

    <div id = "Contenedor">

        <?php

            require "Funciones/Conecta.php";
            $Id = $_REQUEST["id"];
            $con = conecta(); // Almacena los datos, en caso erroneo retorna error

            $sql = "SELECT * FROM Productos WHERE status = 1 and Eliminado = 0 and Id = $Id"; // Código sql, consulta realizar las diferentes operaciones.
            // Seleccionar todos los empleados donde ambas condiciones sean validas
            // * Todos los campos.

            $res = $con -> query ($sql);
            $row = $res -> fetch_array(); 

            $Nombre = $row["Nombre"];
            $Codigo = $row["Codigo"];
            $Descripcion = $row["Descripcion"];
            $Costo = $row["Costo"];
            $Stock = $row["Stock"];
            $Status = $row["Status"];
            $Direccion = $row["Archivo"];

            if($Status == 1){

                $Status = "Activo";

            }
            else{

                $Status = "Inactivo";

            }


        echo "<div id = \"Imagen\">";

            if(strlen($Direccion) > 1){ // Validación si existe la imagen

                echo "<img src = \"Archivos/$Direccion\" alt = \"Imagen_Persona\" id = \"Persona\">";

            }else{

                echo "<img src = \"Imagenes/Persona.jpg\" alt = \"Imagen_Persona\" id = \"Persona\">";

            }
            
        echo "</div>";

        echo "<div id = \"Informacion\">";

            echo "<div class = \"Titular\" id = \"Nombre\">";

                echo "<div class = \"Encabezado\">";

                   echo "Nombre";

                echo"</div>";

                echo "<div class = \"Datos\">";

                    echo "$Nombre";

                echo"</div>";

            echo "</div>";

            echo "<div class = \"Titular\" id = \"Codigo\">";

                echo "<div class = \"Encabezado\">";

                   echo "Codigo";

                echo"</div>";

                echo "<div class = \"Datos\">";

                    echo "$Codigo";

                echo"</div>";

            echo "</div>";

            echo "<div class = \"Titular\" id = \"Descripcion\">";

                echo "<div class = \"Encabezado\">";

                    echo "Descripcion";

                echo"</div>";

                echo "<div class = \"Datos\">";

                    echo "$Descripcion";

                echo"</div>";

            echo "</div>";

            echo "<div class = \"Titular\" id = \"Status\">";

                echo "<div class =\"Datos\ id = \"Activo\">";

                    echo "<div class = \"Encabezado Test\">";

                        echo "Status";

                    echo "</div>";   

                    echo "<div class = \"Data\">";

                        echo "$Status";

                    echo "</div>";   

                echo "</div>";   

                echo "<div class =\"Datos\ id = \"Costo\">";

                    echo "<div div class = \"Encabezado Test\">";

                        echo "Costo";

                    echo "</div>";   

                    echo "<div class = \"Data\">";

                        echo "$Costo";

                    echo "</div>";   
                echo "</div>";   

                echo "<div class =\"Datos\ id = \"Stock\">";

                    echo "<div class = \"Encabezado Test\">";

                        echo "Stock";

                    echo "</div>";   

                    echo "<div class = \"Data\">";

                        echo "$Stock";

                    echo "</div>";   
                echo"</div>";

            echo "</div>";
            
        echo"</div>";
        ?>

    </div>

    </div>

        <footer>

           Programación Para Internet

        </footer>

</html>