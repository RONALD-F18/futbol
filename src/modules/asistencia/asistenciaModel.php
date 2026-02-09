<?php
class AsistenciaModel
{
    public static function cargarJugadores($cat, $sed)
    {
        $sql = "SELECT `Jug_id`,`Jug_nombres`,`Jug_apellidos`,`Jug_numero` FROM `jugadores` WHERE `Jug_habilitado` = 1 AND `Jug_categoria` = :cat ";
        if($sed!=""){
            $sql .= " AND Jug_sede = :sed";
        }
        $sql .= " ORDER BY TRIM(Jug_apellidos) ASC";
        
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(':cat', $cat, PDO::PARAM_INT);
        if($sed!=""){$statement->bindParam(':sed', $sed, PDO::PARAM_INT);}
        ejecutar($statement);
        return $statement->fetchAll(PDO::FETCH_NUM);
    }

    public static function verificarAsistencia($cat, $dia, $mes, $anio)
    {
        $sql = "SELECT `Asi_id` FROM `asistencia` WHERE  `Asi_cat` = :cat AND `Asi_dia` = :dia AND `Asi_mes` = :mes AND `Asi_anio` = :anio";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(':cat', $cat, PDO::PARAM_INT);
        $statement->bindParam(':dia', $dia, PDO::PARAM_INT);
        $statement->bindParam(':mes', $mes, PDO::PARAM_INT);
        $statement->bindParam(':anio', $anio, PDO::PARAM_INT);
        ejecutar($statement);
        return $statement->fetchAll();
    }

    public static function guardarAsistencia($cat, $dia, $mes, $anio, $sed)
    {
        $sql = "INSERT INTO `asistencia`(
            `Asi_id`,
            `Asi_cat`,
            `Asi_dia`,
            `Asi_mes`,
            `Asi_anio`,
            `Asi_sede`
        )
        VALUES(NULL, :cat, :dia, :mes, :anio, :sed)";
        $con = Conexion::conectar();
        $statement = $con->prepare($sql);
        $statement->bindParam(':cat', $cat, PDO::PARAM_INT);
        $statement->bindParam(':dia', $dia, PDO::PARAM_INT);
        $statement->bindParam(':mes', $mes, PDO::PARAM_INT);
        $statement->bindParam(':anio', $anio, PDO::PARAM_INT);
        $statement->bindParam(':sed', $sed, PDO::PARAM_INT);
        ejecutar($statement);
        return $con->lastInsertId();
    }

    public static function actualizarAsistencia($asi, $sed)
    {
        $sql = "UPDATE `asistencia` SET `Asi_sede` = :sed WHERE `asistencia`.`Asi_id` = :asi";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(':asi', $asi, PDO::PARAM_INT);
        $statement->bindParam(':sed', $sed, PDO::PARAM_INT);
        ejecutar($statement);
        return $statement->rowCount();
    }

    public static function guardarAsistencias($asi, $jug, $val)
    {
        $sql = "INSERT INTO `asistencias`(
            `Asi_id`,
            `Asi_asistencia`,
            `Asi_jugador`,
            `Asi_valor`
        )
        VALUES(NULL, :asi, :jug, :val)";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(':asi', $asi, PDO::PARAM_INT);
        $statement->bindParam(':jug', $jug, PDO::PARAM_INT);
        $statement->bindParam(':val', $val, PDO::PARAM_INT);
        ejecutar($statement);
        return $statement->rowCount();
    }

    public static function verificarAsistencias($asi, $jug)
    {
        $sql = "SELECT * FROM `asistencias` WHERE `Asi_asistencia` = :asi AND `Asi_jugador` = :jug";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(':asi', $asi, PDO::PARAM_INT);
        $statement->bindParam(':jug', $jug, PDO::PARAM_INT);
        ejecutar($statement);
        return $statement->fetchAll(PDO::FETCH_NUM);
    }

    public static function actualizarAsistencias($asi, $val)
    {
        $sql = "UPDATE `asistencias` SET `Asi_valor` = :val WHERE `asistencias`.`Asi_id` = :asi";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(':asi', $asi, PDO::PARAM_INT);
        $statement->bindParam(':val', $val, PDO::PARAM_INT);
        ejecutar($statement);
        return $statement->rowCount();
    }

    public static function cargarAsistencia($id)
    {
        $sql = "SELECT * FROM asistencia WHERE Asi_id = :id";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(':id', $id, PDO::PARAM_INT);
        ejecutar($statement);
        return $statement->fetchAll(PDO::FETCH_NUM);
    }

    public static function cargarAsistencias($id){
        $sql = "SELECT Asi_id, Asi_jugador, Asi_valor FROM `asistencias` WHERE Asi_asistencia = :id";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(':id', $id, PDO::PARAM_INT);
        ejecutar($statement);
        return $statement->fetchAll(PDO::FETCH_NUM);
    }
}
