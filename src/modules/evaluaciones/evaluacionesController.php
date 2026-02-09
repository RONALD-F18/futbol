<?php
class EvaluacionesController
{
    public static function cargarEvaluaciones()
    {
        $sed = $_POST['sed'];
        $evaluaciones = EvaluacionesModel::cargarEvaluaciones($sed);
        echo json_encode($evaluaciones);
    }

    public static function cargarJugadoresEvaluaciones()
    {
        $jugadores = EvaluacionesModel::cargarJugadores();
        echo json_encode($jugadores);
    }

    public static function buscarEvaluacion()
    {
        $id = $_POST['id'];
        $evaluacion = EvaluacionesModel::buscarEvaluacion($id);
        echo json_encode($evaluacion);
    }

    public static function guardarEvaluacion()
    {
        // File
        include PLU . "filer.php";
        $filer = new Filer();
        $destino = "www/storage/evaluaciones/";
        $jug = $_POST['jug'];
        $ent = $_POST['ent'];
        $per = $_POST['per'];
        $fec = $_POST['fec'];
        $mod = $_POST['mod'];
        $sed = $_POST['sed'];
        $obj = $_POST['obj'];
        $e11 = ($_POST['e11'] != '') ? $_POST['e11'] : 0;
        $e12 = $_POST['e12'];
        $e13 = $_POST['e13'];
        $e21 = ($_POST['e21'] != '') ? $_POST['e21'] : 0;
        $e22 = $_POST['e22'];
        $e23 = $_POST['e23'];
        $e31 = ($_POST['e31'] != '') ? $_POST['e31'] : 0;
        $e32 = $_POST['e32'];
        $e33 = $_POST['e33'];
        $e41 = ($_POST['e41'] != '') ? $_POST['e41'] : 0;
        $e42 = $_POST['e42'];
        $e43 = $_POST['e43'];
        $e51 = ($_POST['e51'] != '') ? $_POST['e51'] : 0;
        $e52 = $_POST['e52'];
        $e53 = $_POST['e53'];
        $e61 = ($_POST['e61'] != '') ? $_POST['e61'] : 0;
        $e62 = $_POST['e62'];
        $e63 = $_POST['e63'];
        $tal1 = $_POST['tal1'];
        $tal2 = $_POST['tal2'];
        $pes1 = $_POST['pes1'];
        $pes2 = $_POST['pes2'];
        $imc1 = $_POST['imc1'];
        $imc2 = $_POST['imc2'];
        $tes1 = $_POST['tes1'];
        $tes2 = $_POST['tes2'];
        $rec = $_POST['rec'];
        $obs = $_POST['obs'];
        $pue = $_POST['pue'];
        $url = '';
        $url2 = '';
        $fil = isset($_FILES['fil']) ? $_FILES['fil'] : null;
        $fil2 = isset($_FILES['fil2']) ? $_FILES['fil2'] : null;
        $sedGlo = $_POST['sed_glo'];

        // Sube foto
        /*f ($fil != null) {
            $upload = $filer->subirArchivo($fil, $destino);
            if ($upload != false) {
                $url = $upload;
            }
        }
        sleep(5);
        // Sube foto
        if ($fil2 != null) {
            $upload = $filer->subirArchivo($fil2, $destino);
            if ($upload != false) {
                $url2 = $upload;
            }
        }*/

        $sv = EvaluacionesModel::guardarEvaluacion($jug, $ent, $per, $fec, $mod, $sed, $obj, $e11, $e12, $e13, $e21, $e22, $e23, $e31, $e32, $e33, $e41, $e42, $e43, $e51, $e52, $e53, $e61, $e62, $e63, $tal1, $tal2, $pes1, $pes2, $imc1, $imc2, $tes1, $tes2, $rec, $obs, $pue, $url, $url2, $sedGlo);
        echo "ok";
    }

