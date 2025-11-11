<?php
require_once __DIR__ . '/../Entities/Justificar_Inconsistencia.php';
require_once __DIR__ . '/../Repository/Justificar_InconsistenciaRepository.php';
require_once __DIR__ . '/../Services/BitacoraService.php'; // <-- agregar

class Justificar_InconsistenciaService {

    private $Justificar_InconsistenciasRepository;
    private $BitacoraService;

    public function __construct(
        Justificar_InconsistenciaRepository $Justificar_InconsistenciasRepository,
        BitacoraService $BitacoraService
    ) {
        $this->Justificar_InconsistenciasRepository = $Justificar_InconsistenciasRepository;
        $this->BitacoraService = $BitacoraService;
    }

    public function Generar_Inconsistencia(Justificar_Inconsistencia $justificar) {

        // Validar campos obligatorios
        if (empty(trim($justificar->getId_Inconsistencia())) || 
            empty(trim($justificar->getMotivo())) || 
            empty(trim($justificar->getDescripcion()))) {
            return "Debe completar todos los campos obligatorios (Id, Motivo y Descripción).";
        }

        // Validar longitud de la descripción
        if (strlen($justificar->getDescripcion()) > 500) {
            return "La descripción no puede tener más de 500 caracteres.";
        }

        // Validar archivo adjunto (si existe)
        if (!empty($justificar->getAdjunto())) {
            $extensionesPermitidas = ['pdf', 'jpg', 'jpeg', 'png'];
            $extension = strtolower(pathinfo($justificar->getAdjunto(), PATHINFO_EXTENSION));

            if (!in_array($extension, $extensionesPermitidas)) {
                return "El archivo adjunto solo puede ser PDF o imagen (JPG, JPEG, PNG).";
            }
        }

        // Llamar al repositorio
        $resultado = $this->Justificar_InconsistenciasRepository->Generar_Inconsistencia($justificar);

        if ($resultado === false) {
            return "Ocurrió un error al registrar la inconsistencia.";
        }


        // --- Registrar en bitácora ---
        $usuario = $_SESSION['Usuario'] ?? 'Desconocido';
        $accion = "Crear inconsistencia";
        $descripcion = [
            'id_inconsistencia' => $justificar->getId_Inconsistencia(),
            'motivo' => $justificar->getMotivo(),
            'descripcion' => $justificar->getDescripcion()
        ];

        $this->BitacoraService->registrarBitacora($usuario, $accion, $descripcion);

        return $resultado;
    }

    public function Cargar_Motivos() {
        $resultado = $this->Justificar_InconsistenciasRepository->Cargar_Motivos();

        if ($resultado === false || empty($resultado)) {
            return "No se pudieron cargar los motivos.";
        }

        // Registrar acción en bitácora
        $usuario = $_SESSION['Usuario'] ?? 'Desconocido';
        $accion = "Cargar motivos";
        $descripcion = "Se cargaron los motivos para justificar inconsistencias";
        $this->BitacoraService->registrarBitacora($usuario, $accion, $descripcion);

        return $resultado; 
    }

    public function Listar_Inconsistencia($identificacion, $inicio , $regpagina) {

    // Validar identificación
    if (empty(trim($identificacion))) {
        return "Debe ingresar una identificación válida.";
    }

    // Llamar al repositorio pasando paginación
    $resultado = $this->Justificar_InconsistenciasRepository->Listar_Inconsistencia($identificacion, $inicio, $regpagina);

    if ($resultado === false) {
        return "Error al obtener las inconsistencias.";
    }

    if (empty($resultado)) {
        return "No hay inconsistencias registradas.";
    }

    // Registrar acción en bitácora
    $usuario = $_SESSION['Usuario'] ?? 'Desconocido';
    $accion = "Listar inconsistencias";
    
    // Guardar solo un resumen en la bitácora para no saturarla
    $descripcion = $resultado;

    if ($this->BitacoraService) {
        $this->BitacoraService->registrarBitacora($usuario, $accion, $descripcion);
    }

    return $resultado; 
}

}
?>
