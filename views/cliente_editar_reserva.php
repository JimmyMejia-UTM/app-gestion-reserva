<?php
$msg = $_GET['msg'] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Reserva</title>
    <link rel="stylesheet" href="/proyecto_monolitico/css/styles.css">
</head>
<body>

<img src="/proyecto_monolitico/images/header_curso.png" style="width:100%;">
<img src="/proyecto_monolitico/images/logo_utm.png" style="width:250px; display:block; margin:auto;">

<h1>Editar Reserva del Salón: <?= htmlspecialchars($salon['nombre']) ?></h1>

<?php if ($msg) echo "<p style='color:red;'>$msg</p>"; ?>

<form method="POST" action="/proyecto_monolitico/index.php?action=cliente_actualizar_reserva&id=<?= $reserva['id'] ?>">

    <label>Fecha:</label><br>
    <input type="date" name="fecha" value="<?= $reserva['fecha'] ?>" required><br><br>

    <label>Hora Inicio:</label><br>
    <input type="time" name="horario_inicio" value="<?= $reserva['horario_inicio'] ?>" required><br><br>

    <label>Hora Fin:</label><br>
    <input type="time" name="horario_fin" value="<?= $reserva['horario_fin'] ?>" required><br><br>

    <label>Contacto:</label><br>
    <textarea name="contacto" required><?= $reserva['contacto'] ?></textarea><br><br>

    <button type="submit">Guardar Cambios</button>
</form>

<p>
    <a href="/proyecto_monolitico/index.php?action=cliente_mis_reservas">Volver</a>
</p>

</body>
</html>
