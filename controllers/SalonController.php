<?php
require_once __DIR__ . '/../config/conexion.php';

class SalonController {

    private $base_url = 'http://localhost:8080/proyecto_monolitico/index.php';

    private function iniciarSesion() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function dashboard() {
        $this->iniciarSesion();

        if (!isset($_SESSION['usuario_rol']) || $_SESSION['usuario_rol'] !== 'admin') {
            header("Location: " . $this->base_url . "?action=login");
            exit();
        }

        $conexion = conectarBD();
        $sql = "SELECT * FROM salones";
        $res = mysqli_query($conexion, $sql);

        $salones = [];
        while ($row = mysqli_fetch_assoc($res)) {
            $salones[] = $row;
        }

        mysqli_close($conexion);
        include __DIR__ . '/../views/admin_dashboard.php';
    }

    public function crear() {
        $this->iniciarSesion();

        if ($_SESSION['usuario_rol'] !== 'admin') {
            header("Location: " . $this->base_url . "?action=login");
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            $nombre = trim($_POST['nombre']);
            $descripcion = trim($_POST['descripcion']);
            $capacidad = intval($_POST['capacidad']);
            $activo = 1;
            $foto = '';

            $conexion = conectarBD();
            $sql = "INSERT INTO salones (nombre, descripcion, capacidad, activo, foto)
                    VALUES (?, ?, ?, ?, ?)";
            $stmt = mysqli_prepare($conexion, $sql);
            mysqli_stmt_bind_param($stmt, "ssiss", $nombre, $descripcion, $capacidad, $activo, $foto);
            mysqli_stmt_execute($stmt);

            header("Location: " . $this->base_url . "?action=admin_dashboard&msg=Salón creado.");
            exit();
        }

        include __DIR__ . '/../views/admin_crear_salon.php';
    }

    public function editar($id) {
        $this->iniciarSesion();

        if ($_SESSION['usuario_rol'] !== 'admin') {
            header("Location: " . $this->base_url . "?action=login");
            exit();
        }

        $conexion = conectarBD();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $nombre = trim($_POST['nombre']);
            $descripcion = trim($_POST['descripcion']);
            $capacidad = intval($_POST['capacidad']);
            $activo = isset($_POST['activo']) ? 1 : 0;

            $sql = "UPDATE salones SET nombre=?, descripcion=?, capacidad=?, activo=? WHERE id=?";
            $stmt = mysqli_prepare($conexion, $sql);
            mysqli_stmt_bind_param($stmt, "ssiii", $nombre, $descripcion, $capacidad, $activo, $id);
            mysqli_stmt_execute($stmt);

            header("Location: " . $this->base_url . "?action=admin_dashboard&msg=Salón actualizado.");
            exit();

        } else {

            $sql = "SELECT * FROM salones WHERE id=?";
            $stmt = mysqli_prepare($conexion, $sql);
            mysqli_stmt_bind_param($stmt, "i", $id);
            mysqli_stmt_execute($stmt);
            $res = mysqli_stmt_get_result($stmt);
            $salon = mysqli_fetch_assoc($res);

            include __DIR__ . '/../views/admin_editar_salon.php';
        }

        mysqli_close($conexion);
    }

    public function catalogo() {
        $this->iniciarSesion();

        // Obtener salones activos
        $conexion = conectarBD();
        $sql = "SELECT * FROM salones WHERE activo=1";
        $res = mysqli_query($conexion, $sql);

        $salones = [];
        while ($row = mysqli_fetch_assoc($res)) {
            $salones[] = $row;
        }

        mysqli_close($conexion);

        include __DIR__ . '/../views/cliente_catalogo.php';
    }
}
?>
