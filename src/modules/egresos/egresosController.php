<?php
class EgresosController
{
    public static function cargarEgresos()
    {
        $anio = $_POST['anio'];
        $mes = $_POST['mes'];
        $sed = $_POST['sed'];
        $egresos = EgresosModel::cargarEgresos($anio,$mes,$sed);
        echo json_encode($egresos);
    }

    public static function buscarEgreso()
    {
        $id = $_POST['id'];
        $egreso = EgresosModel::buscarEgreso($id);
        echo json_encode($egreso);
    }


    public static function guardarEgreso()
    {
        // POST
        $fec = $_POST['fec'];
        $tip = $_POST['tip'];
        $rec = $_POST['rec'];
        $des = $_POST['des'];
        $gas = $_POST['gas'];
        $sed = $_POST['sed'];
        $cue = $_POST['cue'];
        // Guardar egreso
        $save = EgresosModel::guardarEgreso($fec, $tip, $rec, $des, $gas, $sed, $cue);
        if ($save > 0) {
            echo "ok";
        } else {
            echo "error";
        }
    }
    
    public static function actualizarEgreso()
    {
        // POST
        $fec = $_POST['fec'];
        $tip = $_POST['tip'];
        $rec = $_POST['rec'];
        $des = $_POST['des'];
        $gas = $_POST['gas'];
        $sed = $_POST['sed'];
        $cue = $_POST['cue'];
        $id = $_POST['id'];

        // Actualizar egreso
        $save = EgresosModel::actualizarEgreso($fec, $tip, $rec, $des, $gas, $sed, $cue, $id);
        if ($save > 0) {
            echo "ok";
        } else {
            echo "error";
        }
    }

    public static function eliminarEgreso()
    {
        $id = $_POST['id'];
        EgresosModel::eliminarEgreso($id);
        echo "ok";
    }

    public static function cargarInforme(){
        $anio = $_POST['anio'];
        $mes = $_POST['mes'];
        $sed = $_POST['sed'];
        $info = EgresosModel::cargarInforme($anio,$mes,$sed);
        echo json_encode($info);
    }
}
