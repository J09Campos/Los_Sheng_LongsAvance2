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
require_once __DIR__ . '/../Repository/Justificar_InconsistenciaRepository.php';
require_once __DIR__. '/../Services/Justificar_InconsistenciaService.php';
require_once __DIR__ . '/../Entities/Justificar_Inconsistencia.php';
// Inicializar primero la conexion
$DBConecction = (new DBConnectionFactory())->createConnection();
// require Bitacora
require_once __DIR__ . '/../Repository/BitacoraRepository.php';
require_once __DIR__. '/../Services/BitacoraService.php';
$BitacoraRepository = new BitacoraRepository($DBConecction);
$BitacoraService = new BitacoraService($BitacoraRepository,);
// 
$Justificacion_Repository = new Justificar_InconsistenciaRepository($DBConecction);
$Justificacion_Service = new Justificar_InconsistenciaService($Justificacion_Repository,$BitacoraService);

// Crear objetos de las clases
// Listar y cargar select con los motivos
$motivo = $Justificacion_Service->Cargar_Motivos();
// Asignar la identificacion
$identificacion = $_SESSION['Usuario'];
// Listar Inconsistencias
// Paginación
    $pagina = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
    $regpagina = 10;
    $inicio = ($pagina > 1) ? (($pagina * $regpagina)-$regpagina) : 0;

// Traer todas las inconsistencias sin paginación para calcular total
$todas_inconsistenciasById = $Justificacion_Service->Listar_Inconsistencia($identificacion, null, null);

// Contar registros válidos
$totalInconsistencias = is_array($todas_inconsistenciasById) ? count($todas_inconsistenciasById) : 0;

// Calcular número de páginas
$numeroPaginas = ($totalInconsistencias > 0) ? ceil($totalInconsistencias / $regpagina) : 1;

// Llamar al service con paginación
$inconsistencias = $Justificacion_Service->Listar_Inconsistencia($identificacion, $inicio, $regpagina);

