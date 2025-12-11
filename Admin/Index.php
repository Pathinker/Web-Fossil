<?php

    session_start();

    if (isset($_SESSION['idUser'])){ // Verificar si la sesión esta activa al comprobar la existencia de una de las variables.

        header("Location: Bienvenido.php");
        exit(); //Evitar ejecutar más código por precaución.

    }

?>

<html>
    
    <head>

        <title> Sistema de Administración </title>
        <script src = "Jquery/jquery-3.3.1.min.js" type = "text/javascript"></script>
        <script src = "Funciones/Index.js" type = "text/javascript"></script>
        <link href = "Estilos/Index.css" rel = "stylesheet">
        <meta charset="UTF-8">

    </head>

    <header>    

        <div class = "Cabecera" id = "Titulo">

            Sistema de Administración

        </div>
        

    </header>

    <div id = "Contenedor">

            <div id ="Titular">
        
                Ingresar

            </div>

            <form id = "Formulario">

                <div id = "Texto">

                    <input type="text" id = "Correo" name = "Correo" placeholder="Correo">
                    <input type = "text" name = "Auxiliar" id = "Auxiliar" placeholder = "Password " value = "" oninput = "Ocultar();"> <br>
                    <input type = "text" name = "Password" id = "Password" placeholder = "Password " value = ""> <br>

                </div>

                <input class = "Boton" type = "submit" value="Enviar" onclick = "return Validacion(event);">

            </form>

    </div>

    <div id = "Status"> a</div>


</html>