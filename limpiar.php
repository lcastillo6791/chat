<?php
session_start();

// Verificar que el usuario esté autenticado
if (!isset($_SESSION['usuario'])) {
    header('HTTP/1.1 401 Unauthorized');
    die('No autenticado');
}

// Verificar que sea POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Borrar el archivo de mensajes si existe
    if (file_exists('mensajes.txt')) {
        unlink('mensajes.txt');
    }
    
    echo 'Conversación limpiada correctamente';
} else {
    header('HTTP/1.1 405 Method Not Allowed');
    die('Método no permitido');
}
?>