<?php
class CobrosModel extends Conexion
{
    public static function cargarCobrosByMes($anio, $mes, $where)
    {
        $d = $anio . "-" . str_pad($mes, 2, '0', STR_PAD_LEFT) . "-01";
        $sql = "SELECT Fac_id, Jug_documento, Jug_nombres, Jug_apellidos, Jug_registro, Fac_total, Est_nombre, Cat_nombre, clasificacion.Cla_nombre, Jug_habilitado FROM `cob_factura` INNER JOIN cobros ON Fac_cobro = cobros.Cob_id INNER JOIN cob_estado ON Fac_estado = cob_estado.Est_id INNER JOIN jugadores ON jugadores.Jug_id = Fac_jugador INNER JOIN `categorias` ON categorias.Cat_id = jugadores.Jug_categoria INNER JOIN clasificacion ON clasificacion.Cla_id = jugadores.Jug_clasificacion WHERE cobros.Cob_año = :anio AND cobros.Cob_mes = :mes AND MONTH(:d) = MONTH(Jug_registro) AND Jug_matriculado = 1 AND $where";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(":anio", $anio, PDO::PARAM_INT);
        $statement->bindParam(":mes", $mes, PDO::PARAM_INT);
        $statement->bindParam(":d", $d, PDO::PARAM_STR);
        ejecutar($statement);
        return $statement->fetchAll(PDO::FETCH_NUM);
    }

    public static function cargarCobros($anio, $mes, $where)
    {
        $sql = "SELECT Fac_id, Jug_documento, Jug_nombres, Jug_apellidos, Jug_registro, Fac_total, Est_nombre, Cat_nombre, clasificacion.Cla_nombre, Jug_habilitado, sg.Sed_nombre FROM `cob_factura` INNER JOIN cobros ON Fac_cobro = cobros.Cob_id INNER JOIN cob_estado ON Fac_estado = cob_estado.Est_id INNER JOIN jugadores ON jugadores.Jug_id = Fac_jugador INNER JOIN `categorias` ON categorias.Cat_id = jugadores.Jug_categoria
        INNER JOIN clasificacion ON clasificacion.Cla_id = jugadores.Jug_clasificacion INNER JOIN sedes_global sg on sg.Sed_id = jugadores.Jug_sede WHERE cobros.Cob_año = :anio AND cobros.Cob_mes = :mes AND Jug_matriculado = 1 AND $where ORDER BY Jug_documento";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(":anio", $anio, PDO::PARAM_INT);
        $statement->bindParam(":mes", $mes, PDO::PARAM_INT);
        ejecutar($statement);
        return $statement->fetchAll(PDO::FETCH_NUM);
    }

    public static function buscarCobroByAñoMes($anio, $mes)
    {
        $sql = "SELECT Cob_id FROM cobros WHERE Cob_año = :anio AND Cob_mes = :mes";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(":anio", $anio, PDO::PARAM_INT);
        $statement->bindParam(":mes", $mes, PDO::PARAM_INT);
        ejecutar($statement);
        return $statement->fetchAll(PDO::FETCH_NUM);
    }

    public static function cargarAñosCobros()
    {
        $sql = "SELECT `Cob_año` FROM `cobros` GROUP BY `Cob_año`";
        $statement = Conexion::conectar()->prepare($sql);
        ejecutar($statement);
        return $statement->fetchAll(PDO::FETCH_NUM);
    }

    public static function actualizarFacturas($cob, $anio, $mes)
    {
        $d = $anio . "-" . str_pad($mes, 2, '0', STR_PAD_LEFT) . "-01";
        $sql = "INSERT INTO `cob_factura`( `Fac_id`, `Fac_jugador`, `Fac_cobro`, `Fac_total`, `Fac_estado` ) SELECT NULL, jugadores.Jug_id, :cob, 0, 1 FROM `jugadores` LEFT OUTER JOIN cob_factura ON cob_factura.Fac_jugador = Jug_id AND cob_factura.Fac_cobro = :cob INNER JOIN categorias ON jugadores.Jug_categoria = categorias.Cat_id WHERE Fac_id IS NULL AND YEAR(:d) >= YEAR(Jug_registro) AND MONTH(:d) >= MONTH(Jug_registro) AND Jug_habilitado = 1";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(":cob", $cob, PDO::PARAM_INT);
        $statement->bindParam(":d", $d, PDO::PARAM_STR);
        ejecutar($statement);
        return $statement->rowCount();
    }

