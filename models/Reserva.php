<?php
require_once __DIR__ . '/../config/conexion.php';

class Reserva
{
    public static function crear($usuario_id, $salon_id, $fecha, $hora_inicio, $hora_fin, $contacto)
    {
        $db = conectarBD();
        $sql = "INSERT INTO reservas (usuario_id, salon_id, fecha, hora_inicio, hora_fin, contacto) 
                VALUES (?,?,?,?,?,?)";
        $stmt = $db->prepare($sql);
        return $stmt->execute([$usuario_id, $salon_id, $fecha, $hora_inicio, $hora_fin, $contacto]);
    }

    public static function obtenerPorUsuario($usuario_id)
    {
        $db = conectarBD();
        $sql = "SELECT r.*, s.nombre AS salon_nombre
                FROM reservas r
                INNER JOIN salones s ON r.salon_id = s.id
                WHERE r.usuario_id = ?";
        $stmt = $db->prepare($sql);
        $stmt->execute([$usuario_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
