<?php
session_start();

header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");

require_once __DIR__ . '/../Repository/DBConnectionFactory.php';
require_once __DIR__ . '/../Repository/LoginRepository.php';
require_once __DIR__ . '/../Services/LoginService.php';
require_once __DIR__ . '/../Entities/Login.php';


// Inicializar conexión, repositorio y servicio

$iniciarconexion = (new DBConnectionFactory())->createConnection();
$loginRepo = new LoginRepository($iniciarconexion);
$loginService = new LoginService($loginRepo);

$mensaje = "";

// Verificar si existe cookie de mensaje por no iniciar sesión

if (isset($_COOKIE['login_message'])) {

    $mensaje = $_COOKIE['login_message'];
    setcookie('login_message', '', time() - 3600, '/');

} elseif (isset($_GET['expired'])) {

    $mensaje = "Por favor inicie sesión para utilizar el sistema";
}


// Manejo del formulario

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $usuario = $_POST['Usuario'] ?? '';
    $contrasena = $_POST['Contrasena'] ?? '';

    $resultado = $loginService->login($usuario, $contrasena);

    if ($resultado->Mensaje === "Login Exitoso") {

        // Guardar sesión

        $_SESSION['Nombre_Completo'] = $resultado->Nombre_Completo ?? $usuario;
        $_SESSION['Usuario'] = $resultado->Identificacion;
        $_SESSION['Rol'] = $resultado ->Rol ?? null;

        // Redirección a Principal

        header("Location: Principal.php");
        exit;

    } else {

        $mensaje = $resultado->Mensaje;

    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login</title>


    
    <link href="https://cdnjs.cloudflare.com/ajax/libs/startbootstrap-sb-admin-2/4.1.4/css/sb-admin-2.min.css" rel="stylesheet" />

    
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />

    
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700,800,900" rel="stylesheet">

     
    <link href="../css/Login.css" rel="stylesheet" />

</head>
<body class="bg-gradient-primary">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-xl-10 col-lg-12 col-md-9">
            <div class="card o-hidden border-0 shadow-lg my-5">
                <div class="card-body p-0">
                    <div class="row">

                        

                        <div class="col-lg-6 d-none d-lg-block" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                            <div class="d-flex align-items-center justify-content-center h-100">
                                <div class="text-center text-white p-5">
                                    <img src="../imagenes/Logo.png" alt="Logo" class="logo-icon mb-4" />
                                    <p class="lead">Sistema de Control de Asistencia</p>
                                    <hr class="bg-white" style="opacity: 0.3;">
                                    <p class="small">Gestión profesional de horarios y marcas</p>
                                </div>
                            </div>
                        </div>

                        

                        <div class="col-lg-6">
                            <div class="p-5">
                                <div class="text-center">
                                    <h1 class="h4 text-gray-900 mb-4">¡Bienvenido!</h1>
                                </div>

                                

                                <?php if (!empty($mensaje)) : ?>
                                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                        <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($mensaje) ?>
                                        <button type="button" class="close" data-dismiss="alert">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                <?php endif; ?>

                                <!-- Formulario de login -->

                                <form method="post" class="user">
                                <div class="form-group">
                                    <input type="text" name="Usuario" class="form-control form-control-user" placeholder="Usuario (Identificación)" />
                                </div>
                                <div class="form-group">
                                    <input type="password" name="Contrasena" class="form-control form-control-user" placeholder="Contraseña" />
                                </div>
                                <button type="submit" class="btn btn-primary btn-user btn-block">
                                    <i class="fas fa-sign-in-alt"></i> Aceptar
                                </button>
                                </form>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
     </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.0/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-easing/1.4.1/jquery.easing.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/startbootstrap-sb-admin-2/4.1.4/js/sb-admin-2.min.js"></script>

<script src="../Js/SesionControl.js"></script>

</body>
</html>