    public static function guardarCobro($anio, $mes)
    {
        $sql = "INSERT INTO `cobros` (`Cob_id`, `Cob_año`,`Cob_mes`) VALUES (NULL, :anio, :mes)";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(":anio", $anio, PDO::PARAM_INT);
        $statement->bindParam(":mes", $mes, PDO::PARAM_STR);
        ejecutar($statement);
        return $statement->rowCount();
    }

    public static function cargarFactura($id)
    {
        $sql = "SELECT * FROM `cob_factura` WHERE Fac_id = :id";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(":id", $id, PDO::PARAM_INT);
        ejecutar($statement);
        return $statement->fetchAll(PDO::FETCH_NUM);
    }

    public static function cargarDetallesFactura($id)
    {
        $sql = "SELECT * FROM `cob_detalle` WHERE Det_factura = :id";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(":id", $id, PDO::PARAM_INT);
        ejecutar($statement);
        return $statement->fetchAll(PDO::FETCH_NUM);
    }

    public static function actualizarFactura($id, $tot, $est)
    {
        $sql = "UPDATE `cob_factura` SET `Fac_estado` = :est, `Fac_total` = :tot WHERE `cob_factura`.`Fac_id` = :id ";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(":id", $id, PDO::PARAM_INT);
        $statement->bindParam(":tot", $tot, PDO::PARAM_INT);
        $statement->bindParam(":est", $est, PDO::PARAM_INT);
        ejecutar($statement);
        return $statement->rowCount();
    }

    public static function eliminarDetallesFactura($id)
    {
        $sql = "DELETE FROM `cob_detalle` WHERE `Det_factura` = :id";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(":id", $id, PDO::PARAM_INT);
        ejecutar($statement);
        return $statement->rowCount();
    }

    public static function eliminarDetalle($id)
    {
        $sql = "DELETE FROM `cob_detalle` WHERE `cob_detalle`.`Det_id` = :id";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(":id", $id, PDO::PARAM_INT);
        ejecutar($statement);
        return $statement->rowCount();
    }

    public static function guardarDetalle($nom, $can, $val, $act, $fac, $est, $tip, $for)
    {
        $sql = "INSERT INTO `cob_detalle` (`Det_id`, `Det_nombre`, `Det_cantidad`, `Det_valor`, `Det_actualizado`, `Det_factura`, `Det_estado`, `Det_tipo`, Det_forma_pago) VALUES (NULL, :nom, :can, :val, :act, :fac, :est, :tip, :for)";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(":nom", $nom, PDO::PARAM_STR);
        $statement->bindParam(":can", $can, PDO::PARAM_INT);
        $statement->bindParam(":val", $val, PDO::PARAM_INT);
        $statement->bindParam(":act", $act, PDO::PARAM_STR);
        $statement->bindParam(":fac", $fac, PDO::PARAM_INT);
        $statement->bindParam(":est", $est, PDO::PARAM_INT);
        $statement->bindParam(":tip", $tip, PDO::PARAM_INT);
        $statement->bindParam(":for", $for, PDO::PARAM_INT);
        ejecutar($statement);
        return $statement->rowCount();
    }

    public static function actualizarDetalle($id, $nom, $can, $val, $act, $est, $tip, $for)
    {
        $sql = "UPDATE
                `cob_detalle`
            SET
                `Det_nombre` = :nom,
                `Det_cantidad` = :can,
                `Det_valor` = :val,
                `Det_actualizado` = :act,
                `Det_estado` = :est,
                `Det_tipo` = :tip,
                `Det_forma_pago` = :for
            WHERE
                `cob_detalle`.`Det_id` = :id";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(":id", $id, PDO::PARAM_INT);
        $statement->bindParam(":nom", $nom, PDO::PARAM_STR);
        $statement->bindParam(":can", $can, PDO::PARAM_INT);
        $statement->bindParam(":val", $val, PDO::PARAM_INT);
        $statement->bindParam(":act", $act, PDO::PARAM_STR);
        $statement->bindParam(":est", $est, PDO::PARAM_INT);
        $statement->bindParam(":tip", $tip, PDO::PARAM_INT);
        $statement->bindParam(":for", $for, PDO::PARAM_INT);
        ejecutar($statement);
        return $statement->rowCount();
    }

