<?php
require_once __DIR__ . '/../Repository/ResolucionesRepository.php';
require_once __DIR__ . '/../Services/BitacoraService.php';

class ResolucionService
{
    private $repo;
    private $BitacoraService;

    public function __construct(ResolucionRepository $repo, BitacoraService $BitacoraService)
    {
        $this->repo = $repo;
        $this->BitacoraService = $BitacoraService;
    }

    public function Obtener_Resolucion()
    {
        $resultado = $this->repo->Obtener_Resoluciones();
        $usuario = $_SESSION['Usuario'] ?? 'Desconocido';
        $accion = "Listar Resoluciones";
        $descripcion = $resultado ;
        $this->BitacoraService->registrarBitacora($usuario, $accion, $descripcion);

        return $resultado; 
    }
}