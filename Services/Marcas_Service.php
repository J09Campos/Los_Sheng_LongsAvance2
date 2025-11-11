<?php
require_once __DIR__ . '/../Entities/Marcas.php';
require_once __DIR__ . '/../Repository/Marcas_Repository.php';
require_once __DIR__ . '/../Entities/Bitacora.php';
require_once __DIR__ . '/../Repository/BitacoraRepository.php';
require_once __DIR__ . '/../Services/BitacoraService.php';

class Marcas_Service {

    private $Marcas_Repository;
    private $BitacoraService;

    public function __construct(MarcasRepository $Marcas_Repository, BitacoraService $BitacoraService) {
        $this->Marcas_Repository = $Marcas_Repository;
        $this->BitacoraService = $BitacoraService;
    }

    public function Listar_Marcas($Identificacion, $inicio, $regpagina, $fecha_inicio, $fecha_final, $areaSeleccionada) {
        if (empty(trim($Identificacion))) {
            return 'El identificador del usuario es obligatorio.';
        }

        if (!empty($fecha_inicio) && !empty($fecha_final)) {
            $regexFecha = '/^\d{4}-\d{2}-\d{2}$/';
            if (!preg_match($regexFecha, $fecha_inicio) || !preg_match($regexFecha, $fecha_final)) {
                return 'Las fechas deben tener el formato YYYY-MM-DD.';
            }

            if (strtotime($fecha_inicio) > strtotime($fecha_final)) {
                return 'La fecha de inicio no puede ser posterior a la fecha final.';
            }
        }

        if (!empty($areaSeleccionada) && strlen($areaSeleccionada) > 100) {
            return 'El nombre del área no puede tener más de 100 caracteres.';
        }

        $resultado = $this->Marcas_Repository->Listar_Marcas(
            $Identificacion,
            $inicio,
            $regpagina,
            $fecha_inicio,
            $fecha_final,
            $areaSeleccionada
        );

        // Registrar en bitácora
        $usuario = $_SESSION['Usuario'] ?? 'Desconocido';
        $accion = "Listar marcas";
        $descripcion =  $resultado ;

        $this->BitacoraService->registrarBitacora($usuario, $accion, $descripcion);

        return $resultado;
    }

    public function Cargar_Areas($Identificacion) {
        if (empty(trim($Identificacion))) {
            return 'El identificador del usuario es obligatorio.';
        }

        $resultado = $this->Marcas_Repository->Cargar_Areas($Identificacion);

        // Registrar en bitácora
        $usuario = $_SESSION['Usuario'] ?? 'Desconocido';
        $accion = "Cargar áreas";
        $descripcion =  $resultado ;

        $this->BitacoraService->registrarBitacora($usuario, $accion, $descripcion);

        return $resultado;
    }
}
?>
