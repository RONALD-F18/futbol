<?php
class ListModel extends Conexion {
    public static function lista($sql) {
        $statement = Conexion::conectar()->prepare($sql);
        ejecutar($statement);
        return $statement->fetchAll(PDO::FETCH_NUM);
    }

    public static function getRol($id){
        $sql = "SELECT Usu_rol FROM funcionarios INNER JOIN usuarios ON usuarios.Usu_id = Fun_usuario WHERE Fun_id = $id";
        $statement = Conexion::conectar()->prepare($sql);
        ejecutar($statement);
        return $statement->fetchAll(PDO::FETCH_NUM);
    }

    public static function getSedes($id){
        $sql = "SELECT * FROM funcionarios WHERE Fun_id = $id";
        $statement = Conexion::conectar()->prepare($sql);
        ejecutar($statement);
        return $statement->fetchAll(PDO::FETCH_NUM);
    }
}
