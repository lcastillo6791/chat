<?php
session_start();

// Borrar el archivo de mensajes si existe
if (file_exists('mensajes.txt')) {
    unlink('mensajes.txt');
}

// Destruir la sesión
session_destroy();

// Redirigir al login
header("Location: login.php");
exit();
?>