    public static function actaulizarEvaluacion()
    {
        // File
        include PLU . "filer.php";
        $filer = new Filer();
        $filer2 = new Filer();
        $destino = "www/storage/evaluaciones/";
        $id = $_POST['id'];
        $jug = $_POST['jug'];
        $ent = $_POST['ent'];
        $per = $_POST['per'];
        $fec = $_POST['fec'];
        $mod = $_POST['mod'];
        $sed = $_POST['sed'];
        $obj = $_POST['obj'];
        $e11 = ($_POST['e11'] != '') ? $_POST['e11'] : 0;
        $e12 = $_POST['e12'];
        $e13 = $_POST['e13'];
        $e21 = ($_POST['e21'] != '') ? $_POST['e21'] : 0;
        $e22 = $_POST['e22'];
        $e23 = $_POST['e23'];
        $e31 = ($_POST['e31'] != '') ? $_POST['e31'] : 0;
        $e32 = $_POST['e32'];
        $e33 = $_POST['e33'];
        $e41 = ($_POST['e41'] != '') ? $_POST['e41'] : 0;
        $e42 = $_POST['e42'];
        $e43 = $_POST['e43'];
        $e51 = ($_POST['e51'] != '') ? $_POST['e51'] : 0;
        $e52 = $_POST['e52'];
        $e53 = $_POST['e53'];
        $e61 = ($_POST['e61'] != '') ? $_POST['e61'] : 0;
        $e62 = $_POST['e62'];
        $e63 = $_POST['e63'];
        $tal1 = $_POST['tal1'];
        $tal2 = $_POST['tal2'];
        $pes1 = $_POST['pes1'];
        $pes2 = $_POST['pes2'];
        $imc1 = $_POST['imc1'];
        $imc2 = $_POST['imc2'];
        $tes1 = $_POST['tes1'];
        $tes2 = $_POST['tes2'];
        $rec = $_POST['rec'];
        $obs = $_POST['obs'];
        $pue = $_POST['pue'];
        $url = '';
        $url2 = '';
        $fil = isset($_FILES['fil']) ? $_FILES['fil'] : null;
        $fil2 = isset($_FILES['fil2']) ? $_FILES['fil2'] : null;
        $sedGlo = $_POST['sed_glo'];

        // Sube foto
        /*if ($fil != null) {
            $upload = $filer->subirArchivo($fil, $destino);
            if ($upload != false) {
                $url = $upload;
            }
        }
        sleep(5);
        // Sube foto
        if ($fil2 != null) {
            $upload2 = $filer2->subirArchivo($fil2, $destino);
            if ($upload2 != false) {
                $url2 = $upload2;
            }
        }*/

        $up = EvaluacionesModel::actualizarEvaluacion($id, $jug, $ent, $per, $fec, $mod, $sed, $obj, $e11, $e12, $e13, $e21, $e22, $e23, $e31, $e32, $e33, $e41, $e42, $e43, $e51, $e52, $e53, $e61, $e62, $e63, $tal1, $tal2, $pes1, $pes2, $imc1, $imc2, $tes1, $tes2, $rec, $obs, $pue, $url, $url2, $sedGlo);
        echo "ok";
    }

    public static function eliminarEvalucion()
    {
        $id = $_POST['id'];
        EvaluacionesModel::eliminarEvaluacion($id);
        echo "ok";
    }

    public static function eliminarArchivo()
    {
        // File
        include PLU . "filer.php";
        $filer = new Filer();
        $id = $_POST['id'];
        $rut = $_POST['rut'];
        $urlType = $_POST['url'];
        if ($urlType == 1) {
            EvaluacionesModel::eliminarArchivo1($id);
            $filer->eliminarArchivo($rut);
        } else if ($urlType == 2) {
            EvaluacionesModel::eliminarArchivo2($id);
            $filer->eliminarArchivo($rut);
        }
        echo "ok";
    }

