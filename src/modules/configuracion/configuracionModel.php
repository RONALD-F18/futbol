<?php
class ConfiguracionModel
{
    public static function cargarTablas()
    {
        $sql = "SELECT Tab_id, Tab_nombre, Tab_group, Tab_tag, Tab_codigo FROM `conf_tablas`";
        $statement = Conexion::conectar()->prepare($sql);
        ejecutar($statement);
        return $statement->fetchAll(PDO::FETCH_NUM);
    }

    public static function listarRegistros($tab, $idx, $ord, $sl)
    {
        $sql = "SELECT $sl FROM $tab WHERE $idx > 0 ORDER BY $ord";
        // die($sql);
        $statement = Conexion::conectar()->prepare($sql);
        ejecutar($statement);
        return $statement->fetchAll(PDO::FETCH_NUM);
    }

    public static function listarRegistrosGroup($tab, $idx, $ord, $gp_name, $gp_idx, $tb_comp, $sl)
    {
        $sql = "SELECT $sl FROM $tab INNER JOIN $gp_name ON $gp_idx = $tb_comp WHERE $idx > 0 ORDER BY $ord";
        // die($sql);
        $statement = Conexion::conectar()->prepare($sql);
        ejecutar($statement);
        return $statement->fetchAll(PDO::FETCH_NUM);
    }

    //Security
    public static function checkTable($tab)
    {
        $sql = "SELECT Tab_tabla, Tab_index, Tab_orderby, Tab_innerjoin, Tab_select, Tab_items, Tab_update, Tab_dependencies FROM `conf_tablas` WHERE Tab_id = :tab";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(":tab", $tab, PDO::PARAM_INT);
        ejecutar($statement);
        return $statement->fetchAll(PDO::FETCH_NUM);
    }

    public static function guardarRegistros($tab, $items, $total)
    {
        // remove alias tab name
        $tab = explode(" ", $tab)[0];

        $params = "";

        for ($i = 1; $i <= $total; $i++) {
            if ($i != $total) {
                $params .= ":i" . $i . ", ";
            } else {
                $params .= ":i" . $i;
            }
        }
        $sql = "INSERT INTO $tab VALUES (NULL, " . $params . ")";
        // die($sql);
        $statement = Conexion::conectar()->prepare($sql);
        for ($i = 1; $i <= $total; $i++) {
            if ($items[$i - 1] != "") {
                $statement->bindParam(":i" . $i, $items[$i - 1]);
            } else {
                $statement->bindParam(":i" . $i, $items[$i]);
            }
        }
        ejecutar($statement);
        return $statement->rowCount();
    }

    public static function actualizarRegistro($tab, $camps, $items, $total, $id, $idval)
    {
        $params = "";

        for ($i = 1; $i <= $total; $i++) {
            if ($i != $total) {
                $params .= $camps[$i - 1] . " = :i" . $i . ", ";
            } else {
                $params .= $camps[$i - 1] . " = :i" . $i;
            }
        }

        $sql = "UPDATE $tab SET $params WHERE $id = $idval";
        // $pms= [];
        $statement = Conexion::conectar()->prepare($sql);
        for ($i = 1; $i <= $total; $i++) {
            if ($items[$i - 1] != "") {
                // $items[$i - 1] = ($items[$i - 1] == '') ? NULL : $items[$i - 1];
                $statement->bindParam(":i" . $i, $items[$i - 1]);
                // array_push($pms, ":i" . $i. $items[$i - 1]);
            } else {
                // $items[$i] = ($items[$i] == '') ? NULL : $items[$i - 1];
                $statement->bindParam(":i" . $i, $items[$i]);
                // array_push($pms, ":i" . $i. $items[$i]);
            }
        }
        
        ejecutar($statement);
        // die(print_r($statement->rowCount()));
        return $statement->rowCount();
    }

    public static function cargarGrupo($tab)
    {
        $sql = "SELECT * FROM $tab";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(":tab", $tab, PDO::PARAM_INT);
        ejecutar($statement);
        return $statement->fetchAll(PDO::FETCH_NUM);
    }

    public static function eliminarRegistro($tab, $id, $idval)
    {
        // remove alias tab name
        $tab = explode(" ", $tab)[0];
        // Remove alias column
        $tmp = explode(".", $id);
        $id = end($tmp);
        $sql = "DELETE FROM $tab WHERE $id = $idval";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(":tab", $tab, PDO::PARAM_INT);
        ejecutar($statement);
        return $statement->rowCount();
    }

    public static function setIndefinido($tab, $camp, $lastval)
    {
        $sql = "UPDATE $tab SET $camp = 0 WHERE $camp = $lastval";
        $statement = Conexion::conectar()->prepare($sql);
        ejecutar($statement);
        return $statement->rowCount();
    }
}