//Cargar Id inconsistencia
$Id_Inconsistencia_Seleccionado = isset($_GET['Id_Inconsistencia']);
// Insertar La justificacion para ser validada
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['Id_Inconsistencia'])) {
    // Obtener datos del formulario
    $idInconsistencia = $_POST['Id_Inconsistencia'] ?? null;
    $motivo = $_POST['motivo'] ?? null;
    $descripcion = $_POST['descripcion'] ?? null;

    // Manejo del archivo adjunto
    $archivoRuta = null;
    if (isset($_FILES['adjunto']) && $_FILES['adjunto']['error'] === UPLOAD_ERR_OK) {
        $nombreArchivo = basename($_FILES['adjunto']['name']);
        $directorio = __DIR__ . '/../uploads/';

        // Crear carpeta si no existe
        if (!file_exists($directorio)) {
            mkdir($directorio, 0777, true);
        }

        $rutaDestino = $directorio . $nombreArchivo;

        if (move_uploaded_file($_FILES['adjunto']['tmp_name'], $rutaDestino)) {
            $archivoRuta = $nombreArchivo;
        }
    }

    // Crear el objeto de entidad
    $justificar = new Justificar_Inconsistencia();
    $justificar->setId_Inconsistencia($idInconsistencia);
    $justificar->setMotivo($motivo);
    $justificar->setDescripcion($descripcion);
    $justificar->setAdjunto($archivoRuta);

    // Guardar justificación a través del servicio
    $resultado = $Justificacion_Service->Generar_Inconsistencia($justificar);

    // Mensajes al usuario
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

                <!-- Main Content -->
                <div class="container-fluid">
                    <h1 class="h3 mb-4 text-gray-800">Justificar Inconsistencia</h1>

                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Seleccione la inconsistencia</h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped">
                                    <thead class="thead-dark">
                                        <tr>
                                            <th class="text-center">Fecha</th>
                                            <th class="text-center">Tipo</th>
                                            <th class="text-center">Horario</th>
                                            <th class="text-center">Detalle</th>
                                            <th class="text-center">Marca</th>
                                            <th class="text-center">Estado</th>
                                            <th class="text-center">Accion</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (is_array($inconsistencias) && count($inconsistencias) > 0): 
                                            foreach ($inconsistencias as $inc): ?>
                                                <tr>
                                                    <td class="text-center"><?= $inc['Fecha'] ?></td>
                                                    <td class="text-center"><?= $inc['Tipo'] ?></td>
                                                    <td class="text-center"><?= $inc['Horario'] ?></td>
                                                    <td class="text-center"><?= $inc['Detalle'] ?></td>
                                                    <td class="text-center"><?= $inc['Marca'] ?></td>
                                                    <td class="text-center"><?= $inc['Estado'] ?></td>
                                                    <td class="text-center">
                                                        <a class="btn btn-sm btn-success" href="Justificar_Inconsistencia_Interface.php?Id_Inconsistencia=<?= $inc['Id_Inconsistencia'] ?>"><i class="fas fa-check"></i></a>
                                                    </td>
                                                </tr>
                                        <?php 
                                            endforeach;
                                        else: ?>
                                            <tr>
                                                <td colspan="7" class="text-center">No hay inconsistencias registradas.</td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>

                            <?php if ($totalInconsistencias >= 1): ?>
                                <nav>
                                    <ul class="pagination justify-content-center mt-3">
                                        <?php if ($pagina == 1): ?>
                                            <li class="page-item disabled">
                                                <a class="page-link" href="#" aria-label="Previous">Anterior</a>
                                            </li>
                                        <?php else: ?>
                                            <li class="page-item">
                                                <a class="page-link" href="?pagina=<?= $pagina-1 ?>" aria-label="Previous">Anterior</a>
                                            </li>
                                        <?php endif; ?>

                                        <?php for ($i = 1; $i <= $numeroPaginas; $i++): ?>
                                            <li class="page-item <?= $pagina == $i ? 'active' : '' ?>">
                                                <a class="page-link" href="?pagina=<?= $i ?>"><?= $i ?></a>
                                            </li>
                                        <?php endfor; ?>

                                        <?php if ($pagina == $numeroPaginas): ?>
                                            <li class="page-item disabled">
                                                <a class="page-link" href="#" aria-label="Next">Siguiente</a>
                                            </li>
                                        <?php else: ?>
                                            <li class="page-item">
                                                <a class="page-link" href="?pagina=<?= $pagina+1 ?>" aria-label="Next">Siguiente</a>
                                            </li>
                                        <?php endif; ?>
                                    </ul>
                                </nav>
                            <?php endif; ?>
                        </div>

                    </div>

                    <!-- Formulario de justificación -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Formulario de Justificación</h6>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="#" enctype="multipart/form-data">
                                <div class="form-group">
                                    <label for="descripcion">Id_Inconsistencia</label>
                                        <input class="form-control" name="Id_Inconsistencia" id="descripcion" readonly value="<?= isset($_GET['Id_Inconsistencia']) ? $_GET['Id_Inconsistencia'] : '' ?>"
                                        >                                </div>
                                <div class="form-group">
                                    <label for="motivo">Motivo</label>
                                    <select class="form-control" name="motivo" id="motivo">
                                        <?php foreach ($motivo as $Listar_motivos){ ?>
                                            <option value="<?= $Listar_motivos['Nombre_Motivo'] ?>">
                                                <?= $Listar_motivos['Nombre_Motivo'] ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                </div>


                                <div class="form-group">
                                    <label for="descripcion">Descripción (máx. 300 caracteres)</label>
                                    <textarea class="form-control" name="descripcion" id="descripcion" maxlength="300" placeholder="Explique el motivo de la justificación..."></textarea>
                                </div>

                                <div class="form-group">
                                    <label for="adjunto">Adjuntar archivo (PDF/JPG/PNG ≤ 5 MB)</label>
                                    <input type="file" class="form-control-file" name="adjunto" id="adjunto" accept=".pdf,.jpg,.jpeg,.png">
                                </div>

                                <button type="submit" class="btn btn-primary btn-user btn-block">Enviar</button>
                            </form>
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