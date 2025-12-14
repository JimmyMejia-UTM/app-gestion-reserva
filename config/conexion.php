<?php
function conectarBD() {
    $servidor = "localhost:3307";
    $usuario_bd = "root";
    $contrasena_bd = "";
    $nombre_bd = "bd_usuarios";

    $conexion = mysqli_connect($servidor, $usuario_bd, $contrasena_bd, $nombre_bd);

    if (!$conexion) {
        die("Error conexión: " . mysqli_connect_error());
    }

    return $conexion;
}
?>
