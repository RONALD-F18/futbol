<?php
define('ACCESS', true);
session_start();

//  IP Check (future)

// Authentication
// if (!isset($_SESSION['user_id'])) {
//     echo "No se ha autenticado usuario...";
//     die();
// }

// Requires
require_once "src/app/conf.php";
require_once "src/app/conexion.php";

// Modules
function importModule($module)
{
    switch ($module) {
        case 'configuracion':
            require_once MOD . "configuracion/configuracionModel.php";
            require_once MOD . "configuracion/configuracionController.php";
            break;

        case 'auth':
            require_once MOD . "autentificacion/authModel.php";
            require_once MOD . "autentificacion/authController.php";
            break;

        case 'listas':
            require_once MOD . "system/listModel.php";
            require_once MOD . "system/listController.php";
            break;

        case 'funcionarios':
            require_once MOD . "funcionarios/funcionariosModel.php";
            require_once MOD . "funcionarios/funcionariosController.php";
            break;

        case 'jugadores':
            require_once MOD . "jugadores/jugadoresModel.php";
            require_once MOD . "jugadores/jugadoresController.php";
            break;

        case 'cobros':
            require_once MOD . 'cobros/cobrosModel.php';
            require_once MOD . 'cobros/cobrosController.php';
            break;

        case 'asistencia':
            require_once MOD . 'asistencia/asistenciaModel.php';
            require_once MOD . 'asistencia/asistenciaController.php';
            break;

        case 'partidos':
            require_once MOD . 'partidos/partidosModel.php';
            require_once MOD . 'partidos/partidosController.php';
            break;

        case 'entrenamientos':
            require_once MOD . 'entrenamientos/entrenamientosModel.php';
            require_once MOD . 'entrenamientos/entrenamientosController.php';
            break;

        case 'evaluaciones';
            require_once MOD . 'evaluaciones/evaluacionesModel.php';
            require_once MOD . 'evaluaciones/evaluacionesController.php';
            break;

        case 'global':
            require_once MOD . "system/globalModel.php";
            break;
        
        case 'egresos';
            require_once MOD . 'egresos/egresosModel.php';
            require_once MOD . 'egresos/egresosController.php';
            break;

        case 'consolidado';
            require_once MOD . 'consolidado/consolidadoModel.php';
            require_once MOD . 'consolidado/consolidadoController.php';
            break;

        default:
            echo "No se encuentra el módulo";
            die();
            break;
    }
}

