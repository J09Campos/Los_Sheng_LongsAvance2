<?php
class Permiso {

    public $ID_Permiso;
    public $Identificacion;
    public $ID_Horario;
    public $Fecha_Inicio;
    public $Fecha_Fin;
    public $Hora_Inicio;
    public $Hora_Fin;
    public $ID_Motivo;
    public $Observaciones;
    public $AdjuntoUrl;
    public $Estado;
    public $Mensaje;

    // Getters y Setters

    public function getID_Permiso() {
        return $this->ID_Permiso;
    }

    public function setID_Permiso($ID_Permiso) {
        $this->ID_Permiso = $ID_Permiso;
    }

    public function getIdentificacion() {
        return $this->Identificacion;
    }

    public function setIdentificacion($Identificacion) {
        $this->Identificacion = $Identificacion;
    }

    public function getID_Horario() {
        return $this->ID_Horario;
    }

    public function setID_Horario($ID_Horario) {
        $this->ID_Horario = $ID_Horario;
    }

    public function getFecha_Inicio() {
        return $this->Fecha_Inicio;
    }

    public function setFecha_Inicio($Fecha_Inicio) {
        $this->Fecha_Inicio = $Fecha_Inicio;
    }

    public function getFecha_Fin() {
        return $this->Fecha_Fin;
    }

    public function setFecha_Fin($Fecha_Fin) {
        $this->Fecha_Fin = $Fecha_Fin;
    }

    public function getHora_Inicio() {
        return $this->Hora_Inicio;
    }

    public function setHora_Inicio($Hora_Inicio) {
        $this->Hora_Inicio = $Hora_Inicio;
    }

    public function getHora_Fin() {
        return $this->Hora_Fin;
    }

    public function setHora_Fin($Hora_Fin) {
        $this->Hora_Fin = $Hora_Fin;
    }

    public function getID_Motivo() {
        return $this->ID_Motivo;
    }

    public function setID_Motivo($ID_Motivo) {
        $this->ID_Motivo = $ID_Motivo;
    }

    public function getObservaciones() {
        return $this->Observaciones;
    }

    public function setObservaciones($Observaciones) {
        $this->Observaciones = $Observaciones;
    }

    public function getAdjuntoUrl() {
        return $this->AdjuntoUrl;
    }

    public function setAdjuntoUrl($AdjuntoUrl) {
        $this->AdjuntoUrl = $AdjuntoUrl;
    }

    public function getEstado() {
        return $this->Estado;
    }

    public function setEstado($Estado) {
        $this->Estado = $Estado;
    }

    public function getMensaje() {
        return $this->Mensaje;
    }

    public function setMensaje($Mensaje) {
        $this->Mensaje = $Mensaje;
    }
}
?>