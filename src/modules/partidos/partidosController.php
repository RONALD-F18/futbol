<?php
class PartidosController
{
    public static function cargarPartidos()
    {
        $sed = $_POST['sed'];
        $partidos = PartidosModel::cargarPartidos($sed);
        echo json_encode($partidos);
    }

    public static function guardarPartido()
    {
        // Datos
        $fec = $_POST['fec'];
        $hor = $_POST['hor'];
        $dur = $_POST['dur'];
        $lug = $_POST['lug'];
        $equ = $_POST['equ'];
        $con = $_POST['con'];
        $cat = $_POST['cat'];
        $vs = $_POST['vs'];
        $car = $_POST['car'];
        $sis = $_POST['sis'];
        $jue = $_POST['jue'];
        $obs = $_POST['obs'];
        $sed = $_POST['sed'];

        // Tablas
        $tit = $_POST['tit'];
        $sup = $_POST['sup'];

        $id = PartidosModel::guardarPartido($fec, $lug, $hor, $dur, $cat, $vs, $equ, $con, $car, $sis, $jue, $obs, $sed);

        // Titulares
        foreach ($tit as $i) {
            if ($i['id'] != null) {
                // check if exist par - jug
                $check = PartidosModel::verificarPartidoJugador($id, $i['id']);
                if (count($check) == 0) {
                    $sv = PartidosModel::guardarPartidoJugador($i['id'], $id, $i['g'], $i['ta'], $i['tr'], $i['jug'], $i['min'], $i['eva'], 1);
                }
            }
        }

        // Suplentes
        foreach ($sup as $i) {
            if ($i['id'] != null) {
                // check if exist par - jug
                $check = PartidosModel::verificarPartidoJugador($id, $i['id']);
                if (count($check) == 0) {
                    $sv = PartidosModel::guardarPartidoJugador($i['id'], $id, $i['g'], $i['ta'], $i['tr'], $i['jug'], $i['min'], $i['eva'], 0);
                }
            }
        }

        if ($id > 0) {
            echo 'ok';
        } else {
            echo 'error';
        }
    }

    public static function buscarPartido()
    {
        $id = $_POST['id'];
        $partido = PartidosModel::buscarPartido($id);
        $titulares = PartidosModel::buscarListaJugadores($id, 1);
        $suplentes = PartidosModel::buscarListaJugadores($id, 0);

        array_push($partido[0], $titulares);
        array_push($partido[0], $suplentes);
        echo json_encode($partido);
    }



    public static function actualizarPartido()
    {
        // Datos
        $id = $_POST['id'];
        $fec = $_POST['fec'];
        $hor = $_POST['hor'];
        $dur = $_POST['dur'];
        $lug = $_POST['lug'];
        $equ = $_POST['equ'];
        $con = $_POST['con'];
        $cat = $_POST['cat'];
        $vs = $_POST['vs'];
        $car = $_POST['car'];
        $sis = $_POST['sis'];
        $jue = $_POST['jue'];
        $obs = $_POST['obs'];
        $sed = $_POST['sed'];

        // Tablas
        $tit = $_POST['tit'];
        $sup = $_POST['sup'];

        // Update Partido
        PartidosModel::actualizarPartido($id, $fec, $lug, $hor, $dur, $cat, $vs, $equ, $con, $car, $sis, $jue, $obs, $sed);

        // Update Titulares
        // Titulares
        foreach ($tit as $i) {
            if ($i['id'] != null) {
                // check if exist par - jug
                $check = PartidosModel::verificarPartidoJugador($id, $i['id']);
                if (count($check) == 0) { // new 
                    $sv = PartidosModel::guardarPartidoJugador($i['id'], $id, $i['g'], $i['ta'], $i['tr'], $i['jug'], $i['min'], $i['eva'], 1);
                } else { // update
                    $up = PartidosModel::actualizarPartidoJugador($check[0][0], $i['g'], $i['ta'], $i['tr'], $i['jug'], $i['min'], $i['eva'], 1);
                }
            }
        }

        // Suplentes
        foreach ($sup as $i) {
            if ($i['id'] != null) {
                // check if exist par - jug
                $check = PartidosModel::verificarPartidoJugador($id, $i['id']);
                if (count($check) == 0) { // new 
                    $sv = PartidosModel::guardarPartidoJugador($i['id'], $id, $i['g'], $i['ta'], $i['tr'], $i['jug'], $i['min'], $i['eva'], 0);
                } else { // update
                    $up = PartidosModel::actualizarPartidoJugador($check[0][0], $i['g'], $i['ta'], $i['tr'], $i['jug'], $i['min'], $i['eva'], 0);
                }
            }
        }

        echo "ok";
    }

    public static function eliminarPartido()
    {
        $id = $_POST['id'];
        PartidosModel::eliminarPartidoJugador($id);
        PartidosModel::eliminarPartido($id);
        echo "ok";
    }

    public static function eliminarJugadorPartido()
    {
        $jug = $_POST['jug'];
        $par = $_POST['par'];
        PartidosModel::eliminarJugadorPartido($jug, $par);
        echo "ok";
    }
}
