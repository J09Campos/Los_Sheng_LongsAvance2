<?php
require_once __DIR__ . '/../Entities/Vacaciones.php';
require_once __DIR__ . '/../Repository/VacRepository.php';
require_once __DIR__ . '/../Services/BitacoraService.php';

class VacService
{
    private VacRepository $repo;
    private $BitacoraService;

    public function __construct(VacRepository $repo, BitacoraService $BitacoraService)
    {
        $this->repo = $repo;
        $this->BitacoraService = $BitacoraService;
    }

    public function Obtener_Vacacion_Pendientes()
    {
        $resultado = $this->repo->Obtener_Vacaciones_Pendientes();

        $usuario = $_SESSION['Usuario'] ?? 'Desconocido';
        $accion = "Listar Vacaciones Pendientes";
        $descripcion = $resultado ;
        $this->BitacoraService->registrarBitacora($usuario, $accion, $descripcion);

        return $resultado; 
    }

    public function Resolver_Vacacion($idVacacion, $decision, $observacion)
    {
        if ($idVacacion <= 0) {
            return 'Error: ID de vacación inválido.';
        }

        $decision = strtoupper(trim($decision));
        if (!in_array($decision, ['A', 'R'])) {
            return 'Error: Decisión inválida. Use A (Aprobado) o R (Rechazado).';
        }

        // Validar observación (mínimo 10 caracteres)
        $observacion = trim($observacion);
        if (strlen($observacion) < 10) {
            return 'Error: La observación debe tener al menos 10 caracteres.';
        }

        $vacAntes = $this->repo->Obtener_Vacacion_Por_Id($idVacacion);
        $resultado = $this->repo->Resolver_Vacacion($idVacacion, $decision, $observacion);
        $vacDespues = $this->repo->Obtener_Vacacion_Por_Id($idVacacion);

        $usuario = $_SESSION['Usuario'] ?? 'Desconocido';
        $accion = "Resolver Vacación";
        
        $descripcion = [
            'ID_Vacación' => $idVacacion,
            'Antes' => $vacAntes,
            'Despues' => $vacDespues,
            'Observacion' => $observacion
        ];
    
        $this->BitacoraService->registrarBitacora($usuario, $accion, $descripcion);

        return $resultado;
    }

    public function Obtener_Detalle($idVacacion)
    {
        if ($idVacacion <= 0) {
            return null;
        }
         $resultado = $this->repo->Obtener_Detalle($idVacacion);

        $usuario = $_SESSION['Usuario'] ?? 'Desconocido';
        $accion = "Listar Detalle Vacación";
        $descripcion = $resultado ;
        $this->BitacoraService->registrarBitacora($usuario, $accion, $descripcion);

        return $resultado;
    }
}