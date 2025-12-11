<?php

$Remitente = $_POST["Nombre"];
$Asunto = $_POST["Asunto"];
$Mensaje = $_POST["Mensaje"];

// Encabezados del correo
$headers = "From: ". $Remitente ."\r\n";
$headers .= "Reply-To:". $Remitente . "\r\n";
$headers .= "X-Mailer: PHP/" . phpversion();

// Enviar el correo
$mail_enviado = mail($Remitente, $Asunto, $Mensaje, $headers);

// Verificar si el correo se envió correctamente
if ($mail_enviado) {
    echo "Correo enviado correctamente";
} else {
    echo "Error al enviar el correo";
}
?>