// Triggers
if (isset($_POST["function"])) {
    switch ($_POST["function"]) {
            # Configuracion 
        case "cargarTablas":
            importModule('configuracion');
            ConfiguracionController::cargarTablas();
            break;

        case "listarRegistros":
            importModule('configuracion');
            ConfiguracionController::listarRegistros();
            break;

        case "guardarRegistros":
            importModule('configuracion');
            ConfiguracionController::guardarRegistros();
            break;

        case "cargarGrupo":
            importModule('configuracion');
            ConfiguracionController::cargarGrupo();
            break;

        case "actualizarRegistro":
            importModule('configuracion');
            ConfiguracionController::actualizarRegistro();
            break;

        case "eliminarRegistro":
            importModule('configuracion');
            ConfiguracionController::eliminarRegistro();
            break;

            # Auth
        case "cargarUsuario":
            importModule('auth');
            AuthController::cargarUsuario();
            break;

        case "actualizarUsuario":
            importModule('auth');
            AuthController::actualizarUsuario();
            break;

            # Listas
        case "cargarLista":
            importModule('listas');
            ListController::cargarLista();
            break;

            # Funcionarios
        case "cargarFuncionarios":
            importModule('funcionarios');
            FuncionariosController::cargarFuncionarios();
            break;

        case "guardarFuncionario":
            importModule('funcionarios');
            FuncionariosController::guardarFuncionario();
            break;

        case "cargarCargos":
            importModule('funcionarios');
            FuncionariosController::cargarCargos();
            break;

        case "buscarFuncionario":
            importModule('funcionarios');
            FuncionariosController::buscarFuncionario();
            break;

        case "actualizarFuncionario":
            importModule('funcionarios');
            FuncionariosController::actualizarFuncionario();
            break;

        case "eliminarFuncionario":
            importModule('funcionarios');
            FuncionariosController::eliminarFuncionario();
            break;

            # Jugadores
        case "cargarJugadores":
            importModule('jugadores');
            JugadoresController::cargarJugadores();
            break;

        case "cargarListaEntrenadores":
            importModule('jugadores');
            JugadoresController::cargarListaEntrenadores();
            break;

        case "buscarJugador":
            importModule('jugadores');
            JugadoresController::buscarJugador();
            break;

        case 'guardarJugador':
            importModule('jugadores');
            JugadoresController::guardarJugador();
            break;

        case 'actualizarJugador':
            importModule('jugadores');
            JugadoresController::actualizarJugador();
            break;

        case 'eliminarJugador':
            importModule('jugadores');
            JugadoresController::eliminarJugador();
            break;

        case 'cargarCategorias':
            importModule('jugadores');
            JugadoresController::cargarCategorias();
            break;

        case "guardarEPS":
            importModule('jugadores');
            JugadoresController::guardarEPS();
            break;

            # Cobros
        case 'cargarCobros':
            importModule('cobros');
            CobrosController::cargarCobros();
            break;

        case 'cargarResumen':
            importModule('cobros');
            CobrosController::cargarResumen();
            break;

        case 'cargarAñosCobros':
            importModule('cobros');
            CobrosController::cargarAñosCobros();
            break;

        case 'cargarFactura':
            importModule('cobros');
            CobrosController::cargarFactura();
            break;

        case 'guardarFactura':
            importModule('cobros');
            CobrosController::guardarFactura();
            break;

        case 'eliminarDetalle':
            importModule('cobros');
            CobrosController::eliminarDetalle();
            break;

        case 'eliminarDetalles':
            importModule('cobros');
            CobrosController::eliminarDetalles();
            break;

        case 'cargarInformeCobros':
            importModule('cobros');
            CobrosController::cargarInforme();
            break;

            # Asistencia
        case "cargarJugadoresAsistencia":
            importModule('asistencia');
            AsistenciaController::CargarJugadores();
            break;

        case "guardarAsistencia":
            importModule('asistencia');
            AsistenciaController::guardarAsistencia();
            break;

        case "cargarAsistencia":
            importModule('asistencia');
            AsistenciaController::cargarAsistencia();
            break;

        case "cargarAsistencias":
            importModule('asistencia');
            AsistenciaController::cargarAsistencias();
            break;

            # Partidos
        case 'cargarPartidos':
            importModule('partidos');
            PartidosController::cargarPartidos();
            break;

        case 'guardarPartido':
            importModule('partidos');
            PartidosController::guardarPartido();
            break;

        case 'buscarPartido':
            importModule('partidos');
            PartidosController::buscarPartido();
            break;

        case 'actualizarPartido':
            importModule('partidos');
            PartidosController::actualizarPartido();
            break;

        case 'eliminarPartido':
            importModule('partidos');
            PartidosController::eliminarPartido();
            break;

        case 'eliminarJugadorPartido':
            importModule('partidos');
            PartidosController::eliminarJugadorPartido();
            break;

            # Entrenamientos
        case 'cargarInformesEntrenamientos':
            importModule('entrenamientos');
            EntrenamientosController::cargarInformesEntrenamientos();
            break;

        case 'guardarInforme':
            importModule('entrenamientos');
            EntrenamientosController::guardarInforme();
            break;

        case 'cargarInforme':
            importModule('entrenamientos');
            EntrenamientosController::cargarInforme();
            break;

        case 'cargarComponentesInforme':
            importModule('entrenamientos');
            EntrenamientosController::cargarComponentesInforme();
            break;

        case 'actualizarInforme':
            importModule('entrenamientos');
            EntrenamientosController::actualizarInforme();
            break;

        case 'eliminarInforme':
            importModule('entrenamientos');
            EntrenamientosController::eliminarInforme();
            break;

        case 'cargarListaCompletaEntrenadores':
            importModule('jugadores');
            JugadoresController::cargarListaCompletaEntrenadores();
            break;

        case 'cambiarEstadoInforme':
            importModule('entrenamientos');
            EntrenamientosController::cambiarEstadoInforme();
            break;

            # Evaluaciones
        case 'cargarEvaluaciones':
            importModule('evaluaciones');
            EvaluacionesController::cargarEvaluaciones();
            break;

        case 'cargarJugadoresEvaluaciones':
            importModule('evaluaciones');
            EvaluacionesController::cargarJugadoresEvaluaciones();
            break;

        case 'guardarEvaluacion':
            importModule('evaluaciones');
            EvaluacionesController::guardarEvaluacion();
            break;

        case 'buscarEvaluacion':
            importModule('evaluaciones');
            EvaluacionesController::buscarEvaluacion();
            break;

        case 'actualizarEvaluacion':
            importModule('evaluaciones');
            EvaluacionesController::actaulizarEvaluacion();
            break;

        case 'eliminarEvaluacion':
            importModule('evaluaciones');
            EvaluacionesController::eliminarEvalucion();
            break;

        case 'eliminarArchivoEvaluacion':
            importModule('evaluaciones');
            EvaluacionesController::eliminarArchivo();
            break;

        case 'guardarTest':
            importModule('evaluaciones');
            EvaluacionesController::guardarTest();
            break;

        case 'cargarTest':
            importModule('evaluaciones');
            EvaluacionesController::cargarTest();
            break;

        case 'buscarTest':
            importModule('evaluaciones');
            EvaluacionesController::buscarTest();
            break;

        case 'actualizarTest':
            importModule('evaluaciones');
            EvaluacionesController::actualizarTest();
            break;

        case 'eliminarTest':
            importModule('evaluaciones');
            EvaluacionesController::eliminarTest();
            break;
            
               # Egresos
        case 'cargarEgresos':
            importModule('egresos');
            EgresosController::cargarEgresos();
            break;

        case 'guardarEgreso':
            importModule('egresos');
            EgresosController::guardarEgreso();
            break;

        case 'buscarEgreso':
            importModule('egresos');
            EgresosController::buscarEgreso();
            break;

        case 'actualizarEgreso':
            importModule('egresos');
            EgresosController::actualizarEgreso();
            break;

        case 'eliminarEgreso':
            importModule('egresos');
            EgresosController::eliminarEgreso();
            break;

        case 'cargarInformeEgresos':
            importModule('egresos');
            EgresosController::cargarInforme();
            break;

        case 'cargarInformeConsolidado':
            importModule('consolidado');
            ConsolidadoController::cargarInforme();
            break;

        default:
            echo 'No se encuentra la función... "' . $_POST['function'] . '"';
            break;
    }
} else {
    header("location: ./");
}
