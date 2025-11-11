<?php
require_once __DIR__ . '/../Repository/JustificacionesRepository.php';
require_once __DIR__ . '/../Services/BitacoraService.php';
 
class JustificacionesService
{
    private $repo;
    private $BitacoraService;

    public function __construct(JustificacionesRepository $repo, BitacoraService $BitacoraService)
    {
        $this->repo = $repo;
        $this->BitacoraService = $BitacoraService;
    }

    public function Obtener_Pendientes()
    {
        $resultado = $this->repo->Obtener_Pendientes();
        $usuario = $_SESSION['Usuario'] ?? 'Desconocido';
        $accion = "Listar Justificaciones Pendientes";
        $descripcion = $resultado ;
        $this->BitacoraService->registrarBitacora($usuario, $accion, $descripcion);

        return $resultado;
    }
    
    public function Resolver_Justificacion($idJustificacion, $decision, $observacion)
    {
        if ($idJustificacion <= 0) {
            return 'Error: ID de justificación inválido.';
        }

        $decision = trim($decision);
        if (!in_array($decision, ['Aprobada', 'Rechazada'])) {
            return 'Error: Decisión inválida. Use Aprobada o Rechazada.';
        }

        $observacion = trim($observacion);
        if (strlen($observacion) < 10) {
            return 'Error: La observación debe tener al menos 10 caracteres.';
        }

        $jusAntes = $this->repo->Obtener_Justificacion_Por_Id($idJustificacion);
        $resultado = $this->repo->Resolver_Justificacion($idJustificacion,$decision,$observacion);
        $jusDespues = $this->repo->Obtener_Justificacion_Por_Id($idJustificacion);

        $usuario = $_SESSION['Usuario'] ?? 'Desconocido';
        $accion = "Resolver Justificación";
        
        $descripcion = [
            'ID_Justificación' => $idJustificacion,
            'Antes' => $jusAntes,
            'Despues' => $jusDespues,
            'Observacion' => $observacion
        ];
    
        $this->BitacoraService->registrarBitacora($usuario, $accion, $descripcion);

        return $resultado;
    }


public function Obtener_Detalle($idJustificacion)
{
    if ($idJustificacion <= 0) {
        return null;
    }

    $resultado = $this->repo->Obtener_Detalle($idJustificacion);

        $usuario = $_SESSION['Usuario'] ?? 'Desconocido';
        $accion = "Listar Detalle Justificación";
        $descripcion = $resultado ;
        $this->BitacoraService->registrarBitacora($usuario, $accion, $descripcion);

        return $resultado;
}
}
?>
