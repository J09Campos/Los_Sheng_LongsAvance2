<?php
require_once __DIR__ . '/../Repository/PermisosRepository.php';
require_once __DIR__ . '/../Services/BitacoraService.php'; 

class PermisosService
{
    private $repo;
    private $BitacoraService;

    public function __construct(PermisosRepository $repo, BitacoraService $BitacoraService)
    {
        $this->repo = $repo;
        $this->BitacoraService = $BitacoraService;
    }

    public function Obtener_Permisos_Pendientes()
    {
        $resultado = $this->repo->Obtener_Permisos_Pendientes();

        $usuario = $_SESSION['Usuario'] ?? 'Desconocido';
        $accion = "Listar Permisos Pendientes";
        $descripcion = $resultado ;
        $this->BitacoraService->registrarBitacora($usuario, $accion, $descripcion);

        return $resultado; 
    }

public function Resolver_Permiso($idPermiso, $decision, $observacion)
{
    if ($idPermiso <= 0) {
        return 'Error: ID de permiso inválido.';
    }

    $decision = trim($decision);
    if (!in_array($decision, ['A', 'R'])) {
        return 'Error: Decisión inválida. Use Aprobado o Rechazado.';
    }

    $observacion = trim($observacion);
    if (strlen($observacion) < 10) {
        return 'Error: La observación debe tener al menos 10 caracteres.';
    }

    $permisoAntes = $this->repo->Obtener_Permiso_Por_Id($idPermiso);
    
    if (!$permisoAntes) {
        return 'Error: Permiso no encontrado.';
    }

    $resultado = $this->repo->Resolver_Permiso($idPermiso, $decision, $observacion);

    $permisoDespues = $this->repo->Obtener_Permiso_Por_Id($idPermiso);

    $usuario = $_SESSION['Usuario'] ?? 'Desconocido';
    $accion = "Resolver Permiso";
    
    $descripcion = [
        'ID_Permiso' => $idPermiso,
        'Antes' => $permisoAntes,
        'Despues' => $permisoDespues,
        'Observacion' => $observacion
    ];
    
    $this->BitacoraService->registrarBitacora($usuario, $accion, $descripcion);

    return $resultado;
}

public function Obtener_Detalle($idPermiso)
{
    if ($idPermiso <= 0) {
        return null;
    }

    $resultado = $this->repo->Obtener_Detalle($idPermiso);

        $usuario = $_SESSION['Usuario'] ?? 'Desconocido';
        $accion = "Listar Detalle Permisos";
        $descripcion = $resultado ;
        $this->BitacoraService->registrarBitacora($usuario, $accion, $descripcion);

        return $resultado;
    
}

    
}