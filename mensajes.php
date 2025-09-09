<?php
// Leer y mostrar mensajes
if (file_exists('mensajes.txt') && filesize('mensajes.txt') > 0) {
    $mensajes = file('mensajes.txt');
    // Mostrar solo los últimos 50 mensajes
    $mensajes = array_slice($mensajes, -50);
    
    foreach ($mensajes as $linea) {
        echo '<div class="mensaje">' . htmlspecialchars($linea) . '</div>';
    }
} else {
    echo '<div class="mensaje vacio">No hay mensajes aún. ¡Sé el primero en escribir!</div>';
}
?>