    public static function cargarResumen($id, $where)
    {
        $sql = "SELECT SUM(cob_factura.Fac_total) AS 'total', COUNT(*) AS 'cobros', COUNT(case when cob_factura.Fac_estado = 1 then 1 else null end) AS 'pendientes' , COUNT(case when cob_factura.Fac_estado = 2 then 1 else null end) AS 'pagados', COUNT(case when cob_factura.Fac_estado = 3 then 1 else null end) AS 'omitidos', SUM(case when cob_factura.Fac_estado = 2 then cob_factura.Fac_total else 0 end) AS 'total_pag', SUM(case when cob_factura.Fac_estado = 1 then cob_factura.Fac_total else 0 end) AS 'total_pen' FROM `cobros` INNER JOIN cob_factura ON cob_factura.Fac_cobro = Cob_id INNER JOIN jugadores ON jugadores.Jug_id = cob_factura.Fac_jugador WHERE `Cob_id` = :id AND Jug_matriculado = 1 AND $where";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(":id", $id, PDO::PARAM_INT);
        ejecutar($statement);
        return $statement->fetchAll(PDO::FETCH_NUM);
    }

    public static function cargarResumenByMes($id, $anio, $mes, $where)
    {
        $d = $anio . "-" . str_pad($mes, 2, '0', STR_PAD_LEFT) . "-01";
        $sql = "SELECT SUM(cob_factura.Fac_total) AS 'total', COUNT(*) AS 'cobros', COUNT(case when cob_factura.Fac_estado = 1 then 1 else null end) AS 'pendientes' , COUNT(case when cob_factura.Fac_estado = 2 then 1 else null end) AS 'pagados', COUNT(case when cob_factura.Fac_estado = 3 then 1 else null end) AS 'omitidos', SUM(case when cob_factura.Fac_estado = 2 then cob_factura.Fac_total else 0 end) AS 'total_pag', SUM(case when cob_factura.Fac_estado = 1 then cob_factura.Fac_total else 0 end) AS 'total_pen' FROM `cobros` INNER JOIN cob_factura ON cob_factura.Fac_cobro = Cob_id INNER JOIN jugadores ON jugadores.Jug_id = cob_factura.Fac_jugador WHERE `Cob_id` = :id AND MONTH(:d) = MONTH(jugadores.Jug_registro) AND Jug_matriculado = 1 AND $where";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(":id", $id, PDO::PARAM_INT);
        $statement->bindParam(":d", $d, PDO::PARAM_STR);
        ejecutar($statement);
        return $statement->fetchAll(PDO::FETCH_NUM);
    }

    public static function cargarInforme($anio, $mes, $sed)
    {
        $sql = "SELECT
                Tip_nombre,
                SUM(cob_detalle.Det_valor) AS 'total'
            FROM
                `cob_tipo`
            INNER JOIN cob_detalle ON cob_detalle.Det_tipo = Tip_id
            INNER JOIN cob_factura ON cob_factura.Fac_id = Det_factura
            INNER JOIN cobros ON cobros.Cob_id = cob_factura.Fac_cobro
            INNER JOIN jugadores ON jugadores.Jug_id = cob_factura.Fac_jugador";

        if ($sed != "") {
            $sql .= " WHERE
            cobros.Cob_año = :anio AND cobros.Cob_mes = :mes AND jugadores.Jug_sede = :sed";
        } else {
            $sql .= " WHERE
            cobros.Cob_año = :anio AND cobros.Cob_mes = :mes";
        }

        $sql .= " GROUP BY Tip_id";

        // die($sql);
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
