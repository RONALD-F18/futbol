<?php
class EntrenamientosModel extends Conexion
{
    public static function cargarInformesByEntrenador($id, $sed)
    {
        $sql = "SELECT Ent_id, Cat_nombre, Ent_ficha, Ent_ciclo, Ent_periodo, Ent_fecha, Ent_semana, Ent_objetivo, Ent_estado FROM `entrenamientos` INNER JOIN categorias ON categorias.Cat_id = Ent_categoria WHERE Ent_formador = :id ";
        if($sed!=""){
            $sql .= " AND Ent_sede = $sed";
        }
        $sql .= " ORDER BY Ent_fecha DESC";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(":id", $id, PDO::PARAM_INT);
        ejecutar($statement);
        return $statement->fetchAll(PDO::FETCH_NUM);
    }

    public static function cargarInforme($id)
    {
        $sql = "SELECT funcionarios.Fun_nombres, funcionarios.Fun_apellidos, categorias.Cat_nombre, Ent_semana, Ent_fecha, Ent_ficha, Ent_ciclo, Ent_periodo, Ent_observaciones, Ent_materiales, Cat_id, Ent_objetivo, Ent_estado, Ent_archivo, Ent_archivo2 FROM `entrenamientos` INNER JOIN funcionarios ON funcionarios.Fun_id = Ent_formador INNER JOIN categorias ON categorias.Cat_id = Ent_categoria WHERE Ent_id = :id LIMIT 1";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(":id", $id, PDO::PARAM_INT);
        ejecutar($statement);
        return $statement->fetchAll(PDO::FETCH_NUM);
    }

    public static function cargarComponentesInforme($id)
    {
        $sql = "SELECT Com_tipo, Com_descripcion, Com_tiempo, Com_porcentaje, Com_url, Com_id FROM `ent_componentes` WHERE Com_entrenamiento = :id";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(":id", $id, PDO::PARAM_INT);
        ejecutar($statement);
        return $statement->fetchAll(PDO::FETCH_NUM);
    }

