<?php
require_once __DIR__ . '/../Entities/Bitacora.php';
require_once __DIR__ . '/../Repository/BitacoraRepository.php';
class BitacoraService {
    private $bitacoraRepository;

    public function __construct(BitacoraRepository $bitacoraRepository) {
        $this->bitacoraRepository = $bitacoraRepository;
    }

    public function registrarBitacora(string $usuario, string $accion, $descripcion) {
        try {
            // Convierte a JSON si no es string
            if (!is_string($descripcion)) {
                $descripcion = json_encode($descripcion, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            }

            // Crea objeto Bitacora
            $bitacora = new Bitacora();
            $bitacora->Usuario = $usuario;
            $bitacora->Accion = $accion;
            $bitacora->Fecha = date('Y-m-d H:i:s');
            $bitacora->Descripcion = $descripcion;

            // Llama al repository para registrar
            $this->bitacoraRepository->registrarBitacora($bitacora);
        } catch (Exception $ex) {
            echo "Error registrando bitácora: " . $ex->getMessage();
        }
    }
}


?>