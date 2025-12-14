<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Salón - UTM</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>
    <img src="../images/header_curso.png" alt="Desarrollo de aplicaciones web - Ing. Oscar López Gorozabel" style="width:100%; height:auto; display:block;">
    <img src="../images/logo_utm.png" alt="Universidad Técnica de Manabí - Fundada en 1952" style="width:250px; height:auto; margin:20px auto; display:block; border:1px solid #ccc;">
    
    <h1>Crear Nuevo Salón</h1>
    <form action="../index.php?action=admin_crear_salon" method="POST">
        <label for="nombre">Nombre:</label><br>
        <input type="text" id="nombre" name="nombre" required><br><br>
        
        <label for="descripcion">Descripción:</label><br>
        <textarea id="descripcion" name="descripcion" required></textarea><br><br>
        
        <label for="capacidad">Capacidad:</label><br>
        <input type="number" id="capacidad" name="capacidad" required><br><br>
        
        <input type="submit" value="Crear">
    </form>
    
    <p><a href="../index.php?action=admin_dashboard">Volver al Dashboard</a></p>
</body>
</html>