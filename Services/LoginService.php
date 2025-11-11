<?php
require_once __DIR__ . '/../Entities/Login.php';
require_once __DIR__ . '/../Repository/LoginRepository.php';


class LoginService {

    private $loginRepository;

    public function __construct(LoginRepository $loginRepository) {
        $this->loginRepository = $loginRepository;
    }

    public function login($usuario, $contrasena) {

        
        if (empty(trim($usuario)) || empty(trim($contrasena))) {
            $login = new Login();
            $login->Identificacion = $usuario;
            $login->Contrasena = $contrasena;
            $login->Nombre_Completo = '';
            $login->Mensaje = "Usuario y/o contraseña incorrectos.";
            return $login;
        }

        if (strlen($usuario) > 255) {
            $login = new Login();
            $login->Identificacion = $usuario;
            $login->Contrasena = $contrasena;
            $login->Nombre_Completo = '';
            $login->Mensaje = "El usuario no puede tener más de 255 caracteres.";
            return $login;
        }

        if (strlen($contrasena) > 255) {
            $login = new Login();
            $login->Identificacion = $usuario;
            $login->Contrasena = $contrasena;
            $login->Nombre_Completo = '';
            $login->Mensaje = "La contraseña no puede tener más de 255 caracteres.";
            return $login;
        }

        // Llamamos al LoginRepository

        $resultado = $this->loginRepository->login($usuario, $contrasena);

        return $resultado;
    }
}
?>
