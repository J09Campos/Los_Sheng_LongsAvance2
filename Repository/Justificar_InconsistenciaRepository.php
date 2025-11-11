<?php
require __DIR__ . '/../Entities/Justificar_Inconsistencia.php';

class Justificar_InconsistenciaRepository {

    private $guardar_conexion;

    public function __construct(PDO $guardar_conexion){
        $this->guardar_conexion = $guardar_conexion;
    }
    public function Cargar_Motivos(){
        $MysqlInstruction = $this->guardar_conexion->prepare('CALL sp_listar_motivos()');
        $MysqlInstruction->execute();

        $resultado = $MysqlInstruction->fetchAll(PDO::FETCH_ASSOC);

        $MysqlInstruction->closeCursor();
        return $resultado;
    }

    public function Generar_Inconsistencia(Justificar_Inconsistencia $justificar)
    {
        try {
            // Preparar el procedimiento almacenado
            $MysqlInstruction = $this->guardar_conexion->prepare("
                CALL SP_Insertar_Justificacion_Inconsistencia(
                    :p_Id_Inconsistencia,
                    :p_Motivo,
                    :p_Descripcion,
                    :p_Adjunto,
                    @p_Mensaje
                )
            ");

            // Asociar parámetros
            $MysqlInstruction->bindValue(':p_Id_Inconsistencia', $justificar->getId_Inconsistencia(), PDO::PARAM_INT);
            $MysqlInstruction->bindValue(':p_Motivo', $justificar->getMotivo(), PDO::PARAM_STR);
            $MysqlInstruction->bindValue(':p_Descripcion', $justificar->getDescripcion(), PDO::PARAM_STR);
            $MysqlInstruction->bindValue(':p_Adjunto', $justificar->getAdjunto(), PDO::PARAM_STR);

            // Ejecutar el procedimiento
            $MysqlInstruction->execute();

            // Muy importante: cerrar cursor antes del SELECT
            do {
                $MysqlInstruction->fetchAll();
            } while ($MysqlInstruction->nextRowset());
            $MysqlInstruction->closeCursor();

            // Recuperar el mensaje del parámetro OUT
            $queryOut = $this->guardar_conexion->query("SELECT @p_Mensaje AS Mensaje");
            $result_out = $queryOut->fetch(PDO::FETCH_ASSOC);

            // Asignar mensaje
            $mensaje = $result_out['Mensaje'] ?? 'Operación completada sin mensaje.';
            $justificar->setMensaje($mensaje);
        } 
        catch (PDOException $e) {
            // Capturar error y asignarlo como mensaje
            $justificar->setMensaje('Error al registrar justificación: ' . $e->getMessage());
        }

        // Retornar el mensaje final
        return $justificar->Mensaje;
    }

    public function Listar_Inconsistencia($identificacion, $inicio, $regpagina ) {
    try {
        // Preparar la instrucción con parámetros de entrada y salida
        $MysqlInstruction = $this->guardar_conexion->prepare(
            "CALL Sp_Listar_InconsistenciaById(:p_Identificacion, :p_inicio, :p_regpagina, @p_Mensaje)"
        );

        // Bind de parámetros
        $MysqlInstruction->bindParam(':p_Identificacion', $identificacion, PDO::PARAM_STR);
        $MysqlInstruction->bindParam(':p_inicio', $inicio, PDO::PARAM_INT);

        // Si no se envía paginación, se pasa NULL
        if ($regpagina === null) {
            $MysqlInstruction->bindValue(':p_regpagina', null, PDO::PARAM_NULL);
        } else {
            $MysqlInstruction->bindParam(':p_regpagina', $regpagina, PDO::PARAM_INT);
        }

        // Ejecutar el procedimiento
        $MysqlInstruction->execute();

        // Obtener resultados
        $resultado = $MysqlInstruction->fetchAll(PDO::FETCH_ASSOC);
        $MysqlInstruction->closeCursor();

        // Obtener mensaje de salida
        $result_out = $this->guardar_conexion->query("SELECT @p_Mensaje AS Mensaje")->fetch(PDO::FETCH_ASSOC);
        if (!empty($result_out['Mensaje'])) {
            return $result_out['Mensaje']; // Retorna mensaje si hay
        }

        return $resultado;

    } catch (PDOException $ex) {
        return 'Ocurrió un error al cargar las inconsistencias.';
    }
}

}

?>