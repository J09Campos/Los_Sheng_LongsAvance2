<?php
class Vacaciones
{
    public $ID_Vacaciones;
    public $Identificacion_Solicitante;
    public $Vac_Fecha_Inicio;   
    public $Vac_Fecha_Fin;        
    public $ID_Estado;             
    public $Observaciones;         

    public function getID_Vacaciones() { return $this->ID_Vacaciones; }

    public function setID_Vacaciones($v) { $this->ID_Vacaciones = $v; return $this; }

    public function getIdentificacion_Solicitante() { return $this->Identificacion_Solicitante; }

    public function setIdentificacion_Solicitante($v) { $this->Identificacion_Solicitante = trim($v); return $this; }

    public function getVac_Fecha_Inicio() { return $this->Vac_Fecha_Inicio; }

    public function setVac_Fecha_Inicio($v) { $this->Vac_Fecha_Inicio = $v; return $this; }

    public function getVac_Fecha_Fin() { return $this->Vac_Fecha_Fin; }

    public function setVac_Fecha_Fin($v) { $this->Vac_Fecha_Fin = $v; return $this; }

    public function getID_Estado() { return $this->ID_Estado; }

    public function setID_Estado($v) { $this->ID_Estado = $v; return $this; }

    public function getObservaciones() { return $this->Observaciones; }
    
    public function setObservaciones($v) { $this->Observaciones = $v; return $this; }

    public static function fromArray(array $row): self
    {
        $v = new self();
        $v->ID_Vacaciones = $row['ID_Vacaciones'] ?? null;
        $v->Vac_Fecha_Inicio = $row['Vac_Fecha_Inicio'] ?? null;
        $v->Vac_Fecha_Fin = $row['Vac_Fecha_Fin'] ?? null;
        $v->ID_Estado = $row['Estado'] ?? null;
        $v->Observaciones = $row['Observaciones'] ?? null;
        return $v;
    }
}