    public static function guardarTest()
    {
        $eva =  $_POST['eva'];
        $jug = $_POST['jug'];
        $cat = $_POST['cat'];
        $for = $_POST['for'];
        $fec = $_POST['fec'];
        $parq = $_POST['parq'];
        $pes = $_POST['pes'];
        $eda = $_POST['eda'];
        $tal = $_POST['tal'];
        $imc = $_POST['imc'];
        $pesi = $_POST['pesi'];
        $cla = $_POST['cla'];
        $tom1 = $_POST['tom1'];
        $tom2 = $_POST['tom2'];
        $med = $_POST['med'];
        $fcr = $_POST['fcr'];
        $fcm = $_POST['fcm'];
        $equ_t1 = $_POST['equ_t1'];
        $equ_t2 = $_POST['equ_t2'];
        $vel1_t1 = $_POST['vel1_t1'];
        $vel1_t2 = $_POST['vel1_t2'];
        $vel2_t1 = $_POST['vel2_t1'];
        $vel2_t2 = $_POST['vel2_t2'];
        $agi_t1 = $_POST['agi_t1'];
        $agi_t2 = $_POST['agi_t2'];
        $fue_t1 = $_POST['fue_t1'];
        $res1_t1 = $_POST['res1_t1'];
        $res1_t2 = $_POST['res1_t2'];
        $res2_t1 = $_POST['res2_t1'];
        $res2_t2 = $_POST['res2_t2'];
        $res2_cal = $_POST['res2_cal'];
        $d2_equ = $_POST['d2_equ'];
        $d2_vel_t1 = $_POST['d2_vel_t1'];
        $d2_vel_t2 = $_POST['d2_vel_t2'];
        $d2_fle_t1 = $_POST['d2_fle_t1'];
        $d2_fle_t2 = $_POST['d2_fle_t2'];
        $d2_fue1_t1 = $_POST['d2_fue1_t1'];
        $d2_fue1_t2 = $_POST['d2_fue1_t2'];
        $d2_fue2_t1 = $_POST['d2_fue2_t1'];
        $d2_fue2_t2 = $_POST['d2_fue2_t2'];
        $d2_res1_t1 = $_POST['d2_res1_t1'];
        $d2_res1_t2 = $_POST['d2_res1_t2'];
        $d2_res2_t1 = $_POST['d2_res2_t1'];
        $d2_res2_t2 = $_POST['d2_res2_t2'];
        $d2_res3_t1 = $_POST['d2_res3_t1'];
        $d2_res3_t2 = $_POST['d2_res3_t2'];
        $d2_res4_t1 = $_POST['d2_res4_t1'];
        $d2_res4_t2 = $_POST['d2_res4_t2'];
        $d2_ana_t1 = $_POST['d2_ana_t1'];
        $d2_ana_t2 = $_POST['d2_ana_t2'];
        $d2_aer = $_POST['d2_aer'];
        EvaluacionesModel::guardarTest($eva, $for, $jug, $cat, $fec, $parq, $pes, $eda, $tal, $imc, $pesi, $cla, $tom1, $tom2, $med, $fcr, $fcm, $equ_t1, $equ_t2, $vel1_t1, $vel1_t2, $vel2_t1, $vel2_t2,  $agi_t1, $agi_t2, $fue_t1, $res1_t1, $res1_t2, $res2_t1, $res2_t2,  $res2_cal, $d2_equ, $d2_vel_t1, $d2_vel_t2, $d2_fle_t1,  $d2_fle_t2,  $d2_fue1_t1, $d2_fue1_t2, $d2_fue2_t1, $d2_fue2_t2, $d2_res1_t1, $d2_res1_t2, $d2_res2_t1, $d2_res2_t2, $d2_res3_t1, $d2_res3_t2,  $d2_res4_t1, $d2_res4_t2, $d2_ana_t1, $d2_ana_t2, $d2_aer);
        echo "ok";
    }

    public static function cargarTest()
    {
        $id = $_POST['id'];
        $test = EvaluacionesModel::cargarTest($id);
        echo json_encode($test);
    }

    public static function buscarTest()
    {
        $id = $_POST['id'];
        $test = EvaluacionesModel::buscarTest($id);
        echo json_encode($test);
    }

