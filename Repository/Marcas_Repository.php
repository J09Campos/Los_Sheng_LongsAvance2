<?php
require_once __DIR__ . '/../Entities/Marcas.php';

class MarcasRepository{

    private $guardar_conexion;

    public function __construct(PDO $guardar_conexion){
        $this->guardar_conexion = $guardar_conexion;
    }

    public function Listar_Marcas($identificacion, $inicio, $regpagina, $fecha_inicio, $fecha_final, $areaSeleccionada){
    try {
        $MysqlInstruction = $this->guardar_conexion->prepare(
            "CALL SP_Listar_Marcas(:p_Identificacion, :p_inicio, :p_regpagina, :p_fecha_inicio, :p_fecha_final, :p_area)"
        );

        $MysqlInstruction->bindParam(':p_Identificacion', $identificacion, PDO::PARAM_STR);
        $MysqlInstruction->bindParam(':p_inicio', $inicio, PDO::PARAM_INT);
        $MysqlInstruction->bindParam(':p_regpagina', $regpagina, PDO::PARAM_INT);
        $MysqlInstruction->bindParam(':p_fecha_inicio', $fecha_inicio, PDO::PARAM_STR);
        $MysqlInstruction->bindParam(':p_fecha_final', $fecha_final, PDO::PARAM_STR);
        $MysqlInstruction->bindParam(':p_area', $areaSeleccionada, PDO::PARAM_STR);

        $MysqlInstruction->execute();
        $resultado = $MysqlInstruction->fetchAll(PDO::FETCH_ASSOC);
        $MysqlInstruction->closeCursor();

        return $resultado;

    } catch (PDOException $ex) {
        return "Se ha producido un error: " . $ex->getMessage();
    }
}


    public function Cargar_Areas($identificacion){
        $MysqlInstruction = $this->guardar_conexion->prepare('CALL SP_Listar_Areas_CBO(:p_Identificacion)');
        $MysqlInstruction->bindParam(':p_Identificacion',$identificacion,PDO::PARAM_STR);
        $MysqlInstruction->execute();

        $resultado = $MysqlInstruction->fetchAll(PDO::FETCH_ASSOC);

        $MysqlInstruction->closeCursor();
        return $resultado;
    }
}
?>