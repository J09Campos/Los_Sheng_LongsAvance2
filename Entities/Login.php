<?php
class Login 
{

    // Variables de Trabajo
    
    public $Identificacion;
    public $Nombre_Completo;
    public $Contrasena;
    public $Rol;
    public $Mensaje;


    // Identificacion

    public function getIdentificacion() {
        return $this->Identificacion;
    }

    public function setIdentificacion($Identificacion) {
        $this->Identificacion = $Identificacion;
        return $this;
    }

    // Nombre_Completo

    public function getNombre_Completo() {
        return $this->Nombre_Completo;
    }

    public function setNombre_Completo($Nombre_Completo) {
        $this->Nombre_Completo = $Nombre_Completo;
        return $this;
    }

    // Contrasena

    public function getContrasena() {
        return $this->Contrasena;
    }

    public function setContrasena($Contrasena) {
        $this->Contrasena = $Contrasena;
        return $this;
    }

    // Rol

    public function getRol() {
        return $this->Rol;
    }

    public function setRol($Rol) {
        $this->Rol = $Rol;
        return $this;
    }

    // Mensaje

    public function getMensaje() {
        return $this->Mensaje;
    }

    public function setMensaje($Mensaje) {
        $this->Mensaje = $Mensaje;
        return $this;
    }
}
?>
