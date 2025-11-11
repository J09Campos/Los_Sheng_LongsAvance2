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

// Validar que sea jefe
if ($rol !== 'JEF') {
    header("Location: Principal.php");
    exit;
}

require_once __DIR__ . '/../Repository/DBConnectionFactory.php';
require_once __DIR__ . '/../Repository/JustificacionesRepository.php';
require_once __DIR__ . '/../Services/JustificacionesService.php';

require_once __DIR__ . '/../Repository/PermisosRepository.php';
require_once __DIR__ . '/../Services/PermisosService.php';

require_once __DIR__ . '/../Repository/VacRepository.php';
require_once __DIR__ . '/../Services/VacService.php';

$pdo = (new DBConnectionFactory())->createConnection();
require_once __DIR__ . '/../Repository/BitacoraRepository.php';
require_once __DIR__. '/../Services/BitacoraService.php';
$BitacoraRepository = new BitacoraRepository($pdo);
$BitacoraService = new BitacoraService($BitacoraRepository,);

$repoJust = new JustificacionesRepository($pdo);
$serviceJust = new JustificacionesService($repoJust, $BitacoraService);

$repoPermi = new PermisosRepository($pdo);
$servicePermi = new PermisosService($repoPermi, $BitacoraService);

$repoVac = new VacRepository($pdo);
$serviceVac = new VacService($repoVac, $BitacoraService);
// Obtener datos de las tres tablas
$justificaciones = $serviceJust->Obtener_Pendientes();
$permisos = $servicePermi->Obtener_Permisos_Pendientes();
$vacaciones = $serviceVac->Obtener_Vacacion_Pendientes();

// Procesar resolución de justificaciones
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion'])) {
    if ($_POST['accion'] === 'resolver_justificacion') {
        $id = (int)$_POST['id_justificacion'];
        $decision = $_POST['decision'];
        $obs = $_POST['observacion'];
        
        $mensaje = $serviceJust->Resolver_Justificacion($id, $decision, $obs);
        
        $_SESSION['mensaje_resolucion'] = $mensaje;
        header("Location: Pendientes.php");
        exit;
    }

    if ($_POST['accion'] === 'resolver_permiso') {
        $id = (int)$_POST['id_permiso'];
        $decision = $_POST['decision'];
        $obs = $_POST['observacion'];
        
        $mensaje = $servicePermi->Resolver_Permiso($id, $decision, $obs);
        $_SESSION['mensaje_resolucion'] = $mensaje;
        
        header("Location: Pendientes.php");
        exit;
    }

 if ($_POST['accion'] === 'resolver_vacacion') {
    $id = (int)$_POST['id_vacacion']; 
    $decision = $_POST['decision'];
    $obs = $_POST['observacion'];
    
    $mensaje = $serviceVac->Resolver_Vacacion($id, $decision, $obs);
    $_SESSION['mensaje_resolucion'] = $mensaje;
    
    $pag_vac = $_SESSION['paginaVacaciones'] ?? 1;
    header("Location: Pendientes.php?pag={$pag_vac}&tab=vac");
    exit;
}

}

// Paginación 

$justificacionesPaginadas = $justificaciones;
$permisosPaginados = $permisos;
$vacacionesPaginadas = $vacaciones;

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

<div class="container-fluid mt-4">
    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">
        Gestión de Aprobaciones
    </h1>

<!-- Pestañas de navegación -->
    <ul class="nav nav-tabs nav-tabs-custom" id="myTab" role="tablist">
        <li class="nav-item">
            <a class="nav-link active" id="justificaciones-tab" data-toggle="tab" href="#justificaciones" role="tab">
                <i class="fas fa-file-alt"></i> Justificaciones
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="permisos-tab" data-toggle="tab" href="#permisos" role="tab">
                <i class="fas fa-calendar-alt"></i> Permisos
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="vacaciones-tab" data-toggle="tab" href="#vacaciones" role="tab">
                <i class="fas fa-umbrella-beach"></i> Vacaciones
            </a>
        </li>
    </ul>

    <!-- Contenido de las pestañas -->
