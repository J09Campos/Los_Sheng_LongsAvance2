<?php
ob_start();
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
if ($rol !== 'JEF') {
    header("Location: Principal.php");
    exit;
}

$idJustificacion = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($idJustificacion <= 0) {
    header("Location: Pendientes.php");
    exit;
}

require_once __DIR__ . '/../Repository/DBConnectionFactory.php';
require_once __DIR__ . '/../Repository/JustificacionesRepository.php';
require_once __DIR__ . '/../Services/JustificacionesService.php';

$pdo = (new DBConnectionFactory())->createConnection();
require_once __DIR__ . '/../Repository/BitacoraRepository.php';
require_once __DIR__. '/../Services/BitacoraService.php';
$BitacoraRepository = new BitacoraRepository($pdo);
$BitacoraService = new BitacoraService($BitacoraRepository,);

$repoJust = new JustificacionesRepository($pdo);
$serviceJust = new JustificacionesService($repoJust, $BitacoraService);

$detalle = $serviceJust->Obtener_Detalle($idJustificacion);

if (!$detalle) {
    header("Location: Pendientes.php");
    exit;
}

function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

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
    <link href="../Css/JEF1.css" rel="stylesheet" />


</head>
<body id="page-top" class="bg-light">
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
                    <a class="collapse-item" href="#">Consultar Resoluciones</a>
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

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 text-gray-800">
                    <i></i> Enlace a Detalle de la Justificación
                </h1>
                <a href="Pendientes.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left" class="btn btn-secondary"></i> Volver
                </a>
            </div>

            <div class="card shadow mb-4">
                <div class="card-header py-3 card-header-custom">
                    <h6 class="m-0 font-weight-bold">
                        <i></i> Detalle de la Justificación
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="font-weight-bold">Identificación</label>
                            <input type="text" class="form-control form-control-plaintext" 
                                   value="<?= h($detalle['identificacion']) ?>" readonly />
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="font-weight-bold">Funcionario</label>
                            <input type="text" class="form-control form-control-plaintext" 
                                   value="<?= h($detalle['Funcionario']) ?>" readonly />
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="font-weight-bold">Rol</label>
                            <input type="text" class="form-control form-control-plaintext" 
                                   value="<?= h($detalle['nombre_rol']) ?>" readonly />
                        </div>
                    </div>

                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="font-weight-bold">ID Inconsistencia</label>
                            <input type="text" class="form-control form-control-plaintext" 
                                   value="<?= h($detalle['Id_inconsistencia']) ?>" readonly />
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="font-weight-bold">Tipo de Inconsistencia</label>
                            <input type="text" class="form-control form-control-plaintext" 
                                   value="<?= h($detalle['nombre_tipo']) ?>" readonly />
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="font-weight-bold">Fecha de la Inconsistencia</label>
                            <input type="text" class="form-control form-control-plaintext" 
                                   value="<?= h($detalle['Fecha_Inconsistencia']) ?>" readonly />
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="font-weight-bold">Detalle</label>
                            <textarea class="form-control form-control-plaintext" 
                                      rows="2" readonly><?= h($detalle['detalle']) ?></textarea>
                        </div>
                    </div>
  


                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="font-weight-bold">Motivo Justificación</label>
                            <input type="text" class="form-control form-control-plaintext" 
                                   value="<?= h($detalle['motivo']) ?>" readonly />
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="font-weight-bold">Fecha de Registro Justificación</label>
                            <input type="text" class="form-control form-control-plaintext" 
                                   value="<?= h($detalle['fecha_registro']) ?>" readonly />
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="font-weight-bold">Descripción Justificación</label>
                            <textarea class="form-control form-control-plaintext" 
                                      rows="4" readonly><?= h($detalle['descripcion']) ?></textarea>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="font-weight-bold">Adjunto</label>
                            <?php if (!empty($detalle['adjunto'])): ?>
                                <?php 
                                $rutaAdjunto = "../uploads/" . $detalle['adjunto']; 
                                $extension = strtolower(pathinfo($detalle['adjunto'], PATHINFO_EXTENSION));
                                $esImagen = in_array($extension, ['jpg', 'jpeg', 'png']);
                                ?>
                                
                                <?php if ($esImagen): ?>
                                    <div class="mt-2">
                                        <img src="<?= h($rutaAdjunto) ?>" 
                                             alt="Adjunto" 
                                             class="img-fluid border rounded" 
                                             style="max-width: 500px;" />
                                    </div>
                                <?php else: ?>
                                    <div class="mt-2">
                                        <a href="<?= h($rutaAdjunto) ?>" 
                                           target="_blank" 
                                           class="btn btn-danger">
                                            <i class="fas fa-file-pdf"></i> Ver PDF
                                        </a>
                                    </div>
                                <?php endif; ?>
                            <?php else: ?>
                                <p class="text-muted">Sin adjunto</p>
                            <?php endif; ?>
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

<script src="../Js/SesionControl.js"></script>
</body>
</html>
