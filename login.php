<?php
session_start();

// Usuarios y contrase�as fijos
$usuarios_validos = [
    'torm' => 'tormento',
    'L.A' => 'pass2'
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario']);
    $password = trim($_POST['password']);
    
    // Verificar credenciales
    if (!empty($usuario) && !empty($password)) {
        if (isset($usuarios_validos[$usuario]) && $usuarios_validos[$usuario] === $password) {
            $_SESSION['usuario'] = $usuario;
            header("Location: index.php");
            exit();
        } else {
            $error = "Usuario o contrase�a incorrectos";
        }
    } else {
        $error = "Por favor ingresa usuario y contrase�a";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - Chat</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <div class="login-container">
        <h1>Ingresa al Chat</h1>
        
        <?php if (isset($error)): ?>
            <div class="error-message"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <input type="text" name="usuario" placeholder="Usuario" required>
            <input type="password" name="password" placeholder="Contrase�a" required>
            <button type="submit">Entrar al chat</button>
        </form>
        
        <div class="usuarios-info">
            <p><strong>Usuarios de prueba:</strong></p>
            <p>Usuario: usuario1 - Contrase�a: pass1</p>
            <p>Usuario: usuario2 - Contrase�a: pass2</p>
        </div>
    </div>
</body>
</html>