<?php
class Modules
{
    // Global vars
    public $routes = array();
    
    function __construct()
    {
        # Modules
        require_once MOD . "autentificacion/autentificacionModule.php";
        require_once MOD . "inicio/inicioModule.php";
        require_once MOD . "funcionarios/funcionariosModule.php";
        require_once MOD . "familiar/familiarModule.php";
        require_once MOD . "configuracion/configuracionModule.php";
        require_once MOD . "perfil/perfilModule.php";
        require_once MOD . "jugadores/jugadoresModule.php";
        require_once MOD . "cobros/cobrosModule.php";
        require_once MOD . "inf-cobros/inf-cobrosModule.php";
        require_once MOD . "asistencia/asistenciaModule.php";
        require_once MOD . "partidos/partidosModule.php";
        require_once MOD . "evaluaciones/evaluacionesModule.php";
        require_once MOD . "entrenamientos/entrenamientosModude.php";
        require_once MOD . "registro/registroModule.php";
        require_once MOD . "egresos/egresosModule.php";
        require_once MOD . "consolidado/consolidadoModule.php";
    }
}
