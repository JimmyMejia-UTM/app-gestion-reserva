<?php
require_once __DIR__ . '/../config/conexion.php';

class ReservaController {

    private $base_url = 'http://localhost:8080/proyecto_monolitico/index.php';

    private function iniciarSesion() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function catalogo() {
        $this->iniciarSesion();

        if (!isset($_SESSION['usuario_rol']) || $_SESSION['usuario_rol'] !== 'cliente') {
            header("Location: $this->base_url?action=login");
            exit();
        }

        $conexion = conectarBD();
        $res = mysqli_query($conexion, "SELECT * FROM salones WHERE activo = 1");
        $salones = mysqli_fetch_all($res, MYSQLI_ASSOC);

        include __DIR__ . '/../views/cliente_catalogo.php';
    }

    public function reservar($salon_id) {
        $this->iniciarSesion();

        if (!isset($_SESSION['usuario_id'])) {
            header("Location: $this->base_url?action=login");
            exit();
        }

        $conexion = conectarBD();

        $stmt = mysqli_prepare($conexion, "SELECT * FROM salones WHERE id=?");
        mysqli_stmt_bind_param($stmt, "i", $salon_id);
        mysqli_stmt_execute($stmt);
        $salon = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $fecha = $_POST['fecha'];
            $inicio = $_POST['inicio'];
            $fin = $_POST['fin'];
            $contacto = $_POST['contacto'];
            $cliente_id = $_SESSION['usuario_id'];

            if (!$fecha || !$inicio || !$fin || !$contacto) {
                header("Location: $this->base_url?action=cliente_reservar&salon_id=$salon_id&msg=Complete todos los campos");
                exit();
            }

            $estado = 'pendiente';

            $insert = mysqli_prepare($conexion,
                "INSERT INTO reservas (salon_id, cliente_id, fecha, horario_inicio, horario_fin, contacto, estado)
                 VALUES (?,?,?,?,?,?,?)"
            );

            mysqli_stmt_bind_param($insert, "iisssss",
                $salon_id, $cliente_id, $fecha, $inicio, $fin, $contacto, $estado
            );

            mysqli_stmt_execute($insert);

            header("Location: $this->base_url?action=cliente_mis_reservas&msg=Reserva registrada correctamente");
            exit();
        }

        include __DIR__ . '/../views/cliente_reservar.php';
    }

    public function mis_reservas() {
        $this->iniciarSesion();

        $cliente_id = $_SESSION['usuario_id'];
        $conexion = conectarBD();

        $stmt = mysqli_prepare($conexion,
            "SELECT r.*, s.nombre AS salon_nombre
             FROM reservas r
             JOIN salones s ON r.salon_id = s.id
             WHERE r.cliente_id = ?
             ORDER BY r.fecha DESC"
        );

        mysqli_stmt_bind_param($stmt, "i", $cliente_id);
        mysqli_stmt_execute($stmt);
        $reservas = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);

        include __DIR__ . '/../views/cliente_mis_reservas.php';
    }

    public function editar($id) {
        $this->iniciarSesion();

        $cliente_id = $_SESSION['usuario_id'];
        $conexion = conectarBD();

        // Reserva
        $stmt = mysqli_prepare($conexion,
            "SELECT * FROM reservas WHERE id=? AND cliente_id=?"
        );
        mysqli_stmt_bind_param($stmt, "ii", $id, $cliente_id);
        mysqli_stmt_execute($stmt);
        $reserva = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

        if (!$reserva) {
            header("Location: $this->base_url?action=cliente_mis_reservas");
            exit();
        }

        $stmt2 = mysqli_prepare($conexion,
            "SELECT * FROM salones WHERE id=?"
        );
        mysqli_stmt_bind_param($stmt2, "i", $reserva['salon_id']);
        mysqli_stmt_execute($stmt2);
        $salon = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt2));

        include __DIR__ . '/../views/cliente_editar_reserva.php';
    }

    public function actualizar($id) {
        $this->iniciarSesion();

        $conexion = conectarBD();
        $cliente_id = $_SESSION['usuario_id'];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $fecha = $_POST['fecha'];
            $inicio = $_POST['inicio'];
            $fin = $_POST['fin'];
            $contacto = $_POST['contacto'];

            $stmt = mysqli_prepare($conexion,
                "UPDATE reservas
                 SET fecha=?, horario_inicio=?, horario_fin=?, contacto=?, estado='pendiente'
                 WHERE id=? AND cliente_id=?"
            );

            mysqli_stmt_bind_param($stmt, "ssssii",
                $fecha, $inicio, $fin, $contacto, $id, $cliente_id
            );

            mysqli_stmt_execute($stmt);

            header("Location: $this->base_url?action=cliente_mis_reservas&msg=Reserva actualizada correctamente");
            exit();
        }
    }

    public function cancelar_reserva($id) {
        $this->iniciarSesion();

        $cliente_id = $_SESSION['usuario_id'];
        $conexion = conectarBD();

        $stmt = mysqli_prepare($conexion,
            "UPDATE reservas SET estado='cancelada'
             WHERE id=? AND cliente_id=?"
        );

        mysqli_stmt_bind_param($stmt, "ii", $id, $cliente_id);
        mysqli_stmt_execute($stmt);

        header("Location: $this->base_url?action=cliente_mis_reservas&msg=Reserva cancelada");
        exit();
    }

    public function gestionar() {
        $this->iniciarSesion();

        if ($_SESSION['usuario_rol'] !== 'admin') {
            header("Location: $this->base_url?action=login");
            exit();
        }

        $conexion = conectarBD();

        $sql = "SELECT r.*, s.nombre AS salon_nombre, u.nombre AS cliente_nombre
                FROM reservas r
                JOIN salones s ON s.id = r.salon_id
                JOIN usuarios u ON u.id = r.cliente_id
                ORDER BY r.fecha DESC";

        $res = mysqli_query($conexion, $sql);
        $reservas = mysqli_fetch_all($res, MYSQLI_ASSOC);

        include __DIR__ . '/../views/admin_gestionar_reservas.php';
    }

    public function actualizar_estado($id, $estado) {
        $this->iniciarSesion();

        $conexion = conectarBD();

        $stmt = mysqli_prepare($conexion,
            "UPDATE reservas SET estado=? WHERE id=?"
        );

        mysqli_stmt_bind_param($stmt, "si", $estado, $id);
        mysqli_stmt_execute($stmt);

        header("Location: $this->base_url?action=admin_gestionar_reservas");
        exit();
    }
}
