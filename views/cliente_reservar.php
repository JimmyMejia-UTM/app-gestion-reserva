<?php
$msg = $_GET['msg'] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reservar Salón</title>
    <link rel="stylesheet" href="/proyecto_monolitico/css/styles.css">
</head>
<body>

<h1>Reservar Salón: <?= htmlspecialchars($salon['nombre']) ?></h1>

<?php if ($msg) echo "<p style='color:red;'>$msg</p>"; ?>

<form method="POST" action="/proyecto_monolitico/index.php?action=cliente_reservar&salon_id=<?= $salon['id'] ?>">

    <label>Fecha:</label><br>
    <input type="date" name="fecha" required><br><br>

    <label>Hora Inicio:</label><br>
    <input type="time" name="inicio" required><br><br>

    <label>Hora Fin:</label><br>
    <input type="time" name="fin" required><br><br>

    <label>Contacto:</label><br>
    <textarea name="contacto" required></textarea><br><br>

    <button type="submit">Solicitar Reserva</button>
</form>

<br>
<a href="/proyecto_monolitico/index.php?action=cliente_catalogo">Volver al catálogo</a>

</body>
</html>