<div class="tab-content" id="myTabContent">
    
    <!-- TAB 1: JUSTIFICACIONES -->
    <div class="tab-pane active" id="justificaciones" role="tabpanel">
        <div class="card shadow mb-4">
            <div class="card-body">

                <div class="row mb-3">
                    <div class="col-md-3">
                        <label class="small font-weight-bold">Funcionario</label>
                <select id="filtroJustFuncionario" class="form-control">
                        <option value="">Todos</option>
                        <?php 
                        $funcionariosJust = [];
                        foreach ($justificaciones as $j) {
                            if (!isset($funcionariosJust[$j['identificacion']])) {
                                $funcionariosJust[$j['identificacion']] = $j['Funcionario'];
                            }
                        }
                        foreach ($funcionariosJust as $id => $nombre): 
                        ?>
                            <option value="<?= htmlspecialchars($id) ?>">
                                <?= htmlspecialchars($id) ?> - <?= htmlspecialchars($nombre) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    </div>
                    <div class="col-md-2">
                        <label class="small font-weight-bold">Fecha Inicio</label>
                        <input type="date" id="filtroJustFechaInicio" class="form-control">
                    </div>
                    <div class="col-md-2">
                        <label class="small font-weight-bold">Fecha Final</label>
                        <input type="date" id="filtroJustFechaFinal" class="form-control">
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button class="btn btn-primary btn-block" onclick="aplicarFiltrosJust()">
                            <i></i> Filtrar
                        </button>
                    </div>
                </div>


                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover" id="tablaJustificaciones" style="width: 100%;">
                         <thead class="thead-dark">
                            <tr>
                                <th style="width: 17%;" class="text-center">Identificación Funcionario</th>
                                <th style="width: 12%;" class="text-center">Nombre Funcionario</th>
                                <th style="width: 10%;" class="text-center">Tipo</th>
                                <th style="width: 10%;" class="text-center">Fecha</th>
                                <th style="width: 12%;" class="text-center">Motivo</th>
                                <th class="text-center">Descripción</th>
                                <th style="width: 8%;"  class="text-center">Adjunto</th>
                                <th style="width: 10%;" class="text-center">Acciones</th>
                                <th style="width: 10%;" class="text-center">Enlace Detalle</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($justificaciones)): ?>
                            <tr>
                                <td colspan="8" class="text-center text-muted">
                                    No hay justificaciones pendientes
                                </td>
                            </tr>
                            <?php else: ?>
                               <?php foreach ($justificacionesPaginadas as $j): ?>
                                <tr>
                                    <td class="text-center"><?= h($j['identificacion']) ?></td>
                                    <td class="text-center"><?= h($j['Funcionario']) ?></td>
                                    <td class="text-center"><?= h($j['nombre_rol']) ?></td>
                                    <td class="text-center"><?= h($j['fecha']) ?></td>
                                    <td class="text-center"><?= h($j['motivo']) ?></td>
                                    <td class="text-center"><?= h($j['descripcion']) ?></td>
                                    <td class="text-center">
                                        <?php if (!empty($j['adjunto'])): ?>
                                            <?php 
                                            $rutaAdjunto = "../uploads/" . $j['adjunto']; 
                                            $extension = strtolower(pathinfo($j['adjunto'], PATHINFO_EXTENSION));
                                            $esImagen = in_array($extension, ['jpg', 'jpeg', 'png']);
                                            ?>
                                            
                                            <?php if ($esImagen): ?>
                                                <button class="btn btn-sm btn-info" 
                                                        onclick="mostrarImagen('<?= h($rutaAdjunto) ?>')" 
                                                        title="Ver imagen">
                                                    <i class="fas fa-image"></i>
                                                </button>
                                            <?php else: ?>
                                                <a href="<?= h($rutaAdjunto) ?>" 
                                                   target="_blank" 
                                                   class="btn btn-sm btn-danger" 
                                                   title="Ver PDF">
                                                    <i class="fas fa-file-pdf"></i>
                                                </a>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-success" 
                                                onclick="abrirModalJustificacion(<?= $j['id_justificacion'] ?? 0 ?>, 'Aprobada')"
                                                title="Aprobar">
                                            <i class="fas fa-check"></i>
                                        </button>
                                        <button class="btn btn-sm btn-danger" 
                                                onclick="abrirModalJustificacion(<?= $j['id_justificacion'] ?? 0 ?>, 'Rechazada')"
                                                title="Rechazar">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </td>
                                     <td class="text-center">
                                        <a href="Detalle_Justificaciones.php?id=<?= $j['id_justificacion'] ?? 0 ?>" 
                                        class="text-dark text-decoration-none"
                                        style="color: #4e73df; font-weight: 600;">
                                        Detalle
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Paginación de Justificaciones -->
                <nav id="paginacionJust" aria-label="Paginación de Justificaciones">
                    <ul class="pagination justify-content-center"></ul>
                </nav>


            </div>
        </div>
    </div>


    <!-- TAB 2: PERMISOS -->
    <div class="tab-pane fade" id="permisos" role="tabpanel">
        <div class="card shadow mb-4">
            <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-3">
                            <label class="small font-weight-bold">Funcionario</label>
                        <select id="filtroPermFuncionario" class="form-control">
                            <option value="">Todos</option>
                            <?php 
                            $funcionariosPerm = [];
                            foreach ($permisos as $p) {
                                if (!isset($funcionariosPerm[$p['identificacion']])) {
                                    $funcionariosPerm[$p['identificacion']] = $p['Funcionario'];
                                }
                            }
                            foreach ($funcionariosPerm as $id => $nombre): 
                            ?>
                                <option value="<?= htmlspecialchars($id) ?>">
                                    <?= htmlspecialchars($id) ?> - <?= htmlspecialchars($nombre) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        </div>
                        <div class="col-md-2">
                            <label class="small font-weight-bold">Fecha Inicio</label>
                            <input type="date" id="filtroPermFechaInicio" class="form-control">
                        </div>
                        <div class="col-md-2">
                            <label class="small font-weight-bold">Fecha Final</label>
                            <input type="date" id="filtroPermFechaFinal" class="form-control">
                        </div>
                       <div class="col-md-2 d-flex align-items-end">
                            <button class="btn btn-primary btn-block" onclick="aplicarFiltrosPerm()">
                                <i></i> Filtrar
                            </button>
                        </div>
                    </div>

                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover" id="tablaPermisos" style="width: 100%;">
                         <thead class="thead-dark">
                            <tr>
                                <th style="width: 15%;" class="text-center">Identificación Funcionario</th>
                                <th style="width: 15%;" class="text-center">Nombre Funcionario</th>
                                <th style="width: 5%;" class="text-center">Tipo</th>
                                <th style="width: 25%;" class="text-center">Fechas/Horas</th>
                                <th style="width: 12%;" class="text-center">Motivo</th>
                                <th style="width: 12%;" class="text-center" >Observación</th>
                                <th style="width: 3%;" class="text-center">Adjunto</th>
                                <th style="width: 3%;" class="text-center">Acciones</th>
                                <th style="width: 3%;" class="text-center">Detalle</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($permisos)): ?>
                            <tr>
                                <td colspan="8" class="text-center text-muted">
                                    No hay permisos pendientes
                                </td>
                            </tr>
                            <?php else: ?>
                                <?php foreach ($permisosPaginados as $p): ?>
                                <tr>
                                    <td class="text-center"><?= h($p['identificacion']) ?></td>
                                    <td class="text-center"><?= h($p['Funcionario']) ?></td>
                                    <td class="text-center"><?= h($p['nombre_rol']) ?></td>
                                    <td class="text-center"><?= h($p['Fechas']) ?></td>
                                    <td class="text-center"><?= h($p['nombre_motivo']) ?></td>
                                    <td class="text-center"><?= h($p['observaciones']) ?></td>
                                    <td class="text-center">
                                        <?php if (!empty($p['adjunto_url'])): ?>
                                            <?php 
                                            $rutaAdjunto = "../uploads/" . $p['adjunto_url']; 
                                            $extension = strtolower(pathinfo($p['adjunto_url'], PATHINFO_EXTENSION));
                                            $esImagen = in_array($extension, ['jpg', 'jpeg', 'png']);
                                            ?>
                                            
                                            <?php if ($esImagen): ?>
                                                <button class="btn btn-sm btn-info" 
                                                        onclick="mostrarImagen('<?= h($rutaAdjunto) ?>')" 
                                                        title="Ver imagen">
                                                    <i class="fas fa-image"></i>
                                                </button>
                                            <?php else: ?>
                                                <a href="<?= h($rutaAdjunto) ?>" 
                                                   target="_blank" 
                                                   class="btn btn-sm btn-danger" 
                                                   title="Ver PDF">
                                                    <i class="fas fa-file-pdf"></i>
                                                </a>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-success" 
                                                onclick="abrirModalPermiso(<?= $p['ID_permiso'] ?? 0 ?>, 'A')"
                                                title="Aprobar">
                                            <i class="fas fa-check"></i>
                                        </button>
                                        <button class="btn btn-sm btn-danger" 
                                                onclick="abrirModalPermiso(<?= $p['ID_permiso'] ?? 0 ?>, 'R')"
                                                title="Rechazar">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </td>
                                    <td class="text-center">
                                        <a href="Detalle_Permisos.php?id=<?= $p['ID_permiso'] ?? 0 ?>" 
                                        class="text-dark text-decoration-none"
                                        style="color: #4e73df; font-weight: 600;">
                                        Detalle
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <nav id="paginacionPerm" aria-label="Paginación de Permisos">
                    <ul class="pagination justify-content-center"></ul>
                </nav>
            </div>
        </div>
    </div>


    <!-- TAB 3: VACACIONES -->
    <div class="tab-pane fade" id="vacaciones" role="tabpanel">
        <div class="card shadow mb-4">
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-3">
                        <label class="small font-weight-bold">Funcionario</label>
                    <select id="filtroVacFuncionario" class="form-control">
                        <option value="">Todos</option>
                        <?php 
                        $funcionariosVac = [];
                        foreach ($vacaciones as $v) {
                            if (!isset($funcionariosVac[$v['identificacion']])) {
                                $funcionariosVac[$v['identificacion']] = $v['Funcionario'];
                            }
                        }
                        foreach ($funcionariosVac as $id => $nombre): 
                        ?>
                            <option value="<?= htmlspecialchars($id) ?>">
                                <?= htmlspecialchars($id) ?> - <?= htmlspecialchars($nombre) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    </div>
                    <div class="col-md-2">
                        <label class="small font-weight-bold">Fecha Inicio</label>
                        <input type="date" id="filtroVacFechaInicio" class="form-control">
                    </div>
                    <div class="col-md-2">
                        <label class="small font-weight-bold">Fecha Final</label>
                        <input type="date" id="filtroVacFechaFinal" class="form-control">
                    </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button class="btn btn-primary btn-block" onclick="aplicarFiltrosVac()">
                                <i></i> Filtrar
                            </button>
                        </div>
                </div>


                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover" id="tablaVacaciones" style="width: 100%;">
                        <thead class="thead-dark">
                            <tr>
                                <th class="text-center" style="width: 15%;">Identificación Funcionario</th>
                                <th class="text-center" style="width: 20%;">Nombre Funcionario</th>
                                <th class="text-center" style="width: 15%;">Tipo</th>
                                <th class="text-center" style="width: 20%;">Fechas</th>
                                <th class="text-center" style="width: 20%;" class="text-center">Acciones</th>
                                <th style="width: 20%;" class="text-center">Enlace Detalle</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($vacaciones)): ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted">
                                    No hay vacaciones pendientes
                                </td>
                            </tr>
                            <?php else: ?>
                                <?php foreach ($vacacionesPaginadas as $v): ?>
                                <tr>
                                    <td class="text-center"><?= h($v['identificacion']) ?></td>
                                    <td class="text-center"><?= h($v['Funcionario']) ?></td>
                                    <td class="text-center"><?= h($v['nombre_rol']) ?></td>
                                    <td class="text-center"><?= h($v['Fechas']) ?></td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-success" 
                                                onclick="abrirModalVacacion(<?= $v['ID_Vacaciones'] ?? 0 ?>, 'A')"
                                                title="Aprobar">
                                            <i class="fas fa-check"></i>
                                        </button>
                                        <button class="btn btn-sm btn-danger" 
                                                onclick="abrirModalVacacion(<?= $v['ID_Vacaciones'] ?? 0 ?>, 'R')"
                                                title="Rechazar">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </td>
                                      <td class="text-center">
                                        <a href="Detalle_Vacaciones.php?id=<?= $v['ID_Vacaciones'] ?? 0 ?>" 
                                        class="text-dark text-decoration-none"
                                        style="color: #4e73df; font-weight: 600;">
                                        Detalle
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <nav id="paginacionVac" aria-label="Paginación de Vacaciones">
                    <ul class="pagination justify-content-center"></ul>
                </nav>
            </div>
        </div>
    </div>

