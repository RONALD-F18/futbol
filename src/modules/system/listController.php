<?php
class ListController
{
 
    //Consultas predeterminadas
    private static $queries = array(
        'jornadas' => 'SELECT * FROM `jornadas`',
        'clasificacion' => 'SELECT * FROM `clasificacion`',
        'eps' => 'SELECT * FROM eps ORDER BY Eps_nombre',
        'conceptos' => 'SELECT * FROM `cob_tipo`',
        'roles' => 'SELECT * FROM `roles` WHERE Rol_id != 3 AND Rol_id != 0',
        'areas' => 'SELECT * FROM areas',
        'jornadas' => 'SELECT * FROM jornadas',
        'categorias' => 'SELECT * FROM categorias WHERE Cat_id > 0',
        'posiciones' => 'SELECT * FROM posiciones WHERE Pos_id > 0',
        'parentesco' => 'SELECT * FROM parentesco',
        'tipdoc' => 'SELECT * FROM tipodocumento',
        'rh' => 'SELECT * FROM rh',
        'generos' => 'SELECT * FROM genero',
        'perfiles' => 'SELECT * FROM perfil',
        'estados' => 'SELECT * FROM estadofisico WHERE Est_id > 0',
        'sedes' => 'SELECT * FROM sedes WHERE Sed_id > 0',
        'sedes_global' => 'SELECT * FROM sedes_global',
        'tipoasistencia' => 'SELECT * FROM tipoasistencia',
        'tipoencuentro' => 'SELECT * FROM tipoencuentro',
        'tiposistema' => 'SELECT * FROM tiposistema',
        'entrenadores' => 'SELECT Fun_id, Fun_nombres, Fun_apellidos, Car_nombre FROM funcionarios INNER JOIN cargos ON Fun_cargo = cargos.Car_id INNER JOIN areas ON cargos.Car_area = areas.Are_id WHERE Fun_habilitado = 1 AND areas.Are_id = 2',
        'periodos' => 'SELECT * FROM periodos',
        'indicadores' => 'SELECT * FROM indicadores',
        'tipos_egreso' => 'SELECT * FROM egr_tipo',
         'cuentas' => 'SELECT * FROM cuentas',
        'formas_pago' => 'SELECT * FROM formas_pago'
    );

    public static function cargarLista()
    {
        $id = isset($_SESSION['user_id'])?$_SESSION['user_id']:-1;
        $lista = $_POST['list'];
       
        $sql = self::$queries[$lista];
        if($lista=='sedes_global'){
            // Verifica el rol
            $rol = ListModel::getRol($id)[0][0];

            if($rol== 2 || $rol == 4){
                $allow = json_decode(ListModel::getSedes($id)[0][15]);
                
                if(is_array($allow)){
                    $inList = "(";
                    for ($i=0; $i < count($allow); $i++) {
                        if($i<(count($allow) - 1)){
                            $inList .= $allow[$i] . ", ";
                        }else{
                            $inList .= $allow[$i];
                        }
                    }
               
                    $inList .= ")";
                    if($inList!="()"){
                        $sql .=  " WHERE Sed_id IN $inList"; 
                    }else{
                        $sql .=  " WHERE  1 != 1"; 
                    }
                }else{
                     $sql .=  " WHERE  1 != 1"; 
                }
            }
        }
        // die($sql);
        $resp = ListModel::lista($sql);
        echo json_encode($resp);
    }
}
