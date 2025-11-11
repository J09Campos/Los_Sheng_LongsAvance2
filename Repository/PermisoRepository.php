<?php
require_once __DIR__ . '/../Entities/Permiso.php';

class PermisoRepository{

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
    public function Solicitar_Permiso(Permiso $permiso) {
    try {
        $MysqlInstruction = $this->guardar_conexion->prepare("
            CALL sp_Solicitar_Permiso(
                :p_Identificacion,
                :p_Fecha_Inicio,
                :p_Fecha_Fin,
                :p_Hora_Inicio,
                :p_Hora_Fin,
                :p_ID_Motivo,
                :p_Observaciones,
                :p_Adjunto_Url,
                :p_Estado,
                @p_Mensaje
            )
        ");

        $identificacion = $permiso->getIdentificacion();
        $fechaInicio = $permiso->getFecha_Inicio();
        $fechaFin = $permiso->getFecha_Fin();
        $horaInicio = $permiso->getHora_Inicio();
        $horaFin = $permiso->getHora_Fin();
        $idMotivo = $permiso->getID_Motivo();
        $observaciones = $permiso->getObservaciones();
        $adjuntoUrl = $permiso->getAdjuntoUrl();
        $estado = $permiso->getEstado();

        $MysqlInstruction->bindParam(':p_Identificacion', $identificacion);
        $MysqlInstruction->bindParam(':p_Fecha_Inicio', $fechaInicio);
        $MysqlInstruction->bindParam(':p_Fecha_Fin', $fechaFin);
        $MysqlInstruction->bindParam(':p_Hora_Inicio', $horaInicio);
        $MysqlInstruction->bindParam(':p_Hora_Fin', $horaFin);
        $MysqlInstruction->bindParam(':p_ID_Motivo', $idMotivo);
        $MysqlInstruction->bindParam(':p_Observaciones', $observaciones);
        $MysqlInstruction->bindParam(':p_Adjunto_Url', $adjuntoUrl);
        $MysqlInstruction->bindParam(':p_Estado', $estado);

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
            $permiso->setMensaje($mensaje);
        } 
        catch (PDOException $e) {
            // Capturar error y asignarlo como mensaje
            $permiso->setMensaje('Error al registrar justificación: ' . $e->getMessage());
        }

        // Retornar el mensaje final
        return $permiso->Mensaje;

}

   public function Listar_PermisosById($identificacion, $inicio = null, $regpagina = null, $fecha_inicio = null, $fecha_final = null, $estado = null) {
    // Preparar la llamada al SP, con parámetros opcionales
        $MysqlInstruction = $this->guardar_conexion->prepare('CALL sp_Listar_PermisosById(:p_Identificacion, :p_Inicio, :p_RegPagina, :p_FechaInicio, :p_FechaFinal, :p_Estado)');

        $MysqlInstruction->bindParam(':p_Identificacion', $identificacion);
        $MysqlInstruction->bindParam(':p_Inicio', $inicio);
        $MysqlInstruction->bindParam(':p_RegPagina', $regpagina);
        $MysqlInstruction->bindParam(':p_FechaInicio', $fecha_inicio);
        $MysqlInstruction->bindParam(':p_FechaFinal', $fecha_final);
        $MysqlInstruction->bindParam(':p_Estado', $estado);

        $MysqlInstruction->execute();
        $resultado = $MysqlInstruction->fetchAll(PDO::FETCH_ASSOC);
        $MysqlInstruction->closeCursor();

        return $resultado;
    }

}
?>
