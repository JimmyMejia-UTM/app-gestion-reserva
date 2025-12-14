<?php
$msg = $_GET['msg'] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - UTM</title>
    <link rel="stylesheet" href="/proyecto_monolitico/css/styles.css">
</head>
<body>

<img src="/proyecto_monolitico/images/header_curso.png" style="width:100%; display:block;">
<img src="/proyecto_monolitico/images/logo_utm.png" style="width:250px; display:block; margin:auto;">

<h1>Iniciar Sesión</h1>

<?php if ($msg) echo "<p style='color: red;'>$msg</p>"; ?>

<form action="/proyecto_monolitico/index.php?action=login" method="POST">
    <label for="email">Email:</label><br>
    <input type="email" id="email" name="email" required><br><br>

    <label for="contrasena">Contraseña:</label><br>
    <input type="password" id="contrasena" name="contrasena" required><br><br>

    <input type="submit" value="Iniciar Sesión">
</form>

<p><a href="/proyecto_monolitico/index.php?action=registrar">¿No tienes cuenta? Regístrate</a></p>

</body>
</html>
