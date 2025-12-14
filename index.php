<?php
session_start();

require_once __DIR__ . '/controllers/UsuarioController.php';
require_once __DIR__ . '/controllers/SalonController.php';
require_once __DIR__ . '/controllers/ReservaController.php';

$usuarioController = new UsuarioController();
$salonController   = new SalonController();
$reservaController = new ReservaController();

$action = $_GET['action'] ?? 'login';

switch ($action) {

    case 'login':
        $usuarioController->login();
        break;

    case 'logout':
        $usuarioController->logout();
        break;

    case 'cliente_catalogo':
        $salonController->catalogo();
        break;

    case 'cliente_reservar':
        $reservaController->reservar($_GET['salon_id'] ?? null);
        break;

    case 'cliente_mis_reservas':
        $reservaController->mis_reservas();
        break;

    case 'cliente_editar_reserva':
        $reservaController->editar($_GET['id'] ?? null);
        break;

    case 'cliente_actualizar_reserva':
        $reservaController->actualizar($_GET['id'] ?? null);
        break;

    case 'cliente_cancelar_reserva':
        $reservaController->cancelar_reserva($_GET['id'] ?? null);
        break;

    /* ===== ADMIN ===== */
    case 'admin_gestionar_reservas':
        $reservaController->gestionar();
        break;

    case 'admin_actualizar_estado':
        $reservaController->actualizar_estado(
            $_GET['reserva_id'] ?? null,
            $_GET['estado'] ?? ''
        );
        break;

    default:
        echo "<h2 style='color:red; text-align:center;'>Acción no válida</h2>";
        break;
}