</div>


<!-- Modal para resolver justificaciones -->
<div class="modal fade" id="modalResolverJustificacion" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form method="post">
                <input type="hidden" name="accion" value="resolver_justificacion" />
                <input type="hidden" name="id_justificacion" id="modal_id_justificacion" />
                <input type="hidden" name="decision" id="modal_decision" />
                
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="modal_titulo">Resolver Justificación</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p id="modal_mensaje"></p>
                    <div class="form-group">
                        <label for="observacion">Observación Obligatoria</label>
                        <textarea class="form-control" 
                                  name="observacion" 
                                  id="observacion" 
                                  rows="4" 
                                  placeholder="Escriba su observación aquí (mínimo 10 caracteres)..."
                                  oninput="validarLongitud()"></textarea>
                        <small class="form-text text-muted">Mínimo 10 caracteres requeridos</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="submit" 
                            class="btn btn-primary" 
                            id="modal_btn_confirmar" 
                            disabled>
                        Salvar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal para resolver permisos -->
<div class="modal fade" id="modalResolverPermiso" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form method="post">
                <input type="hidden" name="accion" value="resolver_permiso" />
                <input type="hidden" name="id_permiso" id="modal_id_permiso" />
                <input type="hidden" name="decision" id="modal_decision_permiso" />
                
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="modal_titulo_permiso">Resolver Permiso</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p id="modal_mensaje_permiso"></p>
                    <div class="form-group">
                        <label for="observacion_permiso">Observación Obligatoria</label>
                        <textarea class="form-control" 
                                  name="observacion" 
                                  id="observacion_permiso" 
                                  rows="4" 
                                  placeholder="Escriba su observación aquí (mínimo 10 caracteres)..."
                                  oninput="validarLongitudPermiso()"></textarea>
                        <small class="form-text text-muted">Mínimo 10 caracteres requeridos</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="submit" 
                            class="btn btn-primary" 
                            id="modal_btn_confirmar_permiso" 
                            disabled>
                        Confirmar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal para resolver vacaciones -->
