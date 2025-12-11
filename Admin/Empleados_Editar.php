<?php
    
    session_start();

    if (!isset($_SESSION['idUser'])){ // Verificar si la sesión esta activa al comprobar la existencia de una de las

        header("Location: Index.php");
        exit(); //Evitar ejecutar más código por precaución.

    }

    $NombreSesion = $_SESSION['nombreUser'];

    require "Funciones/Conecta.php";
    $Id = $_REQUEST["id"];
    $con = conecta(); // Almacena los datos, en caso erroneo retorna error

    $sql = "SELECT * FROM Empleados WHERE status = 1 and Eliminado = 0 and Id = $Id"; // Código sql, consulta realizar las diferentes operaciones.
    // Seleccionar todos los empleados donde ambas condiciones sean validas
    // * Todos los campos.

    $res = $con -> query ($sql);
    $row = $res -> fetch_array(); 

    $Nombre = $row["Nombre"];
    $Apellidos = $row["Apellidos"];
    $Correo = $row["Correo"];
    $Rol = $row["Rol"];
    $Direccion = $row["Archivo"];
    $Password = $row["Password"];

    //Obtener las variables de mi ID y pasarlas a una función javascript

    echo '<script> var NombrePHP = ' . json_encode($Nombre) . '; </script>';
    echo '<script> var ApellidosPHP = ' . json_encode($Apellidos) . '; </script>';
    echo '<script> var CorreoPHP = ' . json_encode($Correo) . '; </script>';
    echo '<script> var RolPHP = ' . json_encode($Rol) . '; </script>';
    echo '<script> var DireccionPHP = ' . json_encode($Direccion) . '; </script>';
    echo '<script> var PasswordPHP = ' . json_encode($Password) . '; </script>';
    echo '<script> var IdPHP = ' . json_encode($Id) . '; </script>';

?>

<html>

    <head>

        <title>Empleados Editar</title>
        <script src = "Jquery/jquery-3.3.1.min.js" type = "text/javascript"></script>
        <script src = "Funciones/Empleados_Editar.js" type = "text/javascript"></script>
        <link href = "Estilos/Menu/Menu.css" rel = "stylesheet">
        <link href = "Estilos/Empleado_Alta.css" rel = "stylesheet">
        <meta charset="UTF-8">

    </head>

    <header>    

        <div class = "Cabecera" id = "Titulo">

            Empleados Editar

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

            <a href = "Empleados_Lista.php">Regresar al Listado</a>

        </div>


    </header>

    
    <div id = "Contenedor">

        
        <div id = "Imagen">

            <img src = Imagenes/Persona.jpg alt = "Imagen_Persona" id = "Persona">
            

        </div>

        <div id = "Informacion">

            <div class = "Contenedor_Cabecera"> Información Empleados </div>

                <form class = "Formulario" name = "Formulario" method = "POST" action = "Empleados_Salva_Editar.php" enctype="multipart/form-data">

                <div class ="Usuario">

                    <input class = "Caja" type = "text" name = "Nombre" id = "Nombre" placeholder = "Nombre " value = ""> <br> <!--BR = \n-->
                    <input class = "Caja" type = "text" name = "Apellidos" id = "Apellidos" placeholder = "Apellidos " value = ""> <br> 

                </div>

                <input class = "Caja" type = "text" name = "Correo" id = "Correo" placeholder = "Correo " value = "" onblur="Verificar();"><br>
                <input class = "Caja" type = "text" name = "Auxiliar" id = "Auxiliar" placeholder = "Password " value = "" onfocus = "Vaciar();" oninput = "Ocultar();"> <br>
                <input class = "Caja" type = "text" class = "Password" name = "Password" id = "Password" placeholder = "Password " value = ""> <br>
                <input style="display: none;" class = "Caja" type = "text" name = "Id" id = "Id"  value = "<?php echo $Id; ?>"> <br>

                <div class = "Inferior">

                    <select class = "Opciones" name = "Rol" id = "Rol">  
                        <option value = "0"> Selecciona </option>
                        <option value = "1"> Gerente </option>
                        <option value = "2"> Ejecutivo </option>
                    </select>
                    
                    <label for="Archivo" class="ArchivoLabel">Subir Imagen</label>
                    <input type = "file" id = "Archivo" class = "Archivo" name = "Archivo" onchange = "cargarImagen(); " accept="image/*"> 

                </div>

                    <input class = "Boton" type = "submit" onclick = "Validacion(); return false;" value="Subir" >

                </form>

        </div>

    </div>

    <div id = "Status"> </div>

    <footer>

        Programación Para Internet

    </footer>

</html>