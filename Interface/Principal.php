<?php
session_start();

header("Cache-Control: no-store, no-cache, must-revalidate");
header("Pragma: no-cache");
// Revisa la URL y verifica la sesión

if (isset($_GET['expired']) && $_GET['expired'] == 1) {
    session_unset();
    session_destroy();
}
// Verificar si el usuario ha iniciado sesión

if (!isset($_SESSION['Usuario'])) {

    setcookie('login_message', 'Por favor inicie sesión para utilizar el sistema.', time() + 5, '/');
    
    header("Location: Login.php?expired=1");
    exit;
}



// Detectar POST de Cerrar Sesión

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['logout'])) {
    session_unset();
    session_destroy();
    header("Location: Login.php");
    exit;
}

$usuarioNombre = $_SESSION['Nombre_Completo'] ?? 'Usuario';
$rol = $_SESSION['Rol'] ?? '';

//

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Inicio</title>

    
    <link href="https://cdnjs.cloudflare.com/ajax/libs/startbootstrap-sb-admin-2/4.1.4/css/sb-admin-2.min.css" rel="stylesheet" />

    
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />

    
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700,800,900" rel="stylesheet">

    
    <link href="../Css/site.css" rel="stylesheet" />
    <link href="../Css/Layout.css" rel="stylesheet" />


