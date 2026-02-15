<?php

$nombre = $_POST['nombre'];
$correo = $_POST['correo'];
$mensaje = $_POST['mensaje'];

$destino = "tucorreo@empresa.com"; // CAMBIA ESTE CORREO
$asunto = "Contacto desde sitio web";

$contenido = "Nombre: $nombre\nCorreo: $correo\nMensaje:\n$mensaje";

mail($destino,$asunto,$contenido);

header("Location:index.html");
?>