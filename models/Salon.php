<?php
class Salon {
    public $id;
    public $nombre;
    public $descripcion;
    public $capacidad;
    public $activo;
    public $foto;

    public function __construct($id, $nombre, $descripcion, $capacidad, $activo, $foto) {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->descripcion = $descripcion;
        $this->capacidad = $capacidad;
        $this->activo = $activo;
        $this->foto = $foto;
    }
}
?>