</head>
<body id="page-top">
<div id="wrapper">

    
    <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

        
        <a class="sidebar-brand d-flex align-items-center justify-content-center" href="../Interface/Principal.php">
            <img src="../imagenes/Logo.png" alt="Logo" class="sidebar-logo" />
        </a>

        <li class="nav-item">
            <hr class="sidebar-divider my-0" />
        </li>

        <li class="nav-item active">
            <a class="nav-link" href="../Interface/Principal.php">
                <i class="fas fa-fw fa-tachometer-alt"></i>
                <span>Inicio</span>
            </a>
        </li>

        <li class="nav-item">
            <hr class="sidebar-divider" />
        </li>

       

        <!-- Funcionarios -->

        <?php if ($rol == 'FUN'): ?>

        <li class="nav-item">
            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseFuncionarios" aria-expanded="true">
                <i class="fas fa-fw fa-users"></i>
                <span>Funcionarios</span>
            </a>
            <div id="collapseFuncionarios" class="collapse" data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    <h6 class="collapse-header">Gestión de Funcionarios:</h6>
                    <a class="collapse-item" href="../Interface/Listado_Marcas.php">Listado de Marcas</a>
                    <a class="collapse-item" href="../Interface/Justificar_Inconsistencia_Interface.php">Justificar Inconsistencia</a>
                    <a class="collapse-item" href="../Interface/Permiso.php">Solicitar Permiso</a>
                    <a class="collapse-item" href="../Interface/Vacaciones.php">Registrar Solicitud de Vacaciones</a>
                </div>
            </div>
        </li>


        <?php endif; ?>

        <?php if ($rol == 'JEF'): ?>

        <li class="nav-item">
            <hr class="sidebar-divider" />
        </li>

        <li class="nav-item sidebar-heading">
            <span>Reportes</span>
        </li>

        <!-- Registro de Marcas -->

        <li class="nav-item">
            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseConfig" aria-expanded="true">
                <i class="fas fa-fw fa-users"></i>
                <span>Jefatura</span>
            </a>
            <div id="collapseConfig" class="collapse" data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    <h6 class="collapse-header">Marcas:</h6>
                    <a class="collapse-item" href="../Interface/Pendientes.php">Aprobación Justificaciones</a>
                    <a class="collapse-item" href="../Interface/Auditoria.php">Consultar Resoluciones</a>
                </div>
            </div>
        </li>

        <?php endif; ?>

        <li class="nav-item">
            <hr class="sidebar-divider d-none d-md-block" />
        </li>

        <li class="nav-item text-center d-none d-md-inline">
            <button class="rounded-circle border-0" id="sidebarToggle"></button>
        </li>

    </ul>

    <!-- Barra de la Derecha -->
    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">

            
            <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                    <i class="fa fa-bars"></i>
                </button>

                <ul class="navbar-nav ml-auto">
                    <li class="nav-item dropdown no-arrow">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown">
                            <span class="mr-2 d-none d-lg-inline text-gray-600 small"><?php echo htmlspecialchars($usuarioNombre); ?></span>
                            <img class="img-profile rounded-circle" src="../imagenes/Perfil.png" alt="Foto de perfil">
                        </a>

                        <!-- Parte para Desplegar Modal -->

                        <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in">
                            <div class="dropdown-divider"></div>

                            <!-- Botón para Abrir Modal -->

                            <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                                <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                Cerrar Sesión
                            </a>
                        </div>
                    </li>
                </ul>
            </nav>

            <!-- Contenido principal (Lo de Adentro lo que va a contener) -->
            
            <div class="container-fluid">

                <div class="jumbotron bg-gradient-primary text-white shadow text-center py-5 rounded">
                    <h1 class="display-4 font-weight-bold mb-3">
                        <i class="fas fa-hand-sparkles mr-2"></i> ¡Bienvenido(a), <?php echo htmlspecialchars($usuarioNombre); ?>!
                    </h1>
                    <p class="lead">Este es tu panel principal, aquí podrás acceder a catálogos, funcionarios y reportes.</p>
                    <hr class="my-4 bg-light">
                    <p class="mb-0">Elige en el menú lateral la opción que necesites y comienza a trabajar.</p>
                </div>

                <div class="row text-center">
                    <div class="col-lg-4 mb-4">
                        <div class="card shadow-lg border-left-primary h-100">
                            <div class="card-body">
                                <i class="fas fa-users fa-4x text-primary mb-3"></i>
                                <h5 class="font-weight-bold text-gray-800">Gestión de Funcionarios</h5>
                                <p class="text-muted">Consulta y administra la información del personal de manera centralizada.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 mb-4">
                        <div class="card shadow-lg border-left-success h-100">
                            <div class="card-body">
                                <i class="fas fa-folder-open fa-4x text-success mb-3"></i>
                                <h5 class="font-weight-bold text-gray-800">Catálogos</h5>
                                <p class="text-muted">Roles, áreas, motivos e inconsistencias organizadas en un solo lugar.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 mb-4">
                        <div class="card shadow-lg border-left-info h-100">
                            <div class="card-body">
                                <i class="fas fa-clock fa-4x text-info mb-3"></i>
                                <h5 class="font-weight-bold text-gray-800">Registro de Marcas</h5>
                                <p class="text-muted">Mantén un control preciso de entradas y salidas.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mt-5">
                    <div class="col text-center">
                        <blockquote class="blockquote text-gray-700">
                            <p class="mb-2">
                                <i class="fas fa-quote-left text-primary mr-2"></i>
                                "La eficiencia es hacer las cosas bien; la eficacia es hacer las cosas correctas."
                                <i class="fas fa-quote-right text-primary ml-2"></i>
                            </p>
                            <footer class="blockquote-footer">Cronos</footer>
                        </blockquote>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<!-- Modal Cerrar Sesión -->

<div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">¿Listo para salir?</h5>
                <button class="close" type="button" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                Seleccione "Cerrar Sesión" si desea finalizar su sesión actual.
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancelar</button>

                <!-- Aquí es dónde uso el Post de Arriba y el Isset -->

                <form method="post" style="display:inline;">
                    <input type="hidden" name="logout" value="1" />
                    <button type="submit" class="btn btn-primary">Cerrar Sesión</button>
                </form>

            </div>
        </div>
    </div>
</div>

<!-- Modal de sesión expirada -->
 
<div class="modal fade" id="sessionExpiredModal" tabindex="-1" role="dialog" aria-labelledby="sessionExpiredModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content border-left-primary shadow">
          <div class="modal-header bg-primary text-white">
              <h5 class="modal-title font-weight-bold" id="sessionExpiredModalLabel">
                  <i class="fas fa-clock mr-2"></i> Sesión Expirada
              </h5>
          </div>
          <div class="modal-body text-gray-800">
              Su sesión ha expirado por inactividad. Por favor, inicie sesión nuevamente.
          </div>
          <div class="modal-footer">
              <button type="button" class="btn btn-primary" id="redirectLoginBtn">
                  <i class="fas fa-sign-in-alt mr-1"></i> Ir al Login
              </button>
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
