<?php
class FuncionariosModel
{
    public static function cargarFuncionarios()
    {
        $sql = "SELECT `Fun_id`, `Fun_documento`, `Fun_nombres`, `Fun_apellidos`, `Fun_celular`, `Fun_email`, Car_nombre, Are_nombre, Fun_usuario, Fun_foto FROM `funcionarios` INNER JOIN cargos ON `Fun_cargo` = cargos.Car_id INNER JOIN areas ON cargos.Car_area = areas.Are_id WHERE `Fun_id` > 0 AND `Fun_habilitado` = 1 ORDER BY `Fun_id`";
        $statement = Conexion::conectar()->prepare($sql);
        ejecutar($statement);
        return $statement->fetchAll(PDO::FETCH_NUM);
    }

    public static function cargarCargos()
    {
        $sql = "SELECT * FROM cargos";
        $statement = Conexion::conectar()->prepare($sql);
        ejecutar($statement);
        return $statement->fetchAll(PDO::FETCH_NUM);
    }

    public static function guardarFuncionario($doc, $nom, $ape, $fot, $tel, $cel, $ema, $dir, $per, $log, $eps, $car, $usu, $sed)
    {
        $sql = "INSERT INTO `funcionarios`(
            `Fun_id`,
            `Fun_documento`,
            `Fun_nombres`,
            `Fun_apellidos`,
            `Fun_foto`,
            `Fun_telefono`,
            `Fun_celular`,
            `Fun_email`,
            `Fun_direccion`,
            `Fun_perfil`,
            `Fun_logros`,
            `Fun_eps`,
            `Fun_cargo`,
            `Fun_usuario`,
            `Fun_habilitado`,
            `Fun_sedes`
        )
        VALUES(
            NULL,
            :doc,
            :nom,
            :ape,
            :fot,
            :tel,
            :cel,
            :ema,
            :dir,
            :per,
            :log,
            :eps,
            :car,
            :usu,
            '1',
            :sed
        )";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(":doc", $doc, PDO::PARAM_STR);
        $statement->bindParam(":nom", $nom, PDO::PARAM_STR);
        $statement->bindParam(":ape", $ape, PDO::PARAM_STR);
        $statement->bindParam(":fot", $fot, PDO::PARAM_STR);
        $statement->bindParam(":tel", $tel, PDO::PARAM_STR);
        $statement->bindParam(":cel", $cel, PDO::PARAM_STR);
        $statement->bindParam(":dir", $dir, PDO::PARAM_STR);
        $statement->bindParam(":ema", $ema, PDO::PARAM_STR);
        $statement->bindParam(":eps", $eps, PDO::PARAM_INT);
        $statement->bindParam(":car", $car, PDO::PARAM_INT);
        $statement->bindParam(":per", $per, PDO::PARAM_STR);
        $statement->bindParam(":log", $log, PDO::PARAM_STR);
        $statement->bindParam(":usu", $usu, PDO::PARAM_INT);
        $statement->bindParam(":sed", $sed, PDO::PARAM_STR);
        ejecutar($statement);
        return $statement->rowCount();
    }

    public static function buscarFuncionario($id)
    {
        $sql = "SELECT `Fun_id`, `Fun_documento`, `Fun_nombres`, `Fun_apellidos`, `Fun_foto`, `Fun_telefono`, `Fun_celular`, `Fun_direccion`, `Fun_email`, `Fun_cargo`, `Fun_perfil`, `Fun_eps`, `Fun_logros`, usuarios.Usu_acceso, usuarios.Usu_rol, Fun_usuario, Fun_sedes FROM funcionarios INNER JOIN usuarios ON usuarios.Usu_id = `Fun_usuario` WHERE `Fun_id` = :id";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(":id", $id, PDO::PARAM_INT);
        ejecutar($statement);
        return $statement->fetchAll(PDO::FETCH_NUM);
    }

    public static function actualizarFuncionario($id, $doc, $nom, $ape, $url, $tel, $cel, $ema, $dir, $per, $log, $eps, $car, $sed)
    {
        $sql = "UPDATE `funcionarios`
        SET
            `Fun_documento` = :doc,
            `Fun_nombres` = :nom,
            `Fun_apellidos` = :ape,
            `Fun_foto` = :url,
            `Fun_telefono` = :tel,
            `Fun_celular` = :cel,
            `Fun_email` = :ema,
            `Fun_direccion` = :dir,
            `Fun_perfil` = :per,
            `Fun_logros` = :log,
            `Fun_eps` = :eps,
            `Fun_cargo` = :car,
            Fun_sedes = :sed
        WHERE
            `funcionarios`.`Fun_id` = :id";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(":doc", $doc, PDO::PARAM_STR);
        $statement->bindParam(":nom", $nom, PDO::PARAM_STR);
        $statement->bindParam(":ape", $ape, PDO::PARAM_STR);
        $statement->bindParam(":url", $url, PDO::PARAM_STR);
        $statement->bindParam(":tel", $tel, PDO::PARAM_STR);
        $statement->bindParam(":cel", $cel, PDO::PARAM_STR);
        $statement->bindParam(":dir", $dir, PDO::PARAM_STR);
        $statement->bindParam(":ema", $ema, PDO::PARAM_STR);
        $statement->bindParam(":eps", $eps, PDO::PARAM_INT);
        $statement->bindParam(":car", $car, PDO::PARAM_INT);
        $statement->bindParam(":per", $per, PDO::PARAM_STR);
        $statement->bindParam(":log", $log, PDO::PARAM_STR);
        $statement->bindParam(":id", $id, PDO::PARAM_INT);
        $statement->bindParam(":sed", $sed, PDO::PARAM_STR);
        ejecutar($statement);
        return $statement->rowCount();
    }
}
