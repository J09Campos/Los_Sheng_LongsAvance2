<?php
require_once __DIR__ . '/../Entities/Permiso.php';
require_once __DIR__ . '/../Repository/PermisoRepository.php';
require_once __DIR__ . '/../Entities/Bitacora.php';
require_once __DIR__ . '/../Services/BitacoraService.php';

class PermisoService {

    private $PermisoRepository;
    private $BitacoraService;

    public function __construct(PermisoRepository $PermisoRepository, BitacoraService $BitacoraService) {
        $this->PermisoRepository = $PermisoRepository;
        $this->BitacoraService = $BitacoraService;
    }

    public function Cargar_Motivos() {
        $resultado = $this->PermisoRepository->Cargar_Motivos();

        // Registrar en bitácora
        $usuario = $_SESSION['Usuario'] ?? 'Desconocido';
        $accion = "Cargar motivos de permisos";
        $descripcion = $resultado;

        $this->BitacoraService->registrarBitacora($usuario, $accion, $descripcion);

        return $resultado;
    }

    public function Solicitar_Permiso(Permiso $permiso) {
        // Validaciones básicas
        if (empty($permiso->getIdentificacion())) {
            return "La identificación es obligatoria.";
        }

        if (empty($permiso->getFecha_Inicio()) || empty($permiso->getFecha_Fin())) {
            return "Debe indicar las fechas de inicio y fin del permiso.";
        }

        if (empty($permiso->getHora_Inicio()) || empty($permiso->getHora_Fin())) {
            return "Debe indicar las horas de inicio y fin.";
        }

        if (empty($permiso->getID_Motivo())) {
            return "Debe seleccionar un motivo de ausencia.";
        }

        $mensaje = $this->PermisoRepository->Solicitar_Permiso($permiso);

        // Registrar en bitácora
        $usuario = $_SESSION['Usuario'] ?? 'Desconocido';
        $accion = "Solicitar permiso";
        $descripcion = [
            'identificacion' => $permiso->getIdentificacion(),
            'fecha_inicio' => $permiso->getFecha_Inicio(),
            'fecha_fin' => $permiso->getFecha_Fin(),
            'hora_inicio' => $permiso->getHora_Inicio(),
            'hora_fin' => $permiso->getHora_Fin(),
            'motivo_id' => $permiso->getID_Motivo()
        ];

        $this->BitacoraService->registrarBitacora($usuario, $accion, $descripcion);

        return $mensaje;
    }

    public function Listar_PermisosById($identificacion, $inicio = null, $regpagina = null, $fecha_inicio = null, $fecha_final = null, $estado = null) {
    // Llamar al repositorio pasando los filtros
    $resultado = $this->PermisoRepository->Listar_PermisosById($identificacion, $inicio, $regpagina, $fecha_inicio, $fecha_final, $estado);

    // Registrar en bitácora
    $usuario = $_SESSION['Usuario'] ?? 'Desconocido';
    $accion = "Listar permisos";
    $descripcion = $resultado; 

    $this->BitacoraService->registrarBitacora($usuario, $accion, $descripcion);

    return $resultado;
}

}
?>
