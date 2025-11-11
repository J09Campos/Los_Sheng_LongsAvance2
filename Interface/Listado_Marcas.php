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
    require_once __DIR__ . '/../Entities/Marcas.php';
    require_once __DIR__ . '/../Repository/Marcas_Repository.php';
    require_once __DIR__ . '/../Services/Marcas_Service.php';

    // Inicializar primero la conexion
    $DBConecction = (new DBConnectionFactory())->createConnection();
    // require Bitacora
    require_once __DIR__ . '/../Repository/BitacoraRepository.php';
    require_once __DIR__. '/../Services/BitacoraService.php';
    $BitacoraRepository = new BitacoraRepository($DBConecction);
    $BitacoraService = new BitacoraService($BitacoraRepository,);
    // 
    $Marcas_Repository = new MarcasRepository($DBConecction);
    $Marcas_Service = new Marcas_Service($Marcas_Repository,$BitacoraService);

    $Identificacion = $_SESSION['Usuario'];
    $area = $Marcas_Service->Cargar_Areas($Identificacion);

    $fecha_inicio = isset($_GET['Fecha_Inicio']) && $_GET['Fecha_Inicio'] !== '' ? $_GET['Fecha_Inicio']: null;
    $fecha_final = isset($_GET['Fecha_Final']) && $_GET['Fecha_Final'] !== '' ? $_GET['Fecha_Final'] : null;

    $areaSeleccionada = isset($_GET['Area']) && $_GET['Area'] !== '' ? $_GET['Area'] : null;

    // Paginación
    $pagina = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
    $regpagina = 10;
    $inicio = ($pagina > 1) ? (($pagina * $regpagina)-$regpagina) : 0;

    // Traer marcas con filtros
    $marca = $Marcas_Service->Listar_Marcas($Identificacion, $inicio, $regpagina, $fecha_inicio, $fecha_final, $areaSeleccionada);
    $todas_marcasById = $Marcas_Service->Listar_Marcas($Identificacion, null, null, $fecha_inicio, $fecha_final, $areaSeleccionada);

    $totalMarcas = count($todas_marcasById);
    $numeroPaginas = ceil($totalMarcas / $regpagina);

   // Exportar CSV
if (isset($_POST['exportar'])) {
    // Configurar cabeceras para descarga del archivo
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=empleados.csv');

    // Abrir una salida estándar
    $output = fopen('php://output', 'w');

    // Escribir los encabezados de las columnas
    fputcsv($output, array('Id_Marca', 'Fecha', 'Hora_Servidor', 'Tipo_Marca', 'Area', 'Descripcion'), ';');

foreach ($todas_marcasById as $fila) {
    fputcsv($output, [
        $fila['Id_Marca'],
        $fila['Fecha'],
        $fila['Hora_Servidor'],
        $fila['Tipo_Marca'],
        $fila['Area'],
        $fila['Descripcion']
    ], ';');
    }

    fclose($output);
    exit; 
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de Marcas</title>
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
    <div class="container mt-4">
        <div class="card mb-4 p-3">
            <form method="get" class="row g-2 mb-3">
                <div class="col-md-3">
                    <label for="Fecha_Inicio" class="form-label">Desde:</label>
                    <input type="date" class="form-control" id="Fecha_Inicio" name="Fecha_Inicio" value="<?= $fecha_inicio ?>">
                </div>
                <div class="col-md-3">
                    <label for="Fecha_Final" class="form-label">Hasta:</label>
                    <input type="date" class="form-control" id="Fecha_Final" name="Fecha_Final" value="<?= $fecha_final ?>">
                </div>
                <div class="col-md-3">
                    <label for="Area" class="small font-weight-bold">Área</label>
                    <select class="form-control" name="Area" id="Area">
                        <option value="">Todas</option>
                        <?php foreach ($area as $listar_area){ ?>
                            <option value="<?= $listar_area['Nombre_Area'] ?>" <?= $areaSeleccionada == $listar_area['Nombre_Area'] ? 'selected' : '' ?>>
                                <?= $listar_area['Nombre_Area'] ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">Filtrar</button>
                </div>
            </form>
            </div>
        </div>

    <div class="card-body">
                <div class="table-responsive">
                    
                        <table id="Marcas-Table" class="table table-bordered table-striped">
                            <thead class="table-dark">
                                <tr>
                                    <th class="text-center">Fecha</th>
                                    <th class="text-center">Hora</th>
                                    <th class="text-center">Tipo Marca</th>
                                    <th class="text-center">Área</th>
                                    <th class="text-center">Detalle</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                if (is_array($marca) && count($marca) > 0 && isset($marca[0]['Fecha'])) {
                                    foreach ($marca as $listar_marca) { ?>
                                        <tr>
                                            <td class="text-center"><?= htmlspecialchars(date('Y-m-d', strtotime($listar_marca['Fecha'] ?? ''))) ?></td>
                                            <td class="text-center"><?= htmlspecialchars($listar_marca['Hora_Servidor'] ?? '') ?></td>
                                            <td class="text-center"><?= htmlspecialchars($listar_marca['Tipo_Marca'] ?? '') ?></td>
                                            <td class="text-center"><?= htmlspecialchars($listar_marca['Area'] ?? '') ?></td>
                                            <td class="text-center"><?= htmlspecialchars($listar_marca['Descripcion'] ?? '') ?></td>
                                        </tr>
                                    <?php 
                                    }
                                } else {
                                    echo "<tr><td colspan='5' class='text-center'>No hay registros disponibles.</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    

                    <?php if($totalMarcas >= 1): ?>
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

            <div class="col-md-1 d-flex align-items-end">
                <form method="post" action="">
                    <button type="submit" name="exportar" value="1" class="btn btn-success btn-block">CSV</button>
                </form>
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
        <!-- Aquí se insertará el mensaje dinámico -->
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
