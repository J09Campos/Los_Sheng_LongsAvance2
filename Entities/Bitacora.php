<?php
class Bitacora{
 // Se crean los atributos necesarios
    public $Id;

    public $Fecha;

    public $Usuario;

    public $Accion;

    public $Descripcion;

    public $Mensaje;

    // Getters
    public function getId() {
        return $this->Id;
    }

    public function getFecha() {
        return $this->Fecha;
    }

    public function getUsuario() {
        return $this->Usuario;
    }

    public function getAccion() {
        return $this->Accion;
    }

    public function getDescripcion() {
        return $this->Descripcion;
    }

    public function getMensaje() {
        return $this->Mensaje;
    }

    // Setters
    public function setId($Id) {
        $this->Id = $Id;
    }

    public function setFecha($Fecha) {
        $this->Fecha = $Fecha;
    }

    public function setUsuario($Usuario) {
        $this->Usuario = $Usuario;
    }

    public function setAccion($Accion) {
        $this->Accion = $Accion;
    }

    public function setDescripcion($Descripcion) {
        $this->Descripcion = $Descripcion;
    }

    public function setMensaje($Mensaje) {
        $this->Mensaje = $Mensaje;
    }
}

?>