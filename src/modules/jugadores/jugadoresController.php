<?php
class JugadoresController
{
    public static function cargarJugadores()
    {
        $jugadores = JugadoresModel::cargarJugadores();
        echo json_encode($jugadores);
    }

    public static function cargarCategorias()
    {
        $categorias = JugadoresModel::cargarCategorias();
        echo json_encode($categorias);
    }

    public static function cargarPosiciones()
    {
        $posiciones = JugadoresModel::cargarPosiciones();
        echo json_encode($posiciones);
    }

    public static function cargarEps()
    {
        $eps = JugadoresModel::cargarEps();
        echo json_encode($eps);
    }

    public static function cargarListaEntrenadores()
    {
        $entrenadores = JugadoresModel::cargarListaEntrenadores();
        echo json_encode($entrenadores);
    }

    public static function cargarListaCompletaEntrenadores()
    {
        $entrenadores = JugadoresModel::cargarListaCompletaEntrenadores();
        echo json_encode($entrenadores);
    }

    public static function cargarParentesco()
    {
        $parentesco = JugadoresModel::cargarParentesco();
        echo json_encode($parentesco);
    }

    public static function buscarJugador()
    {
        $jugador = JugadoresModel::buscarJugador($_POST['id']);
        echo json_encode($jugador);
    }

    public static function guardarJugador()
    {
        
        include PLU . "filer.php";
        $filer = new Filer();
        $destino = "www/storage/jugadores/";
        $url = "www/img/default.png";
        $foto = isset($_FILES['url']) ? $_FILES['url'] : null;

        $a1_par = ($_POST['a1_par'] != "") ? $_POST['a1_par'] : null;
        $a2_par = ($_POST['a2_par'] != "") ? $_POST['a2_par'] : null;
        $a1_tel = ($_POST['a1_tel'] != "") ? $_POST['a1_tel'] : null;
        $a2_tel = ($_POST['a2_tel'] != "") ? $_POST['a2_tel'] : null;

        //Guarda acudiente
        $sv1 = JugadoresModel::guardarAcudiente($_POST['a1_nom'], $_POST['a1_ape'], $a1_tel, $_POST['a1_cor'], $a1_par, $_POST['a1_nac'], $_POST['a1_emp'], $_POST['a1_pro'], $_POST['a2_nom'], $_POST['a2_ape'], $a2_tel, $_POST['a2_cor'], $a2_par, $_POST['a2_nac'], $_POST['a2_emp'], $_POST['a2_pro']);

        //Sube foto*/
        if ($foto != null) {
            $upload = $filer->subirArchivo($foto, $destino);
            if ($upload != false) {
                $url = $upload;
            }
        }

        //Guarda jugador
        $sv2 = JugadoresModel::guardarJugador($_POST['tdo'], $_POST['doc'], $_POST['nom'], $_POST['ape'], $url, $_POST['gen'], $_POST['nac'], $_POST['cor'], $_POST['dir'], $_POST['tel'], $_POST['rh'], $_POST['pes'], $_POST['alt'], $_POST['tal'], $_POST['col'], $_POST['gra'], $_POST['jes'], $_POST['cat'], $_POST['pos'], $_POST['num'], $_POST['per'], $_POST['clu'], $_POST['eps'], $_POST['est'], $_POST['jor'], $_POST['ent'], $_POST['cla'], $_POST['gru'], $_POST['ing'], $sv1, $_POST['sed']);

        if ($sv2 > 0) {
            echo ("ok");
        } else {
            echo ("error");
        }
    }

