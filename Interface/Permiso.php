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

require_once __DIR__ . '/../Repository/DBConnectionFactory.php';
require_once __DIR__ . '/../Repository/PermisoRepository.php';
require_once __DIR__. '/../Services/PermisoService.php';
require_once __DIR__ . '/../Entities/Permiso.php';
// Inicializar primero la conexion
$DBConecction = (new DBConnectionFactory())->createConnection();
// require Bitacora
require_once __DIR__ . '/../Repository/BitacoraRepository.php';
require_once __DIR__. '/../Services/BitacoraService.php';
$BitacoraRepository = new BitacoraRepository($DBConecction);
$BitacoraService = new BitacoraService($BitacoraRepository,);
// 
$PermisoRepository = new PermisoRepository($DBConecction);
$PermisoService = new PermisoService($PermisoRepository,$BitacoraService);

$motivo = $PermisoService->Cargar_Motivos();

// Filtros
$fecha_inicio = isset($_GET['Fecha_Inicio']) && $_GET['Fecha_Inicio'] !== '' ? $_GET['Fecha_Inicio'] : null;
$fecha_final = isset($_GET['Fecha_Final']) && $_GET['Fecha_Final'] !== '' ? $_GET['Fecha_Final'] : null;
$estadoSeleccionado = isset($_GET['Estado']) && $_GET['Estado'] !== '' ? $_GET['Estado'] : null;

// Paginación
$pagina = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
$regpagina = 10;
$inicio = ($pagina > 1) ? (($pagina * $regpagina) - $regpagina) : 0;

// Traer permisos con filtros y paginación
$permisos = $PermisoService->Listar_PermisosById($_SESSION['Usuario'],$inicio,$regpagina,$fecha_inicio,$fecha_final,$estadoSeleccionado);

// Traer todos los permisos filtrados sin paginación para calcular total
$todos_permisosById = $PermisoService->Listar_PermisosById($_SESSION['Usuario'],null,null,$fecha_inicio,$fecha_final,$estadoSeleccionado);

$totalPermisos = is_array($todos_permisosById) ? count($todos_permisosById) : 0;
$numeroPaginas = ($totalPermisos > 0) ? ceil($totalPermisos / $regpagina) : 1;

// Archivo adjunto
if ($_SERVER["REQUEST_METHOD"] === "POST" && !empty($_POST['formPermiso'])) {
    // Manejo de archivo adjunto
    $Adjunto = null;
    if (isset($_FILES['adjunto']) && $_FILES['adjunto']['error'] === UPLOAD_ERR_OK) {
        $directorio = __DIR__ . '/../uploads/';
        if (!file_exists($directorio)) {
            mkdir($directorio, 0777, true);
        }

        $nombreArchivo = basename($_FILES['adjunto']['name']);
        $rutaDestino = $directorio . $nombreArchivo;

        if (move_uploaded_file($_FILES['adjunto']['tmp_name'], $rutaDestino)) {
            $Adjunto = $nombreArchivo;
        }
    }

    // Crear el objeto de entidad
    $permiso = new Permiso();
    $permiso->setIdentificacion($_SESSION['Usuario']);
    $permiso->setFecha_Inicio($_POST['fechaInicio'] ?? null);
    $permiso->setFecha_Fin($_POST['fechaFin'] ?? null);
    $permiso->setHora_Inicio($_POST['horaInicio'] ?? null);
    $permiso->setHora_Fin($_POST['horaFin'] ?? null);
    $permiso->setID_Motivo($_POST['motivo'] ?? null);
    $permiso->setObservaciones($_POST['observaciones'] ?? '');
    $permiso->setAdjuntoUrl($Adjunto);
    $permiso->setEstado("P");

    // Guardar justificación a través del servicio
    $resultado = $PermisoService->Solicitar_Permiso($permiso);

    if ($resultado) {
    $mensajeSeguro = htmlspecialchars($resultado, ENT_QUOTES, 'UTF-8');
    echo "
    <script>
      document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('resultadoMensaje').textContent = '$mensajeSeguro';
        $('#resultadoModal').modal('show');
      });
    </script>";
}
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solicitud de Permiso</title>

    <!-- SB Admin 2 + Bootstrap 4.1.4 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/startbootstrap-sb-admin-2/4.1.4/css/sb-admin-2.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700,800,900" rel="stylesheet">
    
    
    <link href="../Css/site.css" rel="stylesheet" />
    <link href="../Css/Layout.css" rel="stylesheet" />
