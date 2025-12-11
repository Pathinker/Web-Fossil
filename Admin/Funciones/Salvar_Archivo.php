<?php

    $file_name = $_FILES["Archivo"]["name"]; // Nombre
    $file_tmp = $_FILES["Archivo"]["tmp_name"];//Propiedad, eludir la subida de archivos duplicados, nombre del archivo duplicado
   
    if(strlen($file_name) === 0){return;}; // Si no se ha subido una imagen retornar
   
    $arreglo = explode (".", $file_name); // Hago una copia temporal del archivo en su respectivo directorio de mi servidor, en este caso XAAMP
    $len = count($arreglo);
    $pos = $len - 1; // Obtener la extencion del arreglo y obtener solamente la extensión del archivo al dividirlo con explode que es split.
    $ext = $arreglo[$pos]; // Los archivos pueden tener múltiplos puntos, por ende solo se agarra el último
    $dir = "Archivos/"; // Dirección para guardar
    $file_enc = md5_file($file_tmp); // Realiza una cádena única deacuerdo al contenido

    if($file_name != ''){

        $fileName1 = "$file_enc.$ext";
        copy ($file_tmp, $dir.$fileName1);

    }
    
?>