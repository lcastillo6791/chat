<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat Sencillo</title>
	
   <link rel="stylesheet" href="./estilo.css">
   <style>
   * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background-color: #f0f0f0;
    padding: 20px;
}

.chat-container, .login-container {
    max-width: 600px;
    margin: 0 auto;
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
}

h1 {
    text-align: center;
    margin-bottom: 20px;
    color: #333;
}

.usuario {
    text-align: right;
    font-style: italic;
    color: #666;
    margin-bottom: 10px;
}

.mensajes-container {
    height: 400px;
    overflow-y: auto;
    border: 1px solid #ddd;
    padding: 10px;
    margin-bottom: 20px;
    background: #fafafa;
}

.mensaje {
    margin-bottom: 10px;
    padding: 5px;
    border-bottom: 1px solid #eee;
}

.form-chat {
    display: flex;
    gap: 10px;
}

.form-chat input {
    flex: 1;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 5px;
}

.form-chat button {
    padding: 10px 20px;
    background: #007bff;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

.form-chat button:hover {
    background: #0056b3;
}

.logout {
    display: block;
    text-align: center;
    margin-top: 20px;
    color: #dc3545;
    text-decoration: none;
}

.login-container form {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.login-container input {
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 5px;
}

.login-container button {
    padding: 10px;
    background: #28a745;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

.login-container button:hover {
    background: #218838;
}

/* ... código anterior ... */

.error-message {
    background-color: #f8d7da;
    color: #721c24;
    padding: 10px;
    border: 1px solid #f5c6cb;
    border-radius: 5px;
    margin-bottom: 15px;
    text-align: center;
}

.usuarios-info {
    margin-top: 20px;
    padding: 15px;
    background-color: #d1ecf1;
    border: 1px solid #bee5eb;
    border-radius: 5px;
    font-size: 14px;
}

.usuarios-info p {
    margin: 5px 0;
}

.usuarios-info strong {
    color: #0c5460;
}

.mensaje.vacio {
    text-align: center;
    color: #666;
    font-style: italic;
    padding: 20px;
}
</style>
</head>
<body>
    <div class="chat-container">
        <h1>SITIO PRIVADO</h1>
        <div class="usuario">Conectado como: <strong><?php echo htmlspecialchars($_SESSION['usuario']); ?></strong></div>
        
        <div id="mensajes" class="mensajes-container">
            <!-- Los mensajes se cargar�n aqu� -->
        </div>
        
        <form id="form-chat" class="form-chat">
            <input type="text" id="mensaje" name="mensaje" placeholder="Escribe tu mensaje..." required>
            <button type="submit">Enviar</button>
        </form>
        
        <div class="botones-chat">
            <button id="btn-limpiar" class="btn-limpiar">Limpiar Conversaci�n</button>
            <a href="logout.php" class="logout" onclick="return confirm('�Est�s seguro de que quieres cerrar sesi�n y borrar toda la conversaci�n?')">Cerrar sesi�n</a>
        </div>
    </div>

    <script>
    // Funci�n para cargar mensajes
    function cargarMensajes() {
        fetch('mensajes.php')
            .then(response => response.text())
            .then(data => {
                document.getElementById('mensajes').innerHTML = data;
                // Scroll autom�tico al �ltimo mensaje
                document.getElementById('mensajes').scrollTop = document.getElementById('mensajes').scrollHeight;
            });
    }

    // Cargar mensajes al iniciar y cada 2 segundos
    cargarMensajes();
    setInterval(cargarMensajes, 2000);

    // Enviar mensaje
    document.getElementById('form-chat').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const mensaje = document.getElementById('mensaje').value;
        if (mensaje.trim() === '') return;
        
        fetch('enviar.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'mensaje=' + encodeURIComponent(mensaje)
        })
        .then(response => response.text())
        .then(data => {
            document.getElementById('mensaje').value = '';
            cargarMensajes();
        });
    });

    // Limpiar conversaci�n
    document.getElementById('btn-limpiar').addEventListener('click', function() {
        if (confirm('�Est�s seguro de que quieres limpiar toda la conversaci�n?')) {
            fetch('limpiar.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                }
            })
            .then(response => response.text())
            .then(data => {
                alert(data);
                cargarMensajes(); // Recargar mensajes (deber�a estar vac�o)
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error al limpiar la conversaci�n');
            });
        }
    });
    </script>
</body>
</html>