    public static function actualizarTest()
    {
        $id =  $_POST['id'];
        $eva =  $_POST['eva'];
        $jug = $_POST['jug'];
        $cat = $_POST['cat'];
        $for = $_POST['for'];
        $fec = $_POST['fec'];
        $parq = $_POST['parq'];
        $pes = $_POST['pes'];
        $eda = $_POST['eda'];
        $tal = $_POST['tal'];
        $imc = $_POST['imc'];
        $pesi = $_POST['pesi'];
        $cla = $_POST['cla'];
        $tom1 = $_POST['tom1'];
        $tom2 = $_POST['tom2'];
        $med = $_POST['med'];
        $fcr = $_POST['fcr'];
        $fcm = $_POST['fcm'];
        $equ_t1 = $_POST['equ_t1'];
        $equ_t2 = $_POST['equ_t2'];
        $vel1_t1 = $_POST['vel1_t1'];
        $vel1_t2 = $_POST['vel1_t2'];
        $vel2_t1 = $_POST['vel2_t1'];
        $vel2_t2 = $_POST['vel2_t2'];
        $agi_t1 = $_POST['agi_t1'];
        $agi_t2 = $_POST['agi_t2'];
        $fue_t1 = $_POST['fue_t1'];
        $res1_t1 = $_POST['res1_t1'];
        $res1_t2 = $_POST['res1_t2'];
        $res2_t1 = $_POST['res2_t1'];
        $res2_t2 = $_POST['res2_t2'];
        $res2_cal = $_POST['res2_cal'];
        $d2_equ = $_POST['d2_equ'];
        $d2_vel_t1 = $_POST['d2_vel_t1'];
        $d2_vel_t2 = $_POST['d2_vel_t2'];
        $d2_fle_t1 = $_POST['d2_fle_t1'];
        $d2_fle_t2 = $_POST['d2_fle_t2'];
        $d2_fue1_t1 = $_POST['d2_fue1_t1'];
        $d2_fue1_t2 = $_POST['d2_fue1_t2'];
        $d2_fue2_t1 = $_POST['d2_fue2_t1'];
        $d2_fue2_t2 = $_POST['d2_fue2_t2'];
        $d2_res1_t1 = $_POST['d2_res1_t1'];
        $d2_res1_t2 = $_POST['d2_res1_t2'];
        $d2_res2_t1 = $_POST['d2_res2_t1'];
        $d2_res2_t2 = $_POST['d2_res2_t2'];
        $d2_res3_t1 = $_POST['d2_res3_t1'];
        $d2_res3_t2 = $_POST['d2_res3_t2'];
        $d2_res4_t1 = $_POST['d2_res4_t1'];
        $d2_res4_t2 = $_POST['d2_res4_t2'];
        $d2_ana_t1 = $_POST['d2_ana_t1'];
        $d2_ana_t2 = $_POST['d2_ana_t2'];
        $d2_aer = $_POST['d2_aer'];
        EvaluacionesModel::actualizarTest($id, $eva, $for, $jug, $cat, $fec, $parq, $pes, $eda, $tal, $imc, $pesi, $cla, $tom1, $tom2, $med, $fcr, $fcm, $equ_t1, $equ_t2, $vel1_t1, $vel1_t2, $vel2_t1, $vel2_t2,  $agi_t1, $agi_t2, $fue_t1, $res1_t1, $res1_t2, $res2_t1, $res2_t2, $res2_cal, $d2_equ, $d2_vel_t1, $d2_vel_t2, $d2_fle_t1,  $d2_fle_t2,  $d2_fue1_t1, $d2_fue1_t2, $d2_fue2_t1, $d2_fue2_t2, $d2_res1_t1, $d2_res1_t2, $d2_res2_t1, $d2_res2_t2, $d2_res3_t1, $d2_res3_t2,  $d2_res4_t1, $d2_res4_t2, $d2_ana_t1, $d2_ana_t2, $d2_aer);
        echo "ok";
    }

    public static function eliminarTest()
    {
        $id = $_POST['id'];
        EvaluacionesModel::eliminarTest($id);
        echo "ok";
    }
}
