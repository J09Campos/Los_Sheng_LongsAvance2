<?php
require_once __DIR__ . '/../Entities/Vacaciones.php';

class VacRepository
{
    private $guardar_conexion;

    public function __construct(PDO $guardar_conexion)
    {
        $this->guardar_conexion = $guardar_conexion;
    }

public function Obtener_Vacaciones_Pendientes()
    {
        try {
            $MysqlInstruction = $this->guardar_conexion->prepare(
                "CALL SP_Listar_Pendientes(:p_opcion)"
            );

            $opcion = 3; // 3 = Vacaciones
            $MysqlInstruction->bindParam(':p_opcion', $opcion, PDO::PARAM_INT);
            $MysqlInstruction->execute();

            $resultado = $MysqlInstruction->fetchAll(PDO::FETCH_ASSOC);
            $MysqlInstruction->closeCursor();

            return $resultado;

        } catch (PDOException $ex) {
            return [];
        }
    }

        public function Obtener_Vacacion_Por_Id($idVacacion)
{
    try {
        $sql = "CALL SP_Vacacion_ID(:id)";
        $stmt = $this->guardar_conexion->prepare($sql);
        $stmt->bindParam(':id', $idVacacion, PDO::PARAM_INT);
        $stmt->execute();
        
        $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
        $stmt->closeCursor();
        
        return $resultado;
        
    } catch (PDOException $e) {
        error_log("Error en Obtener_Vacación_Por_Id: " . $e->getMessage());
        return null;
    }
}

public function Resolver_Vacacion($idVacacion, $decision, $observacion)
    {
        try {
            $MysqlInstruction = $this->guardar_conexion->prepare("
                CALL SP_Resolucion_Vacaciones(
                    :p_id_vacacion,
                    :p_decision,
                    :p_observacion_jefe
                )
            ");

            $MysqlInstruction->bindParam(':p_id_vacacion', $idVacacion, PDO::PARAM_INT);
            $MysqlInstruction->bindParam(':p_decision', $decision, PDO::PARAM_STR);
            $MysqlInstruction->bindParam(':p_observacion_jefe', $observacion, PDO::PARAM_STR);

            $MysqlInstruction->execute();
            $MysqlInstruction->closeCursor();

            return "Vacación {$decision} exitosamente.";

        } catch (PDOException $e) {
            return 'Error: No se pudo resolver la vacación. Detalle: ' . $e->getMessage();
        }
    }
     public function Obtener_Detalle($idVacacion)
    {
        try {
            $MysqlInstruction = $this->guardar_conexion->prepare(
                "CALL SP_Detalle_Vacaciones_ID(:p_id_vacacion)"
            );

            $MysqlInstruction->bindParam(':p_id_vacacion', $idVacacion, PDO::PARAM_INT);
            $MysqlInstruction->execute();

            $resultado = $MysqlInstruction->fetch(PDO::FETCH_ASSOC);
            $MysqlInstruction->closeCursor();

            return $resultado !== false ? $resultado : null;

        } catch (PDOException $ex) {
            return null;
        }
    }
}