<?php
class Marcas 
{
    // Se crean los atributos necesarios
    public $Id_Marca;

    public $Identificacion;

    public $Id_Area;

    public $Descripcion;

    public $Tipo_Marca;

    public $Mensaje;

    // Se realiza el obtener y el enviar de los atributos

    // Id_Marca
    public function getId_Marca(){
        return $this->$Id_Marca;
    }
    public function setId_Marca($Id_Marca){
        $this->$Id_Marca;
        return $this;
    }
    //Identificacion
      public function getIdentificacion(){
        return $this->$Identificacion;
    }
    public function setIdentificacion($Identificacion){
        $this->$Identificacion;
        return $this;
    }
    // Id_Area
      public function getId_Area(){
        return $this->$Id_Area;
    }
    public function setId_Area($Id_Area){
        $this->$Id_Area;
        return $this;
    }
    // Descripcion
      public function getDescripcion(){
        return $this->$Descripcion;
    }
    public function setDescripcion($Descripcion){
        $this->$Descripcion;
        return $this;
    }
    // Tipo_Marca
      public function getTipo_Marca(){
        return $this->$Tipo_Marca;
    }
    public function setTipo_Marca($Tipo_Marca){
        $this->$Tipo_Marca;
        return $this;
    }
    // Mensaje
     public function getMensaje(){
        return $this->$Mensaje;
    }
    public function setMensaje($Mensaje){
        $this->$Mensaje;
        return $this;
    }

}

?>