<div class="modal fade" id="modalResolverVacacion" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form method="post">
                <input type="hidden" name="accion" value="resolver_vacacion" />
                <input type="hidden" name="id_vacacion" id="modal_id_vacacion" />
                <input type="hidden" name="decision" id="modal_decision_vacacion" />
                
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="modal_titulo_vacacion">Resolver Vacación</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p id="modal_mensaje_vacacion"></p>
                    <div class="form-group">
                        <label for="observacion_vacacion">Observación Obligatoria</label>
                        <textarea class="form-control" 
                                  name="observacion" 
                                  id="observacion_vacacion" 
                                  rows="4" 
                                  placeholder="Escriba su observación aquí (mínimo 10 caracteres)..."
                                  oninput="validarLongitudVacacion()"></textarea>
                        <small class="form-text text-muted">Mínimo 10 caracteres requeridos</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="submit" 
                            class="btn btn-primary" 
                            id="modal_btn_confirmar_vacacion" 
                            disabled>
                        Confirmar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


<!-- Modal para mostrar imagen adjunta -->
<div class="modal fade" id="modalImagen" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="fas fa-image"></i> Imagen Adjunta
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body text-center p-0">
                <img id="imagenAdjunto" 
                     src="" 
                     alt="Adjunto" 
                     class="img-fluid" 
                     style="max-height: 70vh; width: auto;" />
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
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
<script src="../Js/Pendientes.js"></script>



</body>
</html>
