<?php
	$destino = "pfgallardo1987@gmail.com";
	$nombre = $_POST["nombre"];
	$correo = $_POST["correo"];
	$mensaje = $_POST["mensaje"];
	$contenido = "\nNombre: " . $nombre . "\n\nCorreo: " . $correo . "\n\nMensaje: ". $mensaje;
	mail($destino , $contenido);
	header("Location:gracias.html");

?>