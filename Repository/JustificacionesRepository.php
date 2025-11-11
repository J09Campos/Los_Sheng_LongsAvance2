<?php
require_once __DIR__ . '/../Entities/Justificaciones_Pendientes.php';
 
class JustificacionesRepository
{
    private $guardar_conexion;

    public function __construct(PDO $guardar_conexion)
    {
        $this->guardar_conexion = $guardar_conexion;
    }

    public function Obtener_Pendientes()
    {
        try {
            $MysqlInstruction = $this->guardar_conexion->prepare(
                "CALL SP_Listar_Pendientes(:p_opcion)"
            );

            $opcion = 1; // 1 Justificaciones
            $MysqlInstruction->bindParam(':p_opcion', $opcion, PDO::PARAM_INT);
            $MysqlInstruction->execute();

            $resultado = $MysqlInstruction->fetchAll(PDO::FETCH_ASSOC);
            $MysqlInstruction->closeCursor();

            return $resultado;

        } catch (PDOException $ex) {
            return [];
        }
    }
    
    public function Obtener_Justificacion_Por_Id($idJustificacion)
{
    try {
        $sql = "CALL SP_Justificacion_ID(:id)";
        $stmt = $this->guardar_conexion->prepare($sql);
        $stmt->bindParam(':id', $idJustificacion, PDO::PARAM_INT);
        $stmt->execute();
        
        $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
        $stmt->closeCursor();
        
        return $resultado;
        
    } catch (PDOException $e) {
        error_log("Error en Obtener_Justificación_Por_Id: " . $e->getMessage());
        return null;
    }
}
    
public function Resolver_Justificacion($idJustificacion, $decision, $observacion)
    {
        try {
            $MysqlInstruction = $this->guardar_conexion->prepare("
                CALL SP_Resolucion_Justificaciones(
                    :p_Id_Justificacion,
                    :p_decision,
                    :p_observacion_jefe
                )
            ");

            $MysqlInstruction->bindParam(':p_Id_Justificacion', $idJustificacion, PDO::PARAM_INT);
            $MysqlInstruction->bindParam(':p_decision', $decision, PDO::PARAM_STR);
            $MysqlInstruction->bindParam(':p_observacion_jefe', $observacion, PDO::PARAM_STR);

            $MysqlInstruction->execute();
            $MysqlInstruction->closeCursor();

            return "Justificación {$decision} exitosamente.";

        } catch (PDOException $e) {
            return 'Error: No se pudo resolver la justificación. Detalle: ' . $e->getMessage();
        }
    }

public function Obtener_Detalle($idJustificacion)
{
    try {
        $MysqlInstruction = $this->guardar_conexion->prepare(
            "CALL SP_Detalle_Justificacion_ID(:p_id_justificacion)"
        );

        $MysqlInstruction->bindParam(':p_id_justificacion', $idJustificacion, PDO::PARAM_INT);
        $MysqlInstruction->execute();

        $resultado = $MysqlInstruction->fetch(PDO::FETCH_ASSOC);
        $MysqlInstruction->closeCursor();

        return $resultado !== false ? $resultado : null;

    } catch (PDOException $ex) {
        return null;
    }
}
}
?>
