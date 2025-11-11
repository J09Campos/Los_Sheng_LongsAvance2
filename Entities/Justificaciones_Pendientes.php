<?php

class Justificaciones_Pendientes{

    public $Id_Justificacion;
    public $Id_Inconsistencia; 
    public $Motivo;
    public $Descripcion;
    public $Adjunto;
    public $Estado;
    public $Mensaje;
    public $Fecha_Registro;

    public function getId_Justificacion() {
        return $this->Id_Justificacion;
    }

    public function setId_Justificacion($Id_Justificacion) {
        $this->Id_Justificacion = $Id_Justificacion;
    }

    public function getId_Inconsistencia() {
        return $this->Id_Inconsistencia;
    }

    public function setId_Inconsistencia($Id_Inconsistencia) {
        $this->Id_Inconsistencia = $Id_Inconsistencia;
    }

    public function getMotivo() {
        return $this->Motivo;
    }

    public function setMotivo($Motivo) {
        $this->Motivo = $Motivo;
    }

    public function getDescripcion() {
        return $this->Descripcion;
    }

    public function setDescripcion($Descripcion) {
        $this->Descripcion = $Descripcion;
    }

    public function getAdjunto() {
        return $this->Adjunto;
    }

    public function setAdjunto($Adjunto) {
        $this->Adjunto = $Adjunto;
    }

    public function getEstado() {
        return $this->Estado;
    }

    public function setEstado($Estado) {
        $this->Estado = $Estado;
    }
    public function getEMensaje() {
        return $this->Mensaje;
    }

    public function setMensaje($Mensaje) {
        $this->Mensaje = $Mensaje;
    }

        public function getFecha() {
        return $this->Fecha_Registro;
    }

    public function setFecha($Fecha_Registro) {
        $this->Fecha_Registro = $Fecha_Registro;
    }
}

?>