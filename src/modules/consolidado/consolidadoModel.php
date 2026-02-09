<?php
class ConsolidadoModel
{
    public static function cargarInforme($anio, $mes, $sed)
    {
        $sql = "(
            SELECT
                Det_actualizado AS Fecha,
                'Ingreso' AS Origen,
                Tip_nombre AS Tipo,
                Fac_id AS Recibo,
                Det_nombre AS Descripcion,
                t.Tip_codigo AS Cuenta,
                Det_valor AS Ingreso,
                '' AS Egreso,
                j.Jug_sede AS Sede
            FROM
                `cob_detalle`
            INNER JOIN cob_factura f ON
                f.Fac_id = Det_factura
            INNER JOIN cobros c ON 
                c.Cob_id = f.Fac_cobro
            INNER JOIN cob_tipo t ON
                t.Tip_id = Det_tipo
            INNER JOIN jugadores j ON
                j.Jug_id = f.Fac_jugador
            WHERE
                Det_estado = 2 AND Fac_estado < 3";
        if ($sed != "") {
            $sql .= " AND
                    c.Cob_año = :anio AND c.Cob_mes = :mes AND j.Jug_sede = :sed";
        } else {
            $sql .= " AND
                    c.Cob_año = :anio AND c.Cob_mes = :mes";
        }

        $sql .= ")
        UNION ALL
            (
            SELECT
                Egr_fecha AS Fecha,
                'Egreso' AS Origen,
                Tip_nombre AS Tipo,
                Egr_recibo AS Recibo,
                Egr_descripcipon AS Descripcion,
                c.Cue_codigo AS Cuenta,
                '' AS Ingreso,
                Egr_gasto AS Egreso,
                Egr_sede AS Sede
            FROM
                `egresos`
             INNER JOIN egr_tipo t ON
                t.Tip_id = Egr_tipo
            INNER JOIN cuentas c ON 
                c.Cue_id = Egr_cuenta";
        if ($sed != "") {
            $sql .= " AND
                    YEAR(Egr_fecha) = :anio1 AND MONTH(Egr_fecha) = :mes1 AND Egr_sede = :sed1";
        } else {
            $sql .= " AND
                    YEAR(Egr_fecha) = :anio1 AND MONTH(Egr_fecha) = :mes1";
        }

        $sql .= ")";

        $sql .= " ORDER BY Fecha DESC";
        // die($sql);
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(":anio", $anio, PDO::PARAM_INT);
        $statement->bindParam(":mes", $mes, PDO::PARAM_INT);
        $statement->bindParam(":anio1", $anio, PDO::PARAM_INT);
        $statement->bindParam(":mes1", $mes, PDO::PARAM_INT);
        if ($sed != "") {
            $statement->bindParam(":sed", $sed, PDO::PARAM_INT);
            $statement->bindParam(":sed1", $sed, PDO::PARAM_INT);
        }
        ejecutar($statement);
        return $statement->fetchAll(PDO::FETCH_NUM);
    }
}
