<?php
class AsistenciaController
{
    public static function cargarJugadores()
    {
        $cat = $_POST['cat'];
        $sed = $_POST['sed'];
        $jugadores = AsistenciaModel::cargarJugadores($cat, $sed);
        echo json_encode($jugadores);
    }

    public static function guardarAsistencia()
    {
        // Post
        $cat = $_POST['cat'];
        $dia = $_POST['dia'];
        $mes = $_POST['mes'];
        $anio = $_POST['anio'];
        $asi = $_POST['asi'];
        $sed = $_POST['sed'];
        // Tmp
        $id = null;

        $check = AsistenciaModel::verificarAsistencia($cat, $dia, $mes, $anio);

        if (count($check) > 0) {
            $id = $check[0][0];
            // update asistnecia
            AsistenciaModel::actualizarAsistencia($id, $sed);
            foreach ($asi as $val) {
                $check2 = AsistenciaModel::verificarAsistencias($id, $val[0]);
                if (count($check2) > 0) {
                    //update
                    $ids = $check2[0][0];
                    AsistenciaModel::actualizarAsistencias($ids, $val[1]);
                } else {
                    AsistenciaModel::guardarAsistencias($id, $val[0], $val[1]);
                }
            }
            echo "ok";
        } else {
            $id = AsistenciaModel::guardarAsistencia($cat, $dia, $mes, $anio, $sed);
            foreach ($asi as $val) {
                AsistenciaModel::guardarAsistencias($id, $val[0], $val[1]);
            }
            echo "ok";
        }
    }

    public static function cargarAsistencia()
    {
        $cat = $_POST['cat'];
        $dia = $_POST['dia'];
        $mes = $_POST['mes'];
        $anio = $_POST['anio'];

        $id = null;

        $check = AsistenciaModel::verificarAsistencia($cat, $dia, $mes, $anio);
        if (count($check) > 0) {
            $id = $check[0][0];
            $asistencia = AsistenciaModel::cargarAsistencia($id);
            echo json_encode($asistencia);
        } else {
            echo json_encode(array());
        }
    }

    public static function cargarAsistencias(){
        $cat = $_POST['cat'];
        $dia = $_POST['dia'];
        $mes = $_POST['mes'];
        $anio = $_POST['anio'];

        $id = null;

        $check = AsistenciaModel::verificarAsistencia($cat, $dia, $mes, $anio);
        if (count($check) > 0) {
            $id = $check[0][0];
            $asistencias = AsistenciaModel::cargarAsistencias($id);
            echo json_encode($asistencias);
        } else {
            echo json_encode(array());
        } 
    }
}
