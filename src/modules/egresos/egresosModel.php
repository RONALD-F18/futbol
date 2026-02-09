<?php
class EgresosModel
{
    public static function cargarEgresos($anio, $mes, $sed)
    {
        $sql = "SELECT * FROM egresos INNER JOIN egr_tipo e ON e.Tip_id = Egr_tipo INNER JOIN cuentas c ON c.Cue_id = Egr_cuenta";


        if ($sed != "") {
            $sql .= " WHERE
            YEAR(Egr_fecha) = :anio AND MONTH(Egr_fecha) = :mes AND Egr_sede = :sed";
        } else {
            $sql .= " WHERE
            YEAR(Egr_fecha) = :anio AND MONTH(Egr_fecha) = :mes";
        }
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(":anio", $anio, PDO::PARAM_INT);
        $statement->bindParam(":mes", $mes, PDO::PARAM_INT);
        if ($sed != "") {
            $statement->bindParam(":sed", $sed, PDO::PARAM_INT);
        }
        ejecutar($statement);
        return $statement->fetchAll(PDO::FETCH_NUM);
    }

    public static function buscarEgreso($id)
    {
        $sql = "SELECT * FROM egresos INNER JOIN egr_tipo e ON e.Tip_id = Egr_tipo WHERE Egr_id = :id";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(":id", $id, PDO::PARAM_INT);
        ejecutar($statement);
        return $statement->fetchAll(PDO::FETCH_NUM);
    }

    public static function guardarEgreso($fec, $tip, $rec, $des, $gas, $sed, $cue)
    {
        $sql = "INSERT INTO `egresos`(
            `Egr_id`,
            `Egr_fecha`,
            `Egr_tipo`,
            `Egr_recibo`,
            `Egr_descripcipon`,
            `Egr_gasto`,
            `Egr_sede`,
            Egr_cuenta
        )
        VALUES('', :fec, :tip, :rec, :des, :gas, :sed, :cue)";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(":fec", $fec, PDO::PARAM_STR);
        $statement->bindParam(":tip", $tip, PDO::PARAM_STR);
        $statement->bindParam(":rec", $rec, PDO::PARAM_STR);
        $statement->bindParam(":des", $des, PDO::PARAM_STR);
        $statement->bindParam(":gas", $gas, PDO::PARAM_STR);
        $statement->bindParam(":sed", $sed, PDO::PARAM_STR);
        $statement->bindParam(":cue", $cue, PDO::PARAM_STR);
        ejecutar($statement);
        return $statement->rowCount();
    }

    public static function actualizarEgreso($fec, $tip, $rec, $des, $gas, $sed, $cue, $id)
    {
        $sql = "UPDATE
            `egresos`
        SET
            `Egr_fecha` = :fec,
            `Egr_tipo` = :tip,
            `Egr_recibo` = :rec,
            `Egr_descripcipon` = :des,
            `Egr_gasto` = :gas,
            `Egr_sede` = :sed,
            Egr_cuenta = :cue
        WHERE
            `egresos`.`Egr_id` = :id";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(":fec", $fec, PDO::PARAM_STR);
        $statement->bindParam(":tip", $tip, PDO::PARAM_STR);
        $statement->bindParam(":rec", $rec, PDO::PARAM_STR);
        $statement->bindParam(":des", $des, PDO::PARAM_STR);
        $statement->bindParam(":gas", $gas, PDO::PARAM_STR);
        $statement->bindParam(":sed", $sed, PDO::PARAM_STR);
        $statement->bindParam(":cue", $cue, PDO::PARAM_STR);
        $statement->bindParam(":id", $id, PDO::PARAM_INT);
        ejecutar($statement);
        return $statement->rowCount();
    }

    public static function eliminarEgreso($id)
    {
        $sql = "DELETE FROM `egresos` WHERE Egr_id = :id";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(':id', $id, PDO::PARAM_INT);
        ejecutar($statement);
        return $statement->rowCount();
    }

    public static function cargarInforme($anio, $mes, $sed)
    {
        $sql = "SELECT
            Tip_nombre,
            SUM(Egr_gasto)
        FROM
            `egresos`
        INNER JOIN egr_tipo e ON
            e.Tip_id = Egr_tipo";

        if ($sed != "") {
            $sql .= " WHERE
            YEAR(Egr_fecha) = :anio AND MONTH(Egr_fecha) = :mes AND Egr_sede = :sed";
        } else {
            $sql .= " WHERE
            YEAR(Egr_fecha) = :anio AND MONTH(Egr_fecha) = :mes";
        }

        $sql .= " GROUP BY Egr_tipo";

        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(":anio", $anio, PDO::PARAM_INT);
        $statement->bindParam(":mes", $mes, PDO::PARAM_INT);
        if ($sed != "") {
            $statement->bindParam(":sed", $sed, PDO::PARAM_INT);
        }
        ejecutar($statement);
        return $statement->fetchAll(PDO::FETCH_NUM);
    }
}
