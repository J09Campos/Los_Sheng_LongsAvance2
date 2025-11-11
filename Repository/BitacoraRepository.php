<?php
class BitacoraRepository {
      private $guardar_conexion;

    public function __construct(PDO $guardar_conexion)
    {
        $this->guardar_conexion = $guardar_conexion;
    }

    public function registrarBitacora(Bitacora $bitacora) {
        try {
            // Llamada al stored procedure
            $stmt = $this->guardar_conexion->prepare("CALL sp_insertar_bitacora(:fecha, :usuario, :accion, :descripcion)");

            $stmt->bindParam(':fecha', $bitacora->Fecha);
            $stmt->bindParam(':usuario', $bitacora->Usuario);
            $stmt->bindParam(':accion', $bitacora->Accion);
            $stmt->bindParam(':descripcion', $bitacora->Descripcion);

            $stmt->execute();
        } catch (PDOException $e) {
            echo "Error registrando en la base de datos: " . $e->getMessage();
        }
    }
}
