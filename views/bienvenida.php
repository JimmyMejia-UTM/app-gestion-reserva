<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../index.php?action=login");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Bienvenido - UTM</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>
    
    <img src="../images/header_curso.png" alt="Desarrollo de aplicaciones web - Ing. Oscar López Gorozabel" style="width:100%; height:auto; display:block;">
    
 
    <img src="../images/logo_utm.png" alt="Universidad Técnica de Manabí - Fundada en 1952" style="width:250px; height:auto; margin:20px auto; display:block; border:1px solid #ccc;">
    
    <h1>¡Bienvenido, <?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?>!</h1>
    <p>Email: <?php echo htmlspecialchars($_SESSION['usuario_email']); ?></p>
    
    <p><a href="../index.php?action=logout">Cerrar Sesión</a></p>
</body>
</html>