    public static function actualizarJugador()
    {
        include PLU . "filer.php";
        $filer = new Filer();
        $destino = "www/storage/jugadores/";
        $url = $_POST['url_old'];
        $foto = isset($_FILES['url']) ? $_FILES['url'] : null;
        $a1_par = ($_POST['a1_par'] != "") ? $_POST['a1_par'] : null;
        $a2_par = ($_POST['a2_par'] != "") ? $_POST['a2_par'] : null;
        $a1_tel = ($_POST['a1_tel'] != "") ? $_POST['a1_tel'] : null;
        $a2_tel = ($_POST['a2_tel'] != "") ? $_POST['a2_tel'] : null;

        //Sube foto*/
        if ($foto != null) {
            $upload = $filer->subirArchivo($foto, $destino);
            if ($upload != false) {
                if ($url != "www/img/default.png") {
                    $filer->eliminarArchivo($url);
                }
                $url = $upload;
            }
        }

        //Actualiza jugador
        $sv1 = JugadoresModel::actualizarJugador($_POST['id'], $_POST['tdo'], $_POST['doc'], $_POST['nom'], $_POST['ape'], $url, $_POST['gen'], $_POST['nac'], $_POST['cor'], $_POST['dir'], $_POST['tel'], $_POST['rh'], $_POST['pes'], $_POST['alt'], $_POST['tal'], $_POST['col'], $_POST['gra'], $_POST['jes'], $_POST['cat'], $_POST['pos'], $_POST['num'], $_POST['per'], $_POST['clu'], $_POST['eps'], $_POST['est'], $_POST['jor'], $_POST['ent'], $_POST['cla'], $_POST['gru'], $_POST['ing'], $_POST['sed']);

        //Actualiza acudiente
        $sv2 = JugadoresModel::actualizarAcudiente($_POST['acu_id'], $_POST['a1_nom'], $_POST['a1_ape'], $a1_tel, $_POST['a1_cor'], $a1_par, $_POST['a1_nac'], $_POST['a1_emp'], $_POST['a1_pro'], $_POST['a2_nom'], $_POST['a2_ape'], $a2_tel, $_POST['a2_cor'], $a2_par, $_POST['a2_nac'], $_POST['a2_emp'], $_POST['a2_pro']);

        if ($sv1 > 0 || $sv2 > 0) {
            echo ("ok");
        } else {
            echo ("error");
        }
    }

    public static function eliminarJugador()
    {
        /*$dl1 = JugadoresModel::eliminarJugador($_POST['jug']);
        if ($dl1 > 0) {
            $dl2 = JugadoresModel::eliminarAcudiente($_POST['acu']);
            if ($dl2 > 0) {
                echo ("ok");
            } else {
                echo "ok";
            }
        } else {*/
            //Disabled
            $up1 = JugadoresModel::cambiarEstadoJugador($_POST['jug'], 0);
            if ($up1 > 0) {
                echo "ok";
            } else {
                echo ("error");
            }
        /*}*/
    }

    public static function guardarEPS()
    {
        $sv = JugadoresModel::guardarEPS($_POST['nom']);
        if ($sv != 0) {
            echo $sv;
        } else {
            echo "error";
        }
    }

    public static function registrarJugador(){
        include PLU . "filer.php";
        $filer = new Filer();
        $destino = "www/storage/jugadores/";
        $url = "www/img/default.png";
        $foto = isset($_FILES['url']) ? $_FILES['url'] : null;

        $a1_par = ($_POST['a1_par'] != "") ? $_POST['a1_par'] : null;
        $a2_par = ($_POST['a2_par'] != "") ? $_POST['a2_par'] : null;
        $a1_tel = ($_POST['a1_tel'] != "") ? $_POST['a1_tel'] : null;
        $a2_tel = ($_POST['a2_tel'] != "") ? $_POST['a2_tel'] : null;

        //Default
        $est = "Indefinido";
        $ent = 0;
        $gru = 0;
        $cla = 0;

        //Guarda acudiente
        $sv1 = JugadoresModel::guardarAcudiente($_POST['a1_nom'], $_POST['a1_ape'], $a1_tel, $_POST['a1_cor'], $a1_par, $_POST['a1_nac'], $_POST['a1_emp'], $_POST['a1_pro'], $_POST['a2_nom'], $_POST['a2_ape'], $a2_tel, $_POST['a2_cor'], $a2_par, $_POST['a2_nac'], $_POST['a2_emp'], $_POST['a2_pro']);

        //Sube foto*/
        if ($foto != null) {
            $upload = $filer->subirArchivo($foto, $destino);
            if ($upload != false) {
                $url = $upload;
            }
        }

        //Guarda jugador
        $sv2 = JugadoresModel::guardarJugador($_POST['tdo'], $_POST['doc'], $_POST['nom'], $_POST['ape'], $url, $_POST['gen'], $_POST['nac'], $_POST['cor'], $_POST['dir'], $_POST['tel'], $_POST['rh'], $_POST['pes'], $_POST['alt'], $_POST['tal'], $_POST['col'], $_POST['gra'], $_POST['jes'], $_POST['cat'], $_POST['pos'], $_POST['num'],  $_POST['per'], $_POST['clu'], $_POST['eps'], $est, $_POST['jor'], $ent, $cla, $gru, $_POST['ing'], $sv1);

        if ($sv2 > 0) {
            echo ("ok");
        } else {
            echo ("error");
        }  
    }
}
