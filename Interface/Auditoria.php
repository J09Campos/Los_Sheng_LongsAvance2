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

require_once __DIR__ . '/../Repository/DBConnectionFactory.php';
require_once __DIR__ . '/../Repository/ResolucionesRepository.php';
require_once __DIR__ . '/../Services/ResolucionesService.php';

$pdo = (new DBConnectionFactory())->createConnection();
require_once __DIR__ . '/../Repository/BitacoraRepository.php';
require_once __DIR__. '/../Services/BitacoraService.php';
$BitacoraRepository = new BitacoraRepository($pdo);
$BitacoraService = new BitacoraService($BitacoraRepository,);

$repo = new ResolucionRepository($pdo);
$service = new ResolucionService($repo, $BitacoraService);

// Obtener TODAS las resoluciones sin paginar
$resoluciones = $service->Obtener_Resolucion();

// NO hacer paginación en PHP, dejar que JavaScript lo haga
$resolucionesPaginadas = $resoluciones;

function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

?>



<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Consultar Resoluciones</title>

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

                        <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in">
                            <div class="dropdown-divider"></div>

                            <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                                <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                Cerrar Sesión
                            </a>
                        </div>
                    </li>
                </ul>
            </nav>

            <div class="container-fluid mt-4">
                <!-- Page Heading -->
                <h1 class="h3 mb-4 text-gray-800">
                    Auditoria Decisiones
                </h1>

                <!-- TAB 1: RESOLUCIONES -->
                <div class="tab-pane active" id="resoluciones" role="tabpanel">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">
                                <i class="fas fa-file-alt"></i> Decisiones Tomadas
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="row mb-3">
                                    <div class="col-md-2">
                                        <label class="small font-weight-bold">Tipo</label>
                                        <select id="filtroResTipo" class="form-control">
                                            <option value="">Todos</option>
                                            <option value="JUS">Justificación</option>
                                            <option value="PER">Permiso</option>
                                            <option value="VAC">Vacación</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="small font-weight-bold">Funcionario</label>
                                        <select id="filtroResFuncionario" class="form-control">
                                            <option value="">Todos</option>
                                            <?php 
                                            $funcionariosRes = [];
                                            foreach ($resoluciones as $r) {
                                                if (!isset($funcionariosRes[$r['Identificacion_Solicitante']])) {
                                                    $funcionariosRes[$r['Identificacion_Solicitante']] = $r['Funcionario'];
                                                }
                                            }
                                            foreach ($funcionariosRes as $id => $nombre): 
                                            ?>
                                                <option value="<?= htmlspecialchars($id) ?>">
                                                    <?= htmlspecialchars($id) ?> - <?= htmlspecialchars($nombre) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="small font-weight-bold">Fecha Inicio</label>
                                        <input type="date" id="filtroResFechaInicio" class="form-control">
                                    </div>
                                    <div class="col-md-2">
                                        <label class="small font-weight-bold">Fecha Final</label>
                                        <input type="date" id="filtroResFechaFinal" class="form-control">
                                    </div>
                                    <div class="col-md-2">
                                        <label class="small font-weight-bold">Estado</label>
                                        <select id="filtroResEstado" class="form-control">
                                            <option value="">Todos</option>
                                            <option value="Aprobada">Aprobado</option>
                                            <option value="Rechazada">Rechazado</option>
                                        </select>
                                    </div>
                                    <div class="col-md-1 d-flex align-items-end">
                                        <button class="btn btn-primary btn-block" onclick="aplicarFiltros()">
                                            <i></i> Filtrar
                                        </button>
                                    </div>
                                    
                                </div>


                            <div class="table-responsive">
                                <table class="table table-striped table-bordered table-hover" id="tablaResoluciones" style="width: 100%;">
                                    <thead class="thead-dark">
                                        <tr>
                                            <th style="width: 8%;" class="text-center">ID</th>
                                            <th style="width: 12%;" class="text-center">Tipo</th>
                                            <th style="width: 15%;" class="text-center">Identificación</th>
                                            <th style="width: 15%;" class="text-center">Solicitante</th>
                                            <th style="width: 12%;" class="text-center">Fecha Inicio</th>
                                            <th style="width: 12%;" class="text-center">Fecha Fin</th>
                                            <th style="width: 12%;" class="text-center">Decisión</th>
                                            <th style="width: 12%;" class="text-center">Fecha Resolución</th>
                                            <th class="text-center">Observaciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($resolucionesPaginadas)): ?>
                                        <tr>
                                            <td colspan="9" class="text-center text-muted">Sin registros de resoluciones</td>
                                        </tr>
                                        <?php else: ?>
                                            <?php foreach ($resolucionesPaginadas as $r): ?>
                                            <tr>
                                                <td class="text-center"><?= h($r['ID_Resolucion']) ?></td>
                                                <td class="text-center"><?= h($r['Nombre_Tipo_Resolucion']) ?></td>
                                                <td class="text-center"><?= h($r['Identificacion_Solicitante']) ?></td>
                                                <td class="text-center"><?= h($r['Funcionario']) ?></td>
                                                <td class="text-center"><?= h($r['Fecha_Inicio']) ?></td>
                                                <td class="text-center"><?= h($r['Fecha_Fin']) ?></td>
                                                <td class="text-center"><?= h($r['Estado']) ?></td>
                                                <td class="text-center"><?= h($r['Fecha_Resolucion'] ?? '-') ?></td>
                                                <td class="text-center"><?= h($r['Observaciones'] ?? '-') ?></td>
                                            </tr>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>

                            <nav id="paginacionOriginal" aria-label="Paginación de Resoluciones">
                                <ul class="pagination justify-content-center"></ul>
                            </nav>

                        </div>
                        <div class="col-md-1 d-flex align-items-end">
                                        <button class="btn btn-success btn-block" onclick="exportarCSV()">
                                            <i></i> CSV
                                        </button>
                        </div>
                        <br>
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
<script src="../Js/Auditoria.js"></script>




</body>
</html>
