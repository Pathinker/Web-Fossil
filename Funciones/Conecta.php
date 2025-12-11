<?php 

    define ("HOST", "Localhost"); //typedef from C++
    define ("BD", "Proyecto01");
    define ("USER_BD", "root"); // Usario Predeterminado
    define ("PASS_BD", ""); //Contraseña Predeterminada

    function conecta (){

        $con = new mysqli(HOST, USER_BD, PASS_BD, BD);
        return $con;
    } // Indica Computadora , Usuario, Contraseña y base de datos.

    //Llave primeria (Index) No duplica dato autoincrement index
    //Campos de control, identificador (id), status y eleminados
?>