<?php
class ConfiguracionController
{
    public static function cargarTablas()
    {
        $tablas = ConfiguracionModel::cargarTablas();
        echo json_encode($tablas);
    }

    public static function listarRegistros()
    {
        $tab = $_POST['tab'];
        //Security
        $tb = ConfiguracionModel::checkTable($tab);
        $group = isset($tb[0][3]) ? $tb[0][3] : "";
        if ($group == "") {
            if (count($tb) > 0) {
                $registros = ConfiguracionModel::listarRegistros($tb[0][0], $tb[0][1], $tb[0][2], $tb[0][4]);
                echo json_encode($registros);
            } else {
                echo json_encode(array());
            }
        } else {
            $group_split = explode(",", $group);
            $registros = ConfiguracionModel::listarRegistrosGroup($tb[0][0], $tb[0][1], $tb[0][2], $group_split[0], $group_split[1], $group_split[2], $tb[0][4]);
            echo json_encode($registros);
        }
    }

    public static function guardarRegistros()
    {
        $tab = $_POST['tab'];
        $items = $_POST['items'];

        $tb = ConfiguracionModel::checkTable($tab);
        $tot = $tb[0][5];
        $sv = ConfiguracionModel::guardarRegistros($tb[0][0], $items, $tot);
        if ($sv > 0) {
            echo "ok";
        } else {
            echo "error";
        }
    }

    public static function cargarGrupo()
    {
        $tab = $_POST['tab'];
        $tb = ConfiguracionModel::checkTable($tab);
        $group = isset($tb[0][3]) ? $tb[0][3] : "";
        if ($group != "") {
            $group_split = explode(",", $group);
            $lista = ConfiguracionModel::cargarGrupo($group_split[0]);
            echo json_encode($lista);
        } else {
            echo json_encode(array());
        }
    }

    public static function actualizarRegistro()
    {
        $tab = $_POST['tab'];
        $items = $_POST['items'];
        $idval = intval($_POST['id']);
        $tb = ConfiguracionModel::checkTable($tab);
        $tot = $tb[0][5];
        $camps = $tb[0][6];

        if ($camps != "" && $idval != 0) {
            $camps_split = explode(",", $camps);
            $up = ConfiguracionModel::actualizarRegistro($tb[0][0], $camps_split, $items, $tot, $tb[0][1], $idval);
            if ($up > 0) {
                echo "ok";
            } else {
                echo "error";
            }
        } else {
            echo "error";
        }
    }

    public static function eliminarRegistro()
    {
        $tab = $_POST['tab'];
        $idval = intval($_POST['id']);
        $tb = ConfiguracionModel::checkTable($tab);
        $dependencies = $tb[0][7];
        $dependencies = explode(",", $dependencies);
        // Elimina dependencias
        if ($dependencies[0] != "")  {
            foreach ($dependencies as $key) {
                $tmp = explode(".", $key);
                ConfiguracionModel::setIndefinido($tmp[0], $tmp[1], $idval);
            }
        }

        // Elimina registro
        $dl = ConfiguracionModel::eliminarRegistro($tb[0][0], $tb[0][1], $idval);
        if ($dl > 0) {
            echo "ok";
        } else {
            echo "error";
        }
    }
}
