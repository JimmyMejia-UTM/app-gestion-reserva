<?php $msg = $_GET['msg'] ?? ''; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestionar Reservas</title>
    <link rel="stylesheet" href="/proyecto_monolitico/css/styles.css">
</head>
<body>

<img src="/proyecto_monolitico/images/header_curso.png" style="width:100%;">
<img src="/proyecto_monolitico/images/logo_utm.png" style="width:250px; display:block; margin:auto;">

<h1>Gestión de Reservas</h1>

<?php if ($msg): ?>
<p style="color:green; text-align:center;"><?= htmlspecialchars($msg) ?></p>
<?php endif; ?>

<table border="1" cellpadding="8" cellspacing="0">
<tr>
    <th>ID</th>
    <th>Salón</th>
    <th>Cliente</th>
    <th>Fecha</th>
    <th>Inicio</th>
    <th>Fin</th>
    <th>Estado</th>
    <th>Acciones</th>
</tr>

<?php foreach ($reservas as $r): ?>
<tr>
    <td><?= $r['id'] ?></td>
    <td><?= htmlspecialchars($r['salon_nombre']) ?></td>
    <td><?= htmlspecialchars($r['cliente_nombre']) ?></td>
    <td><?= $r['fecha'] ?></td>
    <td><?= $r['horario_inicio'] ?></td>
    <td><?= $r['horario_fin'] ?></td>
    <td><?= $r['estado'] ?></td>
    <td>
        <a href="/proyecto_monolitico/index.php?action=admin_actualizar_estado&id=<?= $r['id'] ?>&estado=confirmada">
            Confirmar
        </a> |
        <a href="/proyecto_monolitico/index.php?action=admin_actualizar_estado&id=<?= $r['id'] ?>&estado=rechazada">
            Rechazar
        </a> |
        <a href="/proyecto_monolitico/index.php?action=admin_actualizar_estado&id=<?= $r['id'] ?>&estado=cancelada">
            Cancelar
        </a>
    </td>
</tr>
<?php endforeach; ?>

</table>

</body>
</html>
