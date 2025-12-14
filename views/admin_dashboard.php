<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Administrador</title>

    <!-- CSS CORRECTO -->
    <link rel="stylesheet" href="/proyecto_monolitico/css/styles.css">
</head>

<body>

<img src="/proyecto_monolitico/images/header_curso.png">
<img src="/proyecto_monolitico/images/logo_utm.png">


    <h1>Dashboard Administrador</h1>

    <nav>
        <a href="index.php?action=admin_crear_salon">Crear Nuevo Salón</a> |
        <a href="index.php?action=admin_gestionar_reservas">Gestionar Reservas</a> |
        <a href="index.php?action=logout">Cerrar Sesión</a>
    </nav>

    <h2>Lista de Salones</h2>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Descripción</th>
            <th>Capacidad</th>
            <th>Activo</th>
            <th>Acciones</th>
        </tr>

        <?php foreach ($salones as $s): ?>
        <tr>
            <td><?= $s['id'] ?></td>
            <td><?= $s['nombre'] ?></td>
            <td><?= $s['descripcion'] ?></td>
            <td><?= $s['capacidad'] ?></td>
            <td><?= $s['activo'] ? 'Sí' : 'No' ?></td>
            <td>
                <a href="index.php?action=admin_editar_salon&id=<?= $s['id'] ?>">Editar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

</body>
</html>