    public static function guardarInforme($ent, $cat, $fic, $cic, $per, $fec, $sem, $obs, $mat, $obj, $est, $url, $url2)
    {
        $sql = "INSERT INTO `entrenamientos`(
            `Ent_id`,
            `Ent_formador`,
            `Ent_categoria`,
            `Ent_ficha`,
            `Ent_ciclo`,
            `Ent_periodo`,
            `Ent_fecha`,
            `Ent_semana`,
            `Ent_observaciones`,
            `Ent_materiales`,
            `Ent_objetivo`,
            `Ent_archivo`,
            `Ent_archivo2`,
            `Ent_estado`
            
        )
        VALUES(NULL, :ent, :cat, :fic, :cic, :per, :fec, :sem, :obs, :mat, :obj, :url, :url2, :est)";
        $con = Conexion::conectar();
        $statement = $con->prepare($sql);
        $statement->bindParam(":ent", $ent, PDO::PARAM_INT);
        $statement->bindParam(":cat", $cat, PDO::PARAM_STR);
        $statement->bindParam(":fic", $fic, PDO::PARAM_STR);
        $statement->bindParam(":cic", $cic, PDO::PARAM_STR);
        $statement->bindParam(":per", $per, PDO::PARAM_STR);
        $statement->bindParam(":fec", $fec, PDO::PARAM_STR);
        $statement->bindParam(":sem", $sem, PDO::PARAM_STR);
        $statement->bindParam(":obs", $obs, PDO::PARAM_STR);
        $statement->bindParam(":mat", $mat, PDO::PARAM_STR);
        $statement->bindParam(":obj", $obj, PDO::PARAM_STR);
        $statement->bindParam(":url", $url, PDO::PARAM_STR);
        $statement->bindParam(":url2", $url2, PDO::PARAM_STR);
        $statement->bindParam(":est", $est, PDO::PARAM_INT);
        ejecutar($statement);
        return $con->lastInsertId();
    }

    public static function guardarComponente($ent, $nom, $des, $tie, $por, $url)
    {
        $sql = "INSERT INTO `ent_componentes`(
            `Com_id`,
            `Com_tipo`,
            `Com_descripcion`,
            `Com_tiempo`,
            `Com_porcentaje`,
            `Com_url`,
            `Com_entrenamiento`
        )
        VALUES(NULL, :nom, :des , :tie, :por, :url, :ent)";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(":ent", $ent, PDO::PARAM_INT);
        $statement->bindParam(":nom", $nom, PDO::PARAM_STR);
        $statement->bindParam(":des", $des, PDO::PARAM_STR);
        $statement->bindParam(":tie", $tie, PDO::PARAM_INT);
        $statement->bindParam(":por", $por, PDO::PARAM_INT);
        $statement->bindParam(":url", $url, PDO::PARAM_STR);
        ejecutar($statement);
        return $statement->rowCount();
    }

    public static function actualizarInforme($id, $cat, $fic, $cic, $per, $fec, $sem, $obs, $mat, $obj, $url, $url2)
    {

        $sql1 = "UPDATE
            `entrenamientos`
        SET
            `Ent_categoria` = :cat,
            `Ent_ficha` = :fic,
            `Ent_ciclo` = :cic,
            `Ent_periodo` = :per,
            `Ent_fecha` = :fec,
            `Ent_semana` = :sem,
            `Ent_observaciones` = :obs,
            `Ent_materiales` = :mat,
            `Ent_objetivo` = :obj,
            `Ent_archivo` = :url

        WHERE
            `entrenamientos`.`Ent_id` = :id";
        $sql3 = "UPDATE
            `entrenamientos`
        SET
            `Ent_categoria` = :cat,
            `Ent_ficha` = :fic,
            `Ent_ciclo` = :cic,
            `Ent_periodo` = :per,
            `Ent_fecha` = :fec,
            `Ent_semana` = :sem,
            `Ent_observaciones` = :obs,
            `Ent_materiales` = :mat,
            `Ent_objetivo` = :obj,
            `Ent_archivo2` = :url2

        WHERE
            `entrenamientos`.`Ent_id` = :id";
        $sql4 = "UPDATE
            `entrenamientos`
        SET
            `Ent_categoria` = :cat,
            `Ent_ficha` = :fic,
            `Ent_ciclo` = :cic,
            `Ent_periodo` = :per,
            `Ent_fecha` = :fec,
            `Ent_semana` = :sem,
            `Ent_observaciones` = :obs,
            `Ent_materiales` = :mat,
            `Ent_objetivo` = :obj,
            `Ent_archivo` = :url,
            `Ent_archivo2` = :url2

        WHERE
            `entrenamientos`.`Ent_id` = :id";
        $sql2 = "UPDATE
            `entrenamientos`
        SET
            `Ent_categoria` = :cat,
            `Ent_ficha` = :fic,
            `Ent_ciclo` = :cic,
            `Ent_periodo` = :per,
            `Ent_fecha` = :fec,
            `Ent_semana` = :sem,
            `Ent_observaciones` = :obs,
            `Ent_materiales` = :mat,
            `Ent_objetivo` = :obj

        WHERE
            `entrenamientos`.`Ent_id` = :id";

        if ($url == '' && $url2 == '') {
            $statement = Conexion::conectar()->prepare($sql2);
        } else if ($url != '' && $url2 == '') {
            $statement = Conexion::conectar()->prepare($sql1);
        } else if ($url == '' && $url2 != '') {
            $statement = Conexion::conectar()->prepare($sql3);
        } else if ($url != '' && $url2 != '') {
            $statement = Conexion::conectar()->prepare($sql4);
        }

        $statement->bindParam(":id", $id, PDO::PARAM_INT);
        $statement->bindParam(":cat", $cat, PDO::PARAM_STR);
        $statement->bindParam(":fic", $fic, PDO::PARAM_STR);
        $statement->bindParam(":cic", $cic, PDO::PARAM_STR);
        $statement->bindParam(":per", $per, PDO::PARAM_STR);
        $statement->bindParam(":fec", $fec, PDO::PARAM_STR);
        $statement->bindParam(":sem", $sem, PDO::PARAM_STR);
        $statement->bindParam(":obs", $obs, PDO::PARAM_STR);
        $statement->bindParam(":mat", $mat, PDO::PARAM_STR);
        $statement->bindParam(":obj", $obj, PDO::PARAM_STR);
        if ($url == '' && $url2 == '') {
            // nothing
        } else if ($url != '' && $url2 == '') {
            $statement->bindParam(":url", $url, PDO::PARAM_STR);
        } else if ($url == '' && $url2 != '') {
            $statement->bindParam(":url2", $url2, PDO::PARAM_STR);
        } else if ($url != '' && $url2 != '') {
            $statement->bindParam(":url", $url, PDO::PARAM_STR);
            $statement->bindParam(":url2", $url2, PDO::PARAM_STR);
        }
        ejecutar($statement);
        return $statement->rowCount();
    }

    public static function actualizarComponentes($id, $des, $tie, $por, $url)
    {
        $sql = "UPDATE
            `ent_componentes`
        SET
            `Com_descripcion` = :des,
            `Com_tiempo` = :tie,
            `Com_porcentaje` = :por,
            `Com_url` = :url
        WHERE
            `ent_componentes`.`Com_id` = :id";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(":id", $id, PDO::PARAM_INT);
        $statement->bindParam(":des", $des, PDO::PARAM_STR);
        $statement->bindParam(":tie", $tie, PDO::PARAM_INT);
        $statement->bindParam(":por", $por, PDO::PARAM_INT);
        $statement->bindParam(":url", $url, PDO::PARAM_STR);
        ejecutar($statement);
        return $statement->rowCount();
    }

    public static function eliminarInforme($id)
    {
        $sql = "DELETE FROM `entrenamientos` WHERE `entrenamientos`.`Ent_id` = :id";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(":id", $id, PDO::PARAM_INT);
        ejecutar($statement);
        return $statement->rowCount();
    }

    public static function eliminarComponentesByInforme($id)
    {
        $sql = "DELETE FROM `ent_componentes` WHERE `Com_entrenamiento` = :id";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(":id", $id, PDO::PARAM_INT);
        ejecutar($statement);
        return $statement->rowCount();
    }

    public static function cambiarEstadoInforme($id, $est)
    {
        $sql = "UPDATE `entrenamientos` SET `Ent_estado` = :est WHERE `entrenamientos`.`Ent_id` = :id";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(":id", $id, PDO::PARAM_INT);
        $statement->bindParam(":est", $est, PDO::PARAM_INT);
        ejecutar($statement);
        return $statement->rowCount();
    }
}
