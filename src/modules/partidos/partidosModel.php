<?php
class PartidosModel extends Conexion
{
    public static function cargarPartidos($sed)
    {
        $sql = 'SELECT `Par_id`, Par_fecha, Cat_nombre, Tip_nombre, `Par_vs`, `Par_local`, `Par_visitante` FROM `partidos` INNER JOIN categorias ON categorias.Cat_id = Par_categoria INNER JOIN tipoencuentro ON tipoencuentro.Tip_id = Par_caracter ';
        if($sed!=""){
            $sql .= " AND Par_sede = $sed";
        }else{

        }
        $sql .= " ORDER BY Par_fecha DESC";
        $statement = Conexion::conectar()->prepare($sql);
        ejecutar($statement);
        return $statement->fetchAll(PDO::FETCH_NUM);
    }

    public static function guardarPartido($fec, $lug, $hor, $dur, $cat, $vs, $equ, $con, $car, $sis, $jue, $obs, $sed)
    {
        $sql = "INSERT INTO `partidos`( `Par_id`,`Par_fecha`,`Par_lugar`,`Par_hora`,`Par_duracion`,`Par_categoria`,`Par_vs`,`Par_local`,`Par_visitante`,`Par_caracter`,`Par_sistema`,`Par_juez`,`Par_observaciones`, `Par_sede`) VALUES(NULL, :fec, :lug, :hor, :dur, :cat, :vs, :equ, :con, :car, :sis, :jue, :obs, :sed);";
        $conn = Conexion::conectar();
        $statement = $conn->prepare($sql);
        $statement->bindParam(':fec', $fec, PDO::PARAM_STR);
        $statement->bindParam(':lug', $lug, PDO::PARAM_STR);
        $statement->bindParam(':hor', $hor, PDO::PARAM_STR);
        $statement->bindParam(':dur', $dur, PDO::PARAM_INT);
        $statement->bindParam(':cat', $cat, PDO::PARAM_INT);
        $statement->bindParam(':vs', $vs, PDO::PARAM_STR);
        $statement->bindParam(':equ', $equ, PDO::PARAM_INT);
        $statement->bindParam(':con', $con, PDO::PARAM_INT);
        $statement->bindParam(':car', $car, PDO::PARAM_INT);
        $statement->bindParam(':sis', $sis, PDO::PARAM_INT);
        $statement->bindParam(':jue', $jue, PDO::PARAM_STR);
        $statement->bindParam(':obs', $obs, PDO::PARAM_STR);
        $statement->bindParam(':sed', $sed, PDO::PARAM_STR);
        ejecutar($statement);
        return $conn->lastInsertId();
    }

