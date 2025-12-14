<?php
$msg = $_GET['msg'] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mis Reservas</title>
    <link rel="stylesheet" href="/proyecto_monolitico/css/styles.css">
</head>
<body>

<img src="/proyecto_monolitico/images/header_curso.png" style="width:100%;">
<img src="/proyecto_monolitico/images/logo_utm.png" style="width:250px; display:block; margin:auto;">

<h1>Mis Reservas</h1>

<?php if ($msg): ?>
    <p style="color:green; text-align:center;"><?= htmlspecialchars($msg) ?></p>
<?php endif; ?>

<p>
    <a href="/proyecto_monolitico/index.php?action=cliente_catalogo">Volver al catálogo</a> |
    <a href="/proyecto_monolitico/index.php?action=logout">Cerrar sesión</a>
</p>

<table border="1" cellpadding="8" cellspacing="0" width="100%">
    <tr>
        <th>Salón</th>
        <th>Fecha</th>
        <th>Horario</th>
        <th>Contacto</th>
        <th>Estado</th>
        <th>Acciones</th>
    </tr>

    <?php if (empty($reservas)): ?>
        <tr>
            <td colspan="6" style="text-align:center;">No tienes reservas registradas</td>
        </tr>
    <?php else: ?>
        <?php foreach ($reservas as $r): ?>
            <tr>
                <td><?= htmlspecialchars($r['salon_nombre']) ?></td>
                <td><?= htmlspecialchars($r['fecha']) ?></td>
                <td><?= htmlspecialchars($r['horario_inicio']) ?> - <?= htmlspecialchars($r['horario_fin']) ?></td>
                <td><?= htmlspecialchars($r['contacto']) ?></td>
                <td><?= htmlspecialchars($r['estado']) ?></td>
                <td>
                    <?php if ($r['estado'] === 'pendiente'): ?>
                        <a href="/proyecto_monolitico/index.php?action=cliente_editar_reserva&id=<?= $r['id'] ?>">
                            ✏ Editar
                        </a>
                        |
                        <a href="/proyecto_monolitico/index.php?action=cliente_cancelar_reserva&id=<?= $r['id'] ?>"
                           onclick="return confirm('¿Desea cancelar esta reserva?')">
                            ❌ Cancelar
                        </a>
                    <?php else: ?>
                        <em>No editable</em>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php endif; ?>
</table>

</body>
</html>
