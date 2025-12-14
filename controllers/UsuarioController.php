<?php
require_once __DIR__ . '/../config/conexion.php';

class UsuarioController {

    private $base_url = 'http://localhost:8080/proyecto_monolitico/index.php';

    private function iniciarSesion() {
        
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function registrar() {
        $this->iniciarSesion();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = trim($_POST['nombre'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = md5(trim($_POST['contrasena'] ?? ''));
            $rol = "cliente";

            if (empty($nombre) || empty($email) || empty($_POST['contrasena'])) {
                header("Location: " . $this->base_url . "?action=registrar&msg=Campos obligatorios.");
                exit();
            }

            $conexion = conectarBD();
            $sql = "INSERT INTO usuarios (nombre, email, contrasena, rol) VALUES (?, ?, ?, ?)";
            $stmt = mysqli_prepare($conexion, $sql);
            mysqli_stmt_bind_param($stmt, "ssss", $nombre, $email, $password, $rol);

            if (!mysqli_stmt_execute($stmt)) {
                header("Location: " . $this->base_url . "?action=registrar&msg=Email ya registrado.");
                exit();
            }

            header("Location: " . $this->base_url . "?action=login&msg=Registro exitoso.");
            exit();
        }

        include __DIR__ . '/../views/registro.php';
    }

    public function login() {
        $this->iniciarSesion();
        $msg = $_GET['msg'] ?? '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $pass = md5(trim($_POST['contrasena'] ?? ''));

            $conexion = conectarBD();
            $sql = "SELECT * FROM usuarios WHERE email = ? AND contrasena = ?";
            $stmt = mysqli_prepare($conexion, $sql);
            if (!$stmt) {
                // error en consulta
                die("Error en consulta: " . mysqli_error($conexion));
            }
            mysqli_stmt_bind_param($stmt, "ss", $email, $pass);
            mysqli_stmt_execute($stmt);
            $res = mysqli_stmt_get_result($stmt);

            if ($res && mysqli_num_rows($res) > 0) {
                $u = mysqli_fetch_assoc($res);

                $_SESSION['usuario_id'] = $u['id'];
                $_SESSION['usuario_nombre'] = $u['nombre'];
                $_SESSION['usuario_email'] = $u['email'];
                $_SESSION['usuario_rol'] = $u['rol'];

                if ($u['rol'] === "admin") {
                    header("Location: " . $this->base_url . "?action=admin_dashboard");
                } else {
                    header("Location: " . $this->base_url . "?action=cliente_catalogo");
                }
                exit();
            }

            $msg = "Credenciales inválidas.";
        }

        include __DIR__ . '/../views/login.php';
    }

    public function logout() {
        $this->iniciarSesion();
        // limpiar sesión
        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        session_destroy();
        header("Location: " . $this->base_url . "?action=login");
        exit();
    }
}
?>
