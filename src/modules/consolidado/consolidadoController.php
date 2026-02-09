<?php
class ConsolidadoController
{
    public static function cargarInforme()
    {
        $anio = $_POST['anio'];
        $mes = $_POST['mes'];
        $sed = $_POST['sed'];
        $info = ConsolidadoModel::cargarInforme($anio, $mes, $sed);
        echo json_encode($info);
    }
}