    public static function guardarPartidoJugador($id, $par, $g, $ta, $tr, $jug, $min, $obs, $tit)
    {
        $sql = "INSERT INTO `partidosjugadores`(
            `Par_id`,
            `Par_jugador`,
            `Par_partido`,
            `Par_goles`,
            `Par_amarillas`,
            `Par_rojas`,
            `Par_jugo`, 
            `Par_minutos`, 
            `Par_observaciones`,
            `Par_titular`
        )
        VALUES(NULL, :id, :par, :g, :ta, :tr, :jug, :min, :obs, :tit)";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(':id', $id, PDO::PARAM_INT);
        $statement->bindParam(':par', $par, PDO::PARAM_INT);
        $statement->bindParam(':g', $g, PDO::PARAM_INT);
        $statement->bindParam(':ta', $ta, PDO::PARAM_INT);
        $statement->bindParam(':tr', $tr, PDO::PARAM_INT);
        $statement->bindParam(':jug', $jug, PDO::PARAM_INT);
        $statement->bindParam(':min', $min, PDO::PARAM_INT);
        $statement->bindParam(':obs', $obs, PDO::PARAM_STR);
        $statement->bindParam(':tit', $tit, PDO::PARAM_INT);
        ejecutar($statement);
        return $statement->rowCount();
    }

    public static function verificarPartidoJugador($par, $jug)
    {
        $sql = "SELECT * FROM `partidosjugadores` WHERE `Par_jugador` = :jug AND `Par_partido` = :par";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(':par', $par, PDO::PARAM_INT);
        $statement->bindParam(':jug', $jug, PDO::PARAM_INT);
        ejecutar($statement);
        return $statement->fetchAll(PDO::FETCH_NUM);
    }

    public static function buscarPartido($id)
    {
        $sql = "SELECT * FROM `partidos` WHERE `Par_id` = :id";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(':id', $id, PDO::PARAM_INT);
        ejecutar($statement);
        return $statement->fetchAll(PDO::FETCH_NUM);
    }

    public static function buscarListaJugadores($id, $tit)
    {
        $sql = "SELECT * FROM `partidosjugadores` WHERE `Par_partido` = :id AND `Par_titular` = :tit";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(':id', $id, PDO::PARAM_INT);
        $statement->bindParam(':tit', $tit, PDO::PARAM_INT);
        ejecutar($statement);
        return $statement->fetchAll(PDO::FETCH_NUM);
    }

    public static function actualizarPartido($id, $fec, $lug, $hor, $dur, $cat, $vs, $equ, $vis, $car, $sis, $jue, $obs, $sed)
    {
        $sql = "UPDATE
                `partidos`
            SET
                `Par_fecha` = :fec,
                `Par_lugar` = :lug,
                `Par_hora` = :hor,
                `Par_duracion` = :dur,
                `Par_categoria` = :cat,
                `Par_vs` = :vs,
                `Par_local` = :equ,
                `Par_visitante` = :vis,
                `Par_caracter` = :car,
                `Par_sistema` = :sis,
                `Par_juez` = :jue,
                `Par_observaciones` = :obs,
                `Par_sede` = :sed
            WHERE
                `partidos`.`Par_id` = :id";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(':id', $id, PDO::PARAM_INT);
        $statement->bindParam(':fec', $fec, PDO::PARAM_STR);
        $statement->bindParam(':lug', $lug, PDO::PARAM_STR);
        $statement->bindParam(':hor', $hor, PDO::PARAM_STR);
        $statement->bindParam(':dur', $dur, PDO::PARAM_INT);
        $statement->bindParam(':cat', $cat, PDO::PARAM_INT);
        $statement->bindParam(':vs', $vs, PDO::PARAM_STR);
        $statement->bindParam(':equ', $equ, PDO::PARAM_INT);
        $statement->bindParam(':vis', $vis, PDO::PARAM_INT);
        $statement->bindParam(':car', $car, PDO::PARAM_INT);
        $statement->bindParam(':sis', $sis, PDO::PARAM_INT);
        $statement->bindParam(':jue', $jue, PDO::PARAM_STR);
        $statement->bindParam(':obs', $obs, PDO::PARAM_STR);
        $statement->bindParam(':sed', $sed, PDO::PARAM_STR);
        ejecutar($statement);
        return $statement->rowCount();
    }

    public static function actualizarPartidoJugador($id, $g, $ta, $tr, $jug, $min, $obs, $tit)
    {
        $sql = "UPDATE
        `partidosjugadores`
        SET
            `Par_goles` = :g,
            `Par_amarillas` = :ta,
            `Par_rojas` = :tr,
            `Par_jugo` = :jug,
            `Par_minutos` = :min,
            `Par_observaciones` = :obs,
            `Par_titular` = :tit
        WHERE
            `partidosjugadores`.`Par_id` = :id";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(':id', $id, PDO::PARAM_INT);
        $statement->bindParam(':g', $g, PDO::PARAM_INT);
        $statement->bindParam(':ta', $ta, PDO::PARAM_INT);
        $statement->bindParam(':tr', $tr, PDO::PARAM_INT);
        $statement->bindParam(':jug', $jug, PDO::PARAM_INT);
        $statement->bindParam(':min', $min, PDO::PARAM_INT);
        $statement->bindParam(':obs', $obs, PDO::PARAM_STR);
        $statement->bindParam(':tit', $tit, PDO::PARAM_INT);
        ejecutar($statement);
        return $statement->rowCount();
    }

    public static function eliminarPartidoJugador($id)
    {
        $sql = "DELETE FROM `partidosjugadores` WHERE `Par_partido` = :id";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(':id', $id, PDO::PARAM_INT);
        ejecutar($statement);
        return $statement->rowCount();
    }

    public static function eliminarPartido($id)
    {
        $sql = "DELETE FROM `partidos` WHERE `Par_id` = :id";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(':id', $id, PDO::PARAM_INT);
        ejecutar($statement);
        return $statement->rowCount();
    }

    public static function eliminarJugadorPartido($jug, $par){
        $sql = "DELETE FROM `partidosjugadores` WHERE `Par_jugador` = :jug AND `Par_partido` = :par";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(':jug', $jug, PDO::PARAM_INT);
        $statement->bindParam(':par', $par, PDO::PARAM_INT);
        ejecutar($statement);
        return $statement->rowCount();
    }
}
