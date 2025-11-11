<?php
require_once __DIR__ . '/../Entities/Vacaciones.php';

class VacacionesRepository
{
    private PDO $db;

    public function __construct(PDO $conexion)
    {
        $this->db = $conexion;
        $this->db->setAttribute(PDO::MYSQL_ATTR_USE_BUFFERED_QUERY, true);
    }

public function registrar(Vacaciones $v): array
{
    try {
        $sql = "CALL SP_Registrar_Vacaciones(
            :p_Identificacion_Solicitante,
            :p_Vac_Fecha_Inicio,
            :p_Vac_Fecha_Fin,
            @p_Mensaje
        )";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':p_Identificacion_Solicitante', $v->Identificacion_Solicitante, PDO::PARAM_STR);
        $stmt->bindParam(':p_Vac_Fecha_Inicio', $v->Vac_Fecha_Inicio, PDO::PARAM_STR);
        $stmt->bindParam(':p_Vac_Fecha_Fin', $v->Vac_Fecha_Fin, PDO::PARAM_STR);

        $stmt->execute();
        
        while ($stmt->nextRowset()) {}
        $stmt->closeCursor();

        $out = $this->db
            ->query("SELECT @p_Mensaje AS Mensaje")
            ->fetch(PDO::FETCH_ASSOC);

        if ($out !== false) {
            $v->ID_Vacaciones = $out['ID_Vacaciones'] ?? $v->ID_Vacaciones;
        }

        if (empty($v->ID_Estado)) {
            $v->ID_Estado = 'P';
        }

        return [
            'vacaciones' => $v,
            'mensaje'    => $out['Mensaje'] ?? ''
        ];
        
    } catch (PDOException $e) {

        $errorInfo = $e->errorInfo;

        if ($errorInfo[0] === '45000') {
            return [
                'vacaciones' => $v,
                'mensaje' => $errorInfo[2]
            ];
        }
        
        return [
            'vacaciones' => $v,
            'mensaje' => 'Error de base de datos: ' . $errorInfo[2]
        ];
    }
}

   public function historialPorIdentificacion(string $identificacion, int $pagina = 1, int $tam = 10): array
{
    try {
        $sql = "CALL SP_Histrorial_Vacaciones_ID(:p_Identificacion_Solicitante)";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':p_Identificacion_Solicitante', $identificacion, PDO::PARAM_STR);
        $stmt->execute();

        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        while ($stmt->nextRowset()) {}
        $stmt->closeCursor();

        $inicio = ($pagina - 1) * $tam;
        $rowsPaginados = array_slice($rows, $inicio, $tam);

        $lista = [];
        foreach ($rowsPaginados as $r) {
            $lista[] = Vacaciones::fromArray($r);
        }

        return $lista;
    } catch (PDOException $e) {
        throw new RuntimeException('Error al consultar historial: ' . $e->getMessage(), 0, $e);
    }
}

}
