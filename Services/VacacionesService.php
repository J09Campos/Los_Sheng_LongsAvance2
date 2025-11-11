<?php
require_once __DIR__ . '/../Entities/Vacaciones.php';
require_once __DIR__ . '/../Repository/VacacionesRepository.php';
require_once __DIR__ . '/../Services/BitacoraService.php';

class VacacionesService
{
    private VacacionesRepository $repo;
    private $BitacoraService;

    public function __construct(VacacionesRepository $repo, BitacoraService $BitacoraService)
    {
        $this->repo = $repo;
        $this->BitacoraService = $BitacoraService;
    }

   public function solicitar(string $identificacion, string $fechaInicio, string $fechaFin): array {
    
    $identificacion = trim($identificacion);

    if ($identificacion === '') {
        $v = new Vacaciones();
        $v->Identificacion_Solicitante = $identificacion;
        $v->Vac_Fecha_Inicio = $fechaInicio;
        $v->Vac_Fecha_Fin    = $fechaFin;
        $v->ID_Estado        = 'P';
        return [
            'vacaciones' => $v,
            'mensaje'    => 'La identificación es requerida.'
        ];
    }

    if (!$this->esFechaISO($fechaInicio) || !$this->esFechaISO($fechaFin)) {
        $v = new Vacaciones();
        $v->Identificacion_Solicitante = $identificacion;
        $v->Vac_Fecha_Inicio = $fechaInicio;
        $v->Vac_Fecha_Fin    = $fechaFin;
        $v->ID_Estado        = 'P';
        return [
            'vacaciones' => $v,
            'mensaje'    => 'Formato de fecha inválido.'
        ];
    }

    if (strtotime($fechaFin) < strtotime($fechaInicio)) {
        $v = new Vacaciones();
        $v->Identificacion_Solicitante = $identificacion;
        $v->Vac_Fecha_Inicio = $fechaInicio;
        $v->Vac_Fecha_Fin    = $fechaFin;
        $v->ID_Estado        = 'P';
        return [
            'vacaciones' => $v,
            'mensaje'    => 'La fecha fin no puede ser menor que la fecha inicio.'
        ];
    }

    $v = new Vacaciones();
    $v->Identificacion_Solicitante = $identificacion;
    $v->Vac_Fecha_Inicio = $fechaInicio;
    $v->Vac_Fecha_Fin    = $fechaFin;
    $v->ID_Estado        = 'P';
    $v->Creado_Por       = $identificacion;

        $resultado =  $this->repo->registrar($v);
        $usuario = $_SESSION['Usuario'] ?? 'Desconocido';
        $accion = "Insertar Solicitud Vacación";
        $descripcion = $resultado ;
        $this->BitacoraService->registrarBitacora($usuario, $accion, $descripcion);

        return $resultado;
}

    public function historial(string $identificacion, int $pagina = 1, int $tam = 10): array
    {
        $identificacion = trim($identificacion);
        
        if ($identificacion === '') {
            return [];
        }

        $resultado =  $this->repo->historialPorIdentificacion($identificacion, $pagina, $tam);
        $usuario = $_SESSION['Usuario'] ?? 'Desconocido';
        $accion = "Listar Historial Vacación";
        $descripcion = $resultado ;
        $this->BitacoraService->registrarBitacora($usuario, $accion, $descripcion);

        return $resultado;
    }

    private function esFechaISO(string $fecha): bool
    {
        $dt = DateTime::createFromFormat('Y-m-d', $fecha);
        return $dt && $dt->format('Y-m-d') === $fecha;
    }


}
?>