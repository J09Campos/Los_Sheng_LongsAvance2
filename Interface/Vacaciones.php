<?php
// Vacaciones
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

$usuarioLogueado = $_SESSION['Usuario'];

require_once __DIR__ . '/../Repository/DBConnectionFactory.php';
require_once __DIR__ . '/../Entities/Vacaciones.php';
require_once __DIR__ . '/../Repository/VacacionesRepository.php';
require_once __DIR__ . '/../Services/VacacionesService.php';

$pdo = (new DBConnectionFactory())->createConnection();
require_once __DIR__ . '/../Repository/BitacoraRepository.php';
require_once __DIR__. '/../Services/BitacoraService.php';
$BitacoraRepository = new BitacoraRepository($pdo);
$BitacoraService = new BitacoraService($BitacoraRepository,);

$repo = new VacacionesRepository($pdo);
$service = new VacacionesService($repo, $BitacoraService);

$mensaje = '';
$solicitud = null;
$tituloModal = '';
$historial = [];
$identHist = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'solicitar') {
    $ident = $usuarioLogueado;
    $ini   = $_POST['Fecha_Inicio'] ?? '';
    $fin   = $_POST['Fecha_Fin'] ?? '';

    $resp = $service->solicitar($ident, $ini, $fin);
    $solicitud = $resp['vacaciones'] ?? null;
    $mensaje   = $resp['mensaje'] ?? '';

    $_SESSION['mensaje_vac'] = $mensaje;

    header("Location: Vacaciones.php");
    exit;
}

if (isset($_SESSION['mensaje_vac'])) {
    $mensaje = $_SESSION['mensaje_vac'];
    unset($_SESSION['mensaje_vac']);
}

$ok = stripos($mensaje, 'exitos') !== false || stripos($mensaje, 'registr') !== false;
$tituloModal = $ok ? 'Solicitud Exitosa' : 'Error en la Solicitud';

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['Identificacion_Hist'])) {
    $identHist = trim($_GET['Identificacion_Hist'] ?? '');
}

if ($identHist === '') {
    $identHist = $usuarioLogueado;
}

$paginaActual = isset($_GET['pagina']) ? max(1, (int)$_GET['pagina']) : 1;
$tamPagina = 10;

$historialCompleto = [];
if ($identHist !== '') {
    $historialCompleto = $service->historial($identHist, 1, 9999);
}

$totalRegistros = count($historialCompleto);
$totalPaginas = max(1, ceil($totalRegistros / $tamPagina));

$inicio = ($paginaActual - 1) * $tamPagina;
$historial = array_slice($historialCompleto, $inicio, $tamPagina);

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
                    <a class="collapse-item" href="#">Aprobación Justificaciones</a>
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
  <div id="wrapper">
    <div id="content-wrapper" class="d-flex flex-column">
      <div id="content">
        
        <div class="container-fluid">

          <!-- Page Heading -->
          <h1 class="h3 mb-4 text-gray-800">Administración de Vacaciones</h1>

          <!-- Solicitar Vacaciones Card -->
          <div class="card shadow mb-4">
            <div class="card-header py-3 card-header-custom">
              <h6 class="m-0 font-weight-bold">Solicitar Vacaciones</h6>
            </div>
            <div class="card-body">
              <form method="post" autocomplete="off">
                <input type="hidden" name="accion" value="solicitar" />
                <div class="form-row">
                  <div class="form-group col-md-6">
                    <label for="Fecha_Inicio">Fecha Inicio</label>
                    <input type="date" class="form-control" id="Fecha_Inicio" name="Fecha_Inicio" 
                           value="<?= isset($_POST['Fecha_Inicio']) ? h($_POST['Fecha_Inicio']) : '' ?>"/>
                  </div>
                  <div class="form-group col-md-6">
                    <label for="Fecha_Fin">Fecha Fin</label>
                    <input type="date" class="form-control" id="Fecha_Fin" name="Fecha_Fin" 
                           value="<?= isset($_POST['Fecha_Fin']) ? h($_POST['Fecha_Fin']) : '' ?>"/>
                  </div>
                </div>
                <button type="submit" class="btn btn-primary">
                  <i></i> Solicitar
                </button>
              </form>
            </div>
          </div>

          <!-- Historial -->
          <div class="card shadow mb-4">
            <div class="card-header py-3 card-header-custom">
              <h6 class="m-0 font-weight-bold">Historial de Vacaciones</h6>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered table-hover" style="width: 100%;">
                   <thead class="thead-dark">
                    <tr>
                      <th style="width: 10%;" class="text-center">ID</th>
                      <th style="width: 15%;" class="text-center">Fecha Inicio</th>
                      <th style="width: 15%;" class="text-center">Fecha Fin</th>
                      <th style="width: 15%;" class="text-center">Estado</th>
                      <th class="text-center">Observaciones </th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php if (empty($historial)): ?>
                      <tr>
                        <td colspan="5" class="text-center text-muted">Sin registros de vacaciones</td>
                      </tr>
                    <?php else: ?>
                      <?php foreach ($historial as $v): ?>
                        <?php
                          $estadoTexto = $v->ID_Estado;
                        ?>
                        <tr>
                          <td class="text-center"><?= h($v->ID_Vacaciones ?? '') ?></td>
                          <td class="text-center"><?= h($v->Vac_Fecha_Inicio ?? '') ?></td>
                          <td class="text-center"><?= h($v->Vac_Fecha_Fin ?? '') ?></td>
                          <td class="text-center">
                            <span class="badge badge-<?= $estadoBadge ?>">
                              <i></i> <?= $estadoTexto ?>
                            </span>
                          </td>
                          <td class="text-center"><?= h($v->Observaciones ?? '-') ?></td>
                        </tr>
                      <?php endforeach; ?>
                    <?php endif; ?>
                  </tbody>
                </table>
              </div>

            <nav aria-label="Paginación">
              <ul class="pagination justify-content-center">
                <li class="page-item <?= $paginaActual <= 1 ? 'disabled' : '' ?>">
                  <a class="page-link" href="?pagina=<?= $paginaActual - 1 ?>&Identificacion_Hist=<?= h($identHist) ?>">Anterior</a>
                </li>
                <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>
                  <li class="page-item <?= $i === $paginaActual ? 'active' : '' ?>">
                    <a class="page-link" href="?pagina=<?= $i ?>&Identificacion_Hist=<?= h($identHist) ?>"><?= $i ?></a>
                  </li>
                <?php endfor; ?>
                <li class="page-item <?= $paginaActual >= $totalPaginas ? 'disabled' : '' ?>">
                  <a class="page-link" href="?pagina=<?= $paginaActual + 1 ?>&Identificacion_Hist=<?= h($identHist) ?>">Siguiente</a>
                </li>

              </ul>
            </nav>

            </div>
          </div>

        </div>
      </div>
    </div>
  </div>

  <!-- Modal de Mensaje del Sistema -->
  <div class="modal fade" id="systemMessageModal" tabindex="-1" role="dialog" aria-labelledby="modalTitle" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title" id="modalTitle"><?= h($tituloModal) ?></h5>
          <button type="button" class="close text-white" data-dismiss="modal" aria-label="Cerrar">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <?= h($mensaje) ?>
        </div>
        <div class="modal-footer">
          <button class="btn btn-secondary" type="button" data-dismiss="modal">Cerrar</button>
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
 
<div class="modal fade" id="sessionExpiredModal" tabindex="-1" role="dialog" aria-labelledby="sessionExpiredModalLabel" aria-hidden="true">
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
  <script>
    $(document).ready(function () {
      var modalMessage = "<?= addslashes($mensaje) ?>";
      if (modalMessage.length > 0) {
        $('#systemMessageModal').modal('show');
      }
    });
  </script>

</body>
</html>
