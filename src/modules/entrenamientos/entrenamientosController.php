<?php
class EntrenamientosController
{
   public static function cargarInformesEntrenamientos()
    {
        $id = ($_POST['id'] != 0) ? $_POST['id'] : $_SESSION['user_id'];
        $sed = $_POST['sed'];
        $informes = EntrenamientosModel::cargarInformesByEntrenador($id, $sed);
        echo json_encode($informes);
    }

   public static function cargarInforme()
    {
        $informe = EntrenamientosModel::cargarInforme($_POST['id']);
        echo json_encode($informe[0]);
    }

   public static function cargarComponentesInforme()
    {
        $componentes = EntrenamientosModel::cargarComponentesInforme($_POST['id']);
        echo json_encode($componentes);
    }

   public static function guardarInforme()
    {
        // File
        include PLU . "filer.php";
        $filer = new Filer();
        $destino = "www/storage/entrenamientos/";
        $error = false;
        $ent = $_SESSION['user_id'];
        $cat = $_POST['cat'];
        $fic = $_POST['fic'];
        $cic = $_POST['cic'];
        $per = $_POST['per'];
        $fec = $_POST['fec'];
        $sem = $_POST['sem'];
        $obs = $_POST['obs'];
        $mat = $_POST['mat'];
        $obj = $_POST['obj'];
        $com = json_decode($_POST['com'], true);
        $url = '';
        $url2 = '';
        $fil = isset($_FILES['fil']) ? $_FILES['fil'] : null;
        $fil2 = isset($_FILES['fil2']) ? $_FILES['fil2'] : null;
        $est = 0;


        // Sube foto
        if ($fil != null) {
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
        }
        
        $sv = EntrenamientosModel::guardarInforme($ent, $cat, $fic, $cic, $per, $fec, $sem, $obs, $mat, $obj, $est, $url, $url2);
        if ($sv > 0) {
            //Save com
            foreach ($com as $val) {
                $sv1 = EntrenamientosModel::guardarComponente($sv, $val['nom'], $val['des'], $val['tie'], $val['por'], $val['url']);
                if ($sv1 == 0) {
                    $error = true;
                }
            }
            if ($error == false) {
                echo "ok";
            } else {
                echo "error";
            }
        } else {
            echo "error";
        }
    }

   public static function actualizarInforme()
    {
        // File
        include PLU . "filer.php";
        $filer = new Filer();
        $filer2 = new Filer();
        $destino = "www/storage/entrenamientos/";
        $error = false;
        $ent = $_SESSION['user_id'];
        $id = $_POST['id'];
        $cat = $_POST['cat'];
        $fic = $_POST['fic'];
        $cic = $_POST['cic'];
        $per = $_POST['per'];
        $fec = $_POST['fec'];
        $sem = $_POST['sem'];
        $obs = $_POST['obs'];
        $mat = $_POST['mat'];
        $obj = $_POST['obj'];
        $com = json_decode($_POST['com'], true);
        $url = '';
        $url2 = '';
        $fil = isset($_FILES['fil']) ? $_FILES['fil'] : null;
        $fil2 = isset($_FILES['fil2']) ? $_FILES['fil2'] : null;
        
        
        
        
        // Sube foto
        if ($fil != null) {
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
        }
        
        
        $sv = EntrenamientosModel::actualizarInforme($id, $cat, $fic, $cic, $per, $fec, $sem, $obs, $mat, $obj, $url, $url2);
        if ($sv > 0) {
            //Update com
            foreach ($com as $val) {
                $sv1 = EntrenamientosModel::actualizarComponentes($val['id'], $val['des'], $val['tie'], $val['por'], $val['url']);
            }
            if ($error == false) {
                echo "ok";
            } else {
                echo "error";
            }
        } else {
            echo "ok";
        }
    }

   public static function eliminarInforme()
    {
        $id = $_POST['id'];
        //delete com
        $dl = EntrenamientosModel::eliminarComponentesByInforme($id);
        if ($dl > 0) {
            //delete info
            $dl2 = EntrenamientosModel::eliminarInforme($id);
            if ($dl2 > 0) {
                echo "ok";
            } else {
                echo "error";
            }
        } else {
            echo "error";
        }
    }

   public static function cambiarEstadoInforme()
    {
        $id = $_POST['id'];
        $est = $_POST['est'];
        $resp = EntrenamientosModel::cambiarEstadoInforme($id, $est);
        if ($resp > 0) {
            echo "ok";
        } else {
            echo "error";
        }
    }
}
