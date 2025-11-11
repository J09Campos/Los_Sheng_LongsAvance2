<?php
require_once __DIR__ . '/../Entities/Login.php';


class LoginRepository {

    private $guardar_conexion;

    // Claves
     
    private static $key = "0123456789abcdef";
    private static $iv  = "abcdef0123456789";

    public function __construct(PDO $guardar_conexion) {
        $this->guardar_conexion = $guardar_conexion;
    }

    // Método de Validación login

    public function login($usuario, $contrasena) {

        $contrasenaCifrada = self::encrypt($contrasena);

        try {

            // LLamar al SP

            $MySQLInstruction = $this->guardar_conexion->prepare("CALL SP_Login_Usuario(:p_Usuario, :p_Contrasena, @p_Mensaje, @p_Nombre_Completo, @p_ID_Rol)");

            // Para Vincular Parámetro de SQL a Variable php

            $MySQLInstruction->bindParam(':p_Usuario', $usuario, PDO::PARAM_STR);
            $MySQLInstruction->bindParam(':p_Contrasena', $contrasenaCifrada, PDO::PARAM_STR);

            $MySQLInstruction->execute();
            $MySQLInstruction->closeCursor();

            // Obtener Parámetros de Salida (Ojo Muchachos esto es para los que usan varibles de salida en los SP de MySQL)

            $result_out = $this->guardar_conexion->query("SELECT @p_Mensaje AS Mensaje, @p_Nombre_Completo AS Nombre_Completo, @p_ID_Rol AS Rol")->fetch(PDO::FETCH_ASSOC);

            // Aquí uso la Clase y le asigno las varaibles que me devolvió el SP y devolver el objeto que ocupo

            $login = new Login();
            $login->Identificacion = $usuario;
            $login->Nombre_Completo = $result_out['Nombre_Completo'] ?? '';
            $login->Contrasena = $contrasenaCifrada;
            $login ->Rol = $result_out['Rol'];
            $login->Mensaje = $result_out['Mensaje'] ?? '';

            return $login;

        } catch (PDOException $e) {
            die("Error en login: " . $e->getMessage());
        }
    }

    
    // Método para encriptar

    public static function encrypt($texto) {
        
        if (empty($texto)){

            return $texto;
        } 

        $texto = "\xEF\xBB\xBF" . $texto;

        $cifrar = openssl_encrypt($texto,"AES-128-CBC", self::$key, OPENSSL_RAW_DATA,self::$iv);

        $base64 = base64_encode($cifrar);
        
        $base64 = str_replace(['+', '/', '='], ['-', '_', ''], $base64);

        return $base64;
    }

    // Método para desencriptar

    public static function decrypt($textocifrado) {

        if (empty($textocifrado)){

            return $textocifrado;
        } 

        $base64 = str_replace(['-', '_'], ['+', '/'], $textocifrado);
        switch (strlen($base64) % 4) {
            case 2: $base64 .= "=="; break;
            case 3: $base64 .= "="; break;
        }

        $bytescifrados = base64_decode($base64);

        $textodescifrado = openssl_decrypt($bytescifrados, "AES-128-CBC", self::$key, OPENSSL_RAW_DATA, self::$iv);

        return $textodescifrado;


    }
    
}
?>
