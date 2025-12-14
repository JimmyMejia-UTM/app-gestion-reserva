<?php
$msg = $_GET['msg'] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Catálogo de Salones</title>
    <link rel="stylesheet" href="/proyecto_monolitico/css/styles.css">
</head>
<body>

<img src="/proyecto_monolitico/images/header_curso.png" style="width:100%; display:block;">
<img src="/proyecto_monolitico/images/logo_utm.png" style="width:250px; display:block; margin:auto;">

<h1>Catálogo de Salones Disponibles</h1>

<?php if ($msg) echo "<p style='color: green;'>$msg</p>"; ?>

<p><a href="/proyecto_monolitico/index.php?action=logout">Cerrar Sesión</a></p>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>Nombre</th>
        <th>Descripción</th>
        <th>Capacidad</th>
        <th>Foto</th>
        <th>Acción</th>
    </tr>

    <?php foreach ($salones as $s): ?>
    <tr>
        <td><?= htmlspecialchars($s['nombre']) ?></td>
        <td><?= htmlspecialchars($s['descripcion']) ?></td>
        <td><?= htmlspecialchars($s['capacidad']) ?></td>
        <td>
            <?php if (!empty($s['foto'])): ?>
                <img src="/proyecto_monolitico/uploads/<?= $s['foto'] ?>" width="120">
            <?php else: ?>
                <em>Sin foto</em>
            <?php endif; ?>
        </td>
        <td>
            <a href="/proyecto_monolitico/index.php?action=cliente_reservar&salon_id=<?= $s['id'] ?>">Reservar</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

</body>
</html>
