<?php

class Resoluciones
{
    public $ID_Resolucion;
    public $ID_Tipo_Resolucion;
    public $Identificacion_Solicitante;
    public $Fecha_Inicio;
    public $Fecha_Fin;
    public $ID_Estado;
    public $Fecha_Resolucion;
    public $Observaciones;

    public function getID_Resolucion() {
        return $this->ID_Resolucion;
    }

    public function getID_Tipo_Resolucion() {
        return $this->ID_Tipo_Resolucion;
    }

    public function getIdentificacion_Solicitante() {
        return $this->Identificacion_Solicitante;
    }

    public function getFecha_Inicio() {
        return $this->Fecha_Inicio;
    }

    public function getFecha_Fin() {
        return $this->Fecha_Fin;
    }

    public function getID_Estado() {
        return $this->ID_Estado;
    }

    public function getFecha_Resolucion() {
        return $this->Fecha_Resolucion;
    }

    public function getObservaciones() {
        return $this->Observaciones;
    }

    public function getMensaje() {
        return $this->Mensaje;
    }

    public function setID_Resolucion($ID_Resolucion) {
        $this->ID_Resolucion = $ID_Resolucion;
    }

    public function setID_Tipo_Resolucion($ID_Tipo_Resolucion) {
        $this->ID_Tipo_Resolucion = $ID_Tipo_Resolucion;
    }

    public function setIdentificacion_Solicitante($Identificacion_Solicitante) {
        $this->Identificacion_Solicitante = $Identificacion_Solicitante;
    }

    public function setFecha_Inicio($Fecha_Inicio) {
        $this->Fecha_Inicio = $Fecha_Inicio;
    }

    public function setFecha_Fin($Fecha_Fin) {
        $this->Fecha_Fin = $Fecha_Fin;
    }

    public function setID_Estado($ID_Estado) {
        $this->ID_Estado = $ID_Estado;
    }

    public function setFecha_Resolucion($Fecha_Resolucion) {
        $this->Fecha_Resolucion = $Fecha_Resolucion;
    }

    public function setObservaciones($Observaciones) {
        $this->Observaciones = $Observaciones;
    }

}

?>
