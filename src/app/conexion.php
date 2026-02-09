<?php
class Conexion
{
    public static function conectar()
    {
        $link = null;
        try {
            $link = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
            $link->exec("SET CHARACTER set utf8");
            $link->exec("SET NAMES UTF-8");
            $link->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); //Catch all errors on exceptions
        } catch (PDOException $e) {
            if (APP_DEBUG) {
                echo "Error de conexion: " . $e->getMessage();
            } else {
                echo "Error al conectar con el servidor";
            }
            die();
        } finally {
            return $link;
        }
    }
}

function ejecutar($statement)
{
    try {
        if (!$statement->execute()) {
            if (APP_DEBUG) {
                echo ("Error SQL: " . $statement->errorInfo()[2]);
                $_SESSION['debug'] = "Error SQL: " . $statement->errorInfo()[2];
                die();
            } else {
                echo "error";
            }
        } else {
            return $statement;
        }
    } catch (Exception $e) {
        if (APP_DEBUG) {
            echo "Error de parametros: " . $e->getMessage();
            $_SESSION['debug'] = "Error de parametros: " . $e->getMessage();
            die();
        } else {
            echo "error";
        }
    }
}
