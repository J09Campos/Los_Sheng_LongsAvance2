<?php
require_once __DIR__ . '/../Entities/Permisos_Pendientes.php';

class PermisosRepository
{
    private $guardar_conexion;

    public function __construct(PDO $guardar_conexion)
    {
        $this->guardar_conexion = $guardar_conexion;
    }

    public function Obtener_Permisos_Pendientes()
    {
        try {
            $MysqlInstruction = $this->guardar_conexion->prepare(
                "CALL SP_Listar_Pendientes(:p_opcion)"
            );

            $opcion = 2; // 2 Permisos
            $MysqlInstruction->bindParam(':p_opcion', $opcion, PDO::PARAM_INT);
            $MysqlInstruction->execute();

            $resultado = $MysqlInstruction->fetchAll(PDO::FETCH_ASSOC);
            $MysqlInstruction->closeCursor();

            return $resultado;

        } catch (PDOException $ex) {
            return [];
        }
    }

    public function Obtener_Permiso_Por_Id($idPermiso)
{
    try {
        $sql = "CALL SP_Permiso_ID(:id)";
        $stmt = $this->guardar_conexion->prepare($sql);
        $stmt->bindParam(':id', $idPermiso, PDO::PARAM_INT);
        $stmt->execute();
        
        $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
        $stmt->closeCursor();
        
        return $resultado;
        
    } catch (PDOException $e) {
        error_log("Error en Obtener_Permiso_Por_Id: " . $e->getMessage());
        return null;
    }
}

public function Resolver_Permiso($idPermiso, $decision, $observacion)
    {
        try {
            $MysqlInstruction = $this->guardar_conexion->prepare("
                CALL SP_Resolucion_Permisos(
                    :p_ID_Permiso,
                    :p_decision,
                    :p_observacion_jefe
                )
            ");

            $MysqlInstruction->bindParam(':p_ID_Permiso', $idPermiso, PDO::PARAM_INT);
            $MysqlInstruction->bindParam(':p_decision', $decision, PDO::PARAM_STR);
            $MysqlInstruction->bindParam(':p_observacion_jefe', $observacion, PDO::PARAM_STR);

            $MysqlInstruction->execute();
            $MysqlInstruction->closeCursor();

            return "Permiso {$decision} exitosamente.";

        } catch (PDOException $e) {
            return 'Error: No se pudo resolver el permiso. Detalle: ' . $e->getMessage();
        }
    }

public function Obtener_Detalle($idPermiso)
{
    try {
        $MysqlInstruction = $this->guardar_conexion->prepare(
            "CALL SP_Detalle_Permisos_ID(:p_id_permisos)"
        );

        $MysqlInstruction->bindParam(':p_id_permisos', $idPermiso, PDO::PARAM_INT);
        $MysqlInstruction->execute();

        $resultado = $MysqlInstruction->fetch(PDO::FETCH_ASSOC);
        $MysqlInstruction->closeCursor();

        return $resultado !== false ? $resultado : null;

    } catch (PDOException $ex) {
        return null;
    }
}

}