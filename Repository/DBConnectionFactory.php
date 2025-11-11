<?php
require_once 'IDbConnectionFactory.php';

class DBConnectionFactory implements IDbConnectionFactory {

    
    private $host = "localhost";
    private $database = "proyecto_sitios";
    private $user = "usuario";
    private $password = "contraseña";
    private $charset = "utf8mb4";

    public function createConnection() {
        try {
            $string_conexion = "mysql:host={$this->host};dbname={$this->database};charset={$this->charset}";

            $pdo = new PDO($string_conexion, $this->user, $this->password);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            return $pdo;

        } catch (PDOException $e) {
            die("Error al conectar a la base de datos: " . $e->getMessage());
        }
    }
}
?>