</head>
<body id="page-top">
<div id="wrapper">

    <!-- Sidebar -->
    <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
        <a class="sidebar-brand d-flex align-items-center justify-content-center" href="../Interface/Principal.php">
            <img src="../imagenes/Logo.png" alt="Logo" class="sidebar-logo" />
        </a>
        <hr class="sidebar-divider my-0">

        <li class="nav-item active">
            <a class="nav-link" href="../Interface/Principal.php">
                <i class="fas fa-fw fa-tachometer-alt"></i>
                <span>Inicio</span>
            </a>
        </li>

        <hr class="sidebar-divider">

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

        <hr class="sidebar-divider d-none d-md-block">
        <li class="nav-item text-center d-none d-md-inline">
            <button class="rounded-circle border-0" id="sidebarToggle"></button>
        </li>
    </ul>
    <!-- End Sidebar -->

    <!-- Content Wrapper -->
    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">

            <!-- Topbar -->
            <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                    <i class="fa fa-bars"></i>
                </button>

                <ul class="navbar-nav ml-auto">
                    <li class="nav-item dropdown no-arrow">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown">
                            <span class="mr-2 d-none d-lg-inline text-gray-600 small"><?= htmlspecialchars($usuarioNombre) ?></span>
                            <img class="img-profile rounded-circle" src="../imagenes/Perfil.png" alt="Foto de perfil">
                        </a>
                        <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in">
                            <div class="dropdown-divider"></div>
                            <form method="post" style="display:inline;">
                                <input type="hidden" name="logout" value="1" />
                                <button type="submit" class="dropdown-item">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Cerrar Sesión
                                </button>
                            </form>
                        </div>
                    </li>
                </ul>
            </nav>
            <!-- End Topbar -->

            <!-- Main Content -->
            <div class="container-fluid">
                <h1 class="h3 mb-4 text-gray-800">Solicitud de Permiso</h1>

                <!-- Formulario -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Nuevo Permiso</h6>
                    </div>
                    <div class="card-body">
                        <form id="formPermiso" method="post" enctype="multipart/form-data">
                        <input type="hidden" name="formPermiso" value="1">
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="fechaInicio">Fecha Inicio:</label>
                                    <input type="date" id="fechaInicio" name="fechaInicio" class="form-control" required>
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="fechaFin">Fecha Fin:</label>
                                    <input type="date" id="fechaFin" name="fechaFin" class="form-control" required>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="horaInicio">Hora Inicio:</label>
                                    <input type="time" id="horaInicio" name="horaInicio" class="form-control" required>
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="horaFin">Hora Fin:</label>
                                    <input type="time" id="horaFin" name="horaFin" class="form-control" required>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="motivo">Motivo:</label>
                                <select class="form-control" name="motivo" id="motivo" required>
                                    <option value="">Seleccione...</option>
                                    <?php foreach ($motivo as $Listar_motivos){ ?>
                                         <option value="<?= htmlspecialchars($Listar_motivos['ID_Motivo']) ?>">
                                            <?= htmlspecialchars($Listar_motivos['Nombre_Motivo']) ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="observaciones">Observaciones (máx. 300 caracteres):</label>
                                <textarea id="observaciones" name="observaciones" maxlength="300" class="form-control" rows="3"></textarea>
                            </div>

                            <div class="form-group">
                                <label for="adjunto">Adjunto (opcional):</label>
                                <input type="file" id="adjunto" name="adjunto" class="form-control-file" accept=".pdf,.jpg,.png">
                            </div>

                            <button type="submit" class="btn btn-primary btn-user btn-block">Enviar</button>
                        </form>

                        <div id="mensajeUI" class="mt-3 text-center"></div>
                    </div>
                </div>

                <!-- Historial -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Historial de Permisos</h6>
                    </div>
                    <div class="card-body">
                        <form method="get" class="form-row align-items-end">
                            <div class="form-group col-md-3">
                                <label>Estado:</label>
                                <select id="filtroEstado" name="Estado" class="form-control">
                                    <option value="">Todos</option>
                                    <option value="P" <?= isset($_GET['Estado']) && $_GET['Estado'] == 'P' ? 'selected' : '' ?>>Pendiente</option>
                                    <option value="A" <?= isset($_GET['Estado']) && $_GET['Estado'] == 'A' ? 'selected' : '' ?>>Aprobado</option>
                                    <option value="R" <?= isset($_GET['Estado']) && $_GET['Estado'] == 'R' ? 'selected' : '' ?>>Rechazado</option>
                                    <option value="E" <?= isset($_GET['Estado']) && $_GET['Estado'] == 'E' ? 'selected' : '' ?>>Enviado</option>                                   
                                </select>
                            </div>
                            <div class="form-group col-md-3">
                                <label>Desde:</label>
                                <input type="date" id="filtroDesde" name="Fecha_Inicio" class="form-control" value="<?= isset($_GET['Fecha_Inicio']) ? $_GET['Fecha_Inicio'] : '' ?>">
                            </div>
                            <div class="form-group col-md-3">
                                <label>Hasta:</label>
                                <input type="date" id="filtroHasta" name="Fecha_Final" class="form-control" value="<?= isset($_GET['Fecha_Final']) ? $_GET['Fecha_Final'] : '' ?>">
                            </div>
                            <div class="form-group col-md-3">
                                <button type="submit" class="btn btn-primary btn-block">Filtrar</button>
                            </div>
                        </form>
                        </div>

                        <div class="table-responsive">
                            <table id="tablaHistorial" class="table table-striped table-bordered table-hover mt-3">
                                <thead class="thead-dark">
                                    <tr>
                                        <th class="text-center">Fecha_Inicio</th>
                                        <th class="text-center">Fecha_Fin</th>
                                        <th class="text-center">Hora Inicio</th>
                                        <th class="text-center">Hora Fin</th>
                                        <th class="text-center">Motivo</th>
                                        <th class="text-center">Estado</th>
                                        <th class="text-center">Observaciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                   <?php if (is_array($permisos)) {
                                                foreach ($permisos as $perm){
                                        ?>
                                        <tr>
                                            <td class="text-center"><?= $perm['Fecha_Inicio'] ?></td>
                                            <td class="text-center"><?= $perm['Fecha_Fin'] ?></td>
                                            <td class="text-center"><?= $perm['Hora_Inicio'] ?></td>
                                            <td class="text-center"><?= $perm['Hora_Fin'] ?></td>
                                            <td class="text-center"><?= $perm['Motivo'] ?></td>
                                            <td class="text-center"><?= $perm['Estado'] ?></td>
                                            <td class="text-center"><?= $perm['Observaciones'] ?></td>
                                        </tr>
                                        <?php };
                                        } else {
                                            echo "<p>No hay permisos registradas.</p>";
                                        }
                                        ?>
                                </tbody>
                            </table>
                            <?php if($totalPermisos >= 1): ?>
                                <nav>
                                    <ul class="pagination justify-content-center">
                                        <?php if($pagina == 1): ?>
                                            <li class="page-item disabled">
                                                <a class="page-link" href="#" aria-label="Previous">
                                                    <span aria-hidden="true">Anterior</span>
                                                </a>
                                            </li>
                                        <?php else: ?>
                                            <li class="page-item">
                                                <a class="page-link" href="Listado_Marcas.php?pagina=<?= $pagina-1 ?>&Fecha_Inicio=<?= $fecha_inicio ?>&Fecha_Final=<?= $fecha_final ?>&Area=<?= urlencode($areaSeleccionada) ?>" aria-label="Previous">
                                                    <span aria-hidden="true">Anterior</span>
                                                </a>
                                            </li>
                                        <?php endif; ?>

                                        <?php for($i=1; $i<= $numeroPaginas; $i++): ?>
                                            <li class="page-item <?= $pagina == $i ? 'active' : '' ?>">
                                                <a class="page-link" href="Listado_Marcas.php?pagina=<?= $i ?>&Fecha_Inicio=<?= $fecha_inicio ?>&Fecha_Final=<?= $fecha_final ?>&Area=<?= urlencode($areaSeleccionada) ?>"><?= $i ?></a>
                                            </li>
                                        <?php endfor; ?>

                                        <?php if($pagina == $numeroPaginas): ?>
                                            <li class="page-item disabled">
                                                <a class="page-link" href="#" aria-label="Next">
                                                    <span aria-hidden="true">Siguiente</span>
                                                </a>
                                            </li>
                                        <?php else: ?>
                                            <li class="page-item">
                                                <a class="page-link" href="Listado_Marcas.php?pagina=<?= $pagina+1 ?>&Fecha_Inicio=<?= $fecha_inicio ?>&Fecha_Final=<?= $fecha_final ?>&Area=<?= urlencode($areaSeleccionada) ?>" aria-label="Next">
                                                    <span aria-hidden="true">Siguiente</span>
                                                </a>
                                            </li>
                                        <?php endif; ?>
                                    </ul>
                                </nav>

                                <?php endif; ?>

                        </div>
                    </div>
                </div>

            </div>
            <!-- End Container Fluid -->
        </div>
        <!-- End Content -->
    </div>
    <!-- End Content Wrapper -->
</div>
<!-- End Wrapper -->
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

<!-- Modal de resultado -->
<div class="modal fade" id="resultadoModal" tabindex="-1" role="dialog" aria-labelledby="resultadoModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="resultadoModalLabel">Resultado</h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Cerrar">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body" id="resultadoMensaje">
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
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
