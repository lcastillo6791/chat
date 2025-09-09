<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header('HTTP/1.1 401 Unauthorized');
    die('No autenticado');
}

// Verificar que el usuario sea uno de los válidos
$usuarios_validos = ['usuario1', 'usuario2'];
if (!in_array($_SESSION['usuario'], $usuarios_validos)) {
    header('HTTP/1.1 403 Forbidden');
    die('Usuario no válido');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['mensaje'])) {
    $mensaje = trim($_POST['mensaje']);
    $usuario = $_SESSION['usuario'];
    
    if (!empty($mensaje)) {
        // Formato: [fecha] usuario: mensaje
        $linea = '[' . date('H:i:s') . '] ' . $usuario . ': ' . $mensaje . PHP_EOL;
        
        // Guardar en archivo de texto (crear si no existe)
        file_put_contents('mensajes.txt', $linea, FILE_APPEND | LOCK_EX);
        
        echo 'Mensaje enviado';
    }
}
?>