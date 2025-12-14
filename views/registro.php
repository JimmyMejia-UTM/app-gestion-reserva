<?php
$msg = $_GET['msg'] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Usuario - UTM</title>
    <link rel="stylesheet" href="/proyecto_monolitico/css/styles.css">
</head>
<body>

<img src="/proyecto_monolitico/images/header_curso.png" style="width:100%; display:block;">
<img src="/proyecto_monolitico/images/logo_utm.png" style="width:250px; display:block; margin:auto;">

<h1>Formulario de Registro</h1>
<?php if ($msg) echo "<p style='color: red;'>$msg</p>"; ?>

<form action="/proyecto_monolitico/index.php?action=registrar" method="POST">

    <label>Nombre:</label><br>
    <input type="text" name="nombre" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" required><br><br>

    <label>Contraseña:</label><br>
    <input type="password" name="contrasena" required><br><br>

    <input type="submit" value="Registrarse">

</form>

<p>
    <a href="/proyecto_monolitico/index.php?action=login">¿Ya tienes cuenta? Inicia sesión</a>
</p>

</body>
</html>
