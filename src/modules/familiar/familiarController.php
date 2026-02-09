<?php
class FamiliarController
{
    public static function cargarDatos()
    {
        $id = $_SESSION['user_id'];
        $datos = FamiliarModel::cargarDatos($id);
        return $datos;
    }

    public static function cargarPagos()
    {
        $id = $_SESSION['user_id'];
        $datos = FamiliarModel::cargarPagos($id);
        return $datos;
    }

    public static function cargarDetalles($id)
    {
        $datos = FamiliarModel::cargarDetalles($id);
        return $datos;
    }

    public static function cargarEstadisticas()
    {
        $id = $_SESSION['user_id'];
        $datos = FamiliarModel::cargarEstadisticas($id);
        return $datos;
    }

    public static function cargarEvaluaciones()
    {
        $id = $_SESSION['user_id'];
        $evaluaciones = FamiliarModel::cargarEvaluaciones($id);
        return $evaluaciones;
    }

    public static function cargarEvaluacion($id)
    {
        $evaluacion = FamiliarModel::cargarEvaluacion($id);
        return $evaluacion;
    }

    public static function convertirIndicador($id)
    {
        $indicador = FamiliarModel::convertirIndicador($id)[0][0];
        return $indicador;
    }

    public static function convertirDesempenio($id)
    {
        switch ($id) {
            case '1':
                return 'Bajo';
                break;
            case '2':
                return 'Basico';
                break;
            case '3':
                return 'Alto';
                break;
            case '4':
                return 'Superior';
                break;
        }
    }

    public static function obtenerAnios()
    {
        $id = $_SESSION['user_id'];
        $anios = FamiliarModel::obtenerAnios($id);
        return $anios;
    }

    public static function obtenerAsuntos()
    {
        $asuntos = FamiliarModel::obtenerAsuntos();
        return $asuntos;
    }

    public static function obtenerPago($asu, $mes, $anio)
    {
        $id = $_SESSION['user_id'];
        $pago = FamiliarModel::obtenerPago($id, $asu, $mes, $anio);
        return $pago;
    }

    public static function obtenerAsistencia($tip, $mes, $anio)
    {
        $id = $_SESSION['user_id'];
        $asistencia = FamiliarModel::obtenerAsistencia($id, $tip, $mes, $anio);
        return $asistencia;
    }

    public static function obtenerTipos()
    {
        $tipos = FamiliarModel::obtenerTipos();
        return $tipos;
    }

    public static function obtenerPartidos()
    {
        $id = $_SESSION['user_id'];
        $partidos = FamiliarModel::obtenerPartidos($id);
        return $partidos;
    }

    public static function cargarTestByEvaluacion($id)
    {
        $test = FamiliarModel::cargarTestByEvaluacion($id);
        return $test;
    }

    public static function cargarTest($id){
        $test = FamiliarModel::cargarTest($id);
        return $test;
    }
}
