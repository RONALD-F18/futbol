<?php
class CobrosController {
    public static function cargarCobros() {
        $año = $_POST['año'];
        $mes = $_POST['mes'];
        $tip = $_POST['tip'];
        $cat = $_POST['cat'];
        $sed = $_POST['sed'];
        $cobros = null;
        $where = " 1 = 1";


        $cobId = CobrosModel::buscarCobroByAñoMes($año, $mes);

        if (count($cobId) > 0) {
            //Update
            $up = CobrosModel::actualizarFacturas($cobId[0][0], $año, $mes);
        }

        //Categoria
        if($cat!=""){
            $where = " jugadores.Jug_categoria = $cat";
            if($sed!=""){
                $where .= " AND jugadores.Jug_sede = $sed";
            }
        }else if($sed!=""){
            $where = " jugadores.Jug_sede = $sed";
        }

        //Todos - nuevos
        if ($tip == "") {
            $cobros = CobrosModel::cargarCobros($año, $mes, $where);
        } else {
            $cobros = CobrosModel::cargarCobrosByMes($año, $mes, $where);
        }

        echo json_encode($cobros);
    }

    public static function cargarAñosCobros() {
        $años = CobrosModel::cargarAñosCobros();
        echo json_encode($años);
    }

    public static function guardarCobro() {
        $año = $_POST['año'];
        $mes = $_POST['mes'];

        //Check exist
        $cobId = CobrosModel::buscarCobroByAñoMes($año, $mes);
        if (count($cobId) == 0) { //New
            $sv = CobrosModel::guardarCobro($año, $mes);
            if ($sv > 0) {
                echo "ok";
            } else {
                echo "error";
            }
        } else {
            echo "ya existe";
        }

    }

    public static function cargarFactura() {
        $id = $_POST['id'];
        $res = array(
            'id' => null,
            'jug' => null,
            'cob' => null,
            'tot' => null,
            'est' => null,
            'det' => array(),
        );

        $cob = CobrosModel::cargarFactura($id);
        $det = CobrosModel::cargarDetallesFactura($id);

        if (count($cob) > 0) {
            $res['id'] = $id;
            $res['jug'] = $cob[0][1];
            $res['cob'] = $cob[0][2];
            $res['tot'] = $cob[0][3];
            $res['est'] = $cob[0][4];
            $res['det'] = $det;
        }

        echo json_encode($res);
    }

    public static function guardarFactura() {
        $fac = $_POST['fac'];
        $cob = $_POST['cob'];
        $omi = $_POST['omi'];
        $tot = $_POST['tot'];
        $est = $_POST['est'];
        $old = (isset($_POST['old'])) ? $_POST['old'] : array();
        $new = (isset($_POST['new'])) ? $_POST['new'] : array();
        $est_new = null;

        //Estado
        switch ($est) {
            case 'Pendiente':
                $est_new = 1;
                break;

            case 'Pagado':
                $est_new = 2;
                break;

            case 'Omitido':
                $est_new = 3;
                break;
        }

        if ($omi == "true") { //Eliminar detales asociados
            $dl1 = CobrosModel::eliminarDetallesFactura($fac);
        }

        $up1 = CobrosModel::actualizarFactura($fac, $tot, $est_new);
        
        //update old whit changes
        foreach ($old as $det) {
            $hoy = date("Y-m-d");
            CobrosModel::actualizarDetalle($det['id'],$det['des'], $det['can'], $det['val'], $hoy, $det['est'], $det['tip'], $det['for']);

        }

        //save new 
        foreach ($new as $det) {
            $hoy = date("Y-m-d");
            CobrosModel::guardarDetalle($det['des'], $det['can'], $det['val'], $hoy, $fac, $det['est'], $det['tip'], $det['for']);

        }
 
        echo "ok";
    }

    public static function eliminarDetalle() {
        $del = CobrosModel::eliminarDetalle($_POST['id']);
        if($del > 0){
            echo "ok";
        }else{
            echo "error";
        }
    }

    public static function cargarResumen(){
        $año = $_POST['año'];
        $mes = $_POST['mes'];
        $cat = $_POST['cat'];
        $tip = $_POST['tip'];
        $sed = $_POST['sed'];
        $where = " 1 = 1";
        $default = array(array(
            0 => "0",
            1 => "0",
            2 => "0",
            3 => "0",
            4 => "0",
            5 => "0",
            6 => "0"
        ));
        
        //Categoria
        if($cat!=""){
            $where = " jugadores.Jug_categoria = $cat";
            if($sed!=""){
                $where .= " AND jugadores.Jug_sede = $sed";
            }
        }else if($sed!=""){
            $where = " jugadores.Jug_sede = $sed";
        }

        $cobId = CobrosModel::buscarCobroByAñoMes($año, $mes);
        if (count($cobId) > 0) {
            if($tip==""){
                $resumen = CobrosModel::cargarResumen($cobId[0][0], $where);
                echo json_encode($resumen);
            }else{
                $resumen = CobrosModel::cargarResumenByMes($cobId[0][0], $año, $mes, $where);
                echo json_encode($resumen);
            }
            
        }else{
            echo json_encode($default);
        }
    }

    public static function cargarInforme(){
        $anio = $_POST['anio'];
        $mes = $_POST['mes'];
        $sed = $_POST['sed'];
        $info = CobrosModel::cargarInforme($anio,$mes,$sed);
        echo json_encode($info);
    }

    public static function eliminarDetalles(){
        $fac = $_POST['id'];
        $dl1 = CobrosModel::eliminarDetallesFactura($fac);
        $up1 = CobrosModel::actualizarFactura($fac, 0, 3);
        echo "ok";
    }

}
