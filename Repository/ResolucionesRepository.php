<?php
require_once __DIR__ . '/../Entities/Resoluciones.php';

class ResolucionRepository
{
    private $guardar_conexion;

    public function __construct(PDO $guardar_conexion)
    {
        $this->guardar_conexion = $guardar_conexion;
    }

    public function Obtener_Resoluciones()
    {
        try {
            $MysqlInstruction = $this->guardar_conexion->prepare(
                "CALL SP_Listar_Resoluciones()"
            );

            $MysqlInstruction->execute();

            $resultado = $MysqlInstruction->fetchAll(PDO::FETCH_ASSOC);
            $MysqlInstruction->closeCursor();

            return $resultado;

        } catch (PDOException $ex) {
            return [];
        }
    }
}