<?php
class GlobalModel
{
    public static function verificarDependencia($tab, $com, $id)
    {
        $sql = "SELECT $com FROM $tab WHERE $com = :id";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(":id", $id, PDO::PARAM_INT);
        ejecutar($statement);
        return $statement->rowCount();
    }

    public static function asignarIndefinido($tab, $com, $id)
    {
        $sql = "UPDATE $tab SET $com = 0 WHERE $com = :id";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(":id", $id, PDO::PARAM_INT);
        ejecutar($statement);
        return $statement->rowCount();
    }

    public static function desabilitarRegistro($tab, $cam, $com, $id)
    {
        $sql = "UPDATE $tab SET $cam = 0 WHERE $com = :id";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(":id", $id, PDO::PARAM_INT);
        ejecutar($statement);
        return $statement->rowCount();
    }

    public static function eliminarRegistro($tab, $cam, $id)
    {
        $sql = "DELETE FROM $tab WHERE $cam = $id";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(":id", $id, PDO::PARAM_INT);
        ejecutar($statement);
        return $statement->rowCount();
    }

    public static function getDatabaseSize()
    {
        $sql = "SELECT table_schema 'DB', Round(Sum(data_length + index_length) / 1024 / 1024, 1) 'MB' FROM information_schema.tables WHERE TABLE_SCHEMA = 'futbolcloud' GROUP BY table_schema";
    }
}
