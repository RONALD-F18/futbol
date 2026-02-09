<?php
class JugadoresModel extends Conexion
{

    public static function cargarJugadores(){
        $sql = "SELECT Jug_id, Jug_documento, Jug_nombres, Jug_apellidos, Gen_tag, TIMESTAMPDIFF(YEAR,Jug_fecnac,CURDATE()) AS Jug_edad, Jug_telefono, Jor_tag, Eps_nombre, Cat_nombre, Pos_tag, Per_nombre, Jug_acudiente, Jug_matriculado, Jug_numero, Jug_sede FROM jugadores INNER JOIN genero ON genero.Gen_id = Jug_genero INNER JOIN jornadas ON jornadas.Jor_id = Jug_jornada INNER JOIN eps ON eps.Eps_id = Jug_eps INNER JOIN categorias ON categorias.Cat_id = Jug_categoria INNER JOIN posiciones ON posiciones.Pos_id = Jug_posicion INNER JOIN perfil ON perfil.Per_id = Jug_perfil WHERE Jug_habilitado = 1";
        $statement = Conexion::conectar()->prepare($sql);
        ejecutar($statement);
        return $statement->fetchAll(PDO::FETCH_NUM);
    }

    public static function buscarJugador($id){
        $sql = "SELECT `Jug_id`, `Jug_tipdoc`, `Jug_documento`, `Jug_nombres`, `Jug_apellidos`, `Jug_foto`, `Jug_genero`, `Jug_fecnac`, `Jug_email`, `Jug_direccion`, `Jug_telefono`, `Jug_rh`, `Jug_peso`, `Jug_altura`, `Jug_talla`, `Jug_colegio`, `Jug_grado`, `Jug_joresc`, `Jug_categoria`, `Jug_posicion`, `Jug_perfil`, `Jug_club`, `Jug_eps`, `Jug_estado`, `Jug_jornada`, `Jug_entrenador`, `Jug_acudiente`, `Jug_clasificacion`, `Jug_matriculado`, `Acu_id`, `Acu_nom1`, `Acu_ape1`, `Acu_tel1`, `Acu_ema1`, `Acu_par1`, `Acu_nac1`, `Acu_emp1`, `Acu_pro1`, `Acu_nom2`, `Acu_ape2`, `Acu_tel2`, `Acu_ema2`, `Acu_par2`, `Acu_nac2`, `Acu_emp2`, `Acu_pro2`, `Jug_numero`, Jug_registro, Jug_sede  FROM jugadores INNER JOIN acudientes ON Jug_acudiente = acudientes.Acu_id WHERE Jug_id = :id";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(":id", $id, PDO::PARAM_INT);
        ejecutar($statement);
        return $statement->fetchAll(PDO::FETCH_NUM);
    }

    public static function cargarCategorias(){
        $sql = "SELECT * FROM categorias";
        $statement = Conexion::conectar()->prepare($sql);
        ejecutar($statement);
        return $statement->fetchAll(PDO::FETCH_NUM);
    }

    public static function cargarPosiciones(){
        $sql = "SELECT * FROM jug_posicion";
        $statement = Conexion::conectar()->prepare($sql);
        ejecutar($statement);
        return $statement->fetchAll(PDO::FETCH_NUM);
    }

    public static function cargarEps(){
        $sql = "SELECT * FROM jug_eps ORDER BY Eps_nombre";
        $statement = Conexion::conectar()->prepare($sql);
        ejecutar($statement);
        return $statement->fetchAll(PDO::FETCH_NUM);
    }

    public static function cargarListaEntrenadores(){
        $sql = "SELECT Fun_id, Fun_nombres, Fun_apellidos, Car_nombre FROM funcionarios INNER JOIN cargos ON Fun_cargo = cargos.Car_id INNER JOIN areas ON cargos.Car_area = areas.Are_id WHERE Fun_habilitado = 1 AND areas.Are_id = 2";
        $statement = Conexion::conectar()->prepare($sql);
        ejecutar($statement);
        return $statement->fetchAll(PDO::FETCH_NUM);
    }

    public static function cargarListaCompletaEntrenadores(){
        $sql = "SELECT `Fun_id`, `Fun_nombres`, `Fun_apellidos`, Car_nombre FROM funcionarios INNER JOIN cargos ON Fun_cargo = cargos.Car_id INNER JOIN areas ON cargos.Car_area = areas.Are_id WHERE areas.Are_id = 2";
        $statement = Conexion::conectar()->prepare($sql);
        ejecutar($statement);
        return $statement->fetchAll(PDO::FETCH_NUM);
    }
    
    public static function cargarParentesco(){
        $sql = "SELECT * FROM acu_parentesco";
        $statement = Conexion::conectar()->prepare($sql);
        ejecutar($statement);
        return $statement->fetchAll(PDO::FETCH_NUM);
    }

    public static function guardarJugador($tdo, $doc, $nom, $ape, $fot, $gen, $nac, $ema, $dir, $tel, $rh, $pes, $alt, $tal, $col, $gra, $jorEsc, $cat, $pos, $num, $per, $clu, $eps, $est, $jor, $ent, $cla, $gru, $ing, $acu, $sed){
        $sql = "INSERT INTO `jugadores` 
        (`Jug_id`, `Jug_tipdoc`, `Jug_documento`, `Jug_nombres`,  `Jug_apellidos`, `Jug_foto`, `Jug_genero`, `Jug_fecnac`, `Jug_email`, `Jug_direccion`, `Jug_telefono`, `Jug_rh`, `Jug_peso`, `Jug_altura`, `Jug_talla`, `Jug_colegio`, `Jug_grado`, `Jug_joresc`, `Jug_categoria`, `Jug_posicion`, `Jug_numero`, `Jug_perfil`, `Jug_club`, `Jug_eps`, `Jug_estado`, `Jug_jornada`, `Jug_entrenador`, `Jug_acudiente`, Jug_clasificacion, Jug_matriculado, `Jug_registro`, Jug_sede) VALUES 
        (NULL, :tdo, :doc, :nom, :ape, :fot, :gen, :nac, :ema, :dir, :tel, :rh, :pes, :alt, :tal, :col, :gra, :jorEsc, :cat, :pos, :num, :per, :clu, :eps, :est, :jor, :ent, :acu, :cla, :gru, :ing, :sed)";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(":tdo", $tdo, PDO::PARAM_STR);
        $statement->bindParam(":doc", $doc, PDO::PARAM_STR);
        $statement->bindParam(":nom", $nom, PDO::PARAM_STR);
        $statement->bindParam(":ape", $ape, PDO::PARAM_STR);
        $statement->bindParam(":fot", $fot, PDO::PARAM_STR);
        $statement->bindParam(":gen", $gen, PDO::PARAM_STR);
        $statement->bindParam(":nac", $nac, PDO::PARAM_STR);
        $statement->bindParam(":ema", $ema, PDO::PARAM_STR);
        $statement->bindParam(":dir", $dir, PDO::PARAM_STR);
        $statement->bindParam(":tel", $tel, PDO::PARAM_STR);
        $statement->bindParam(":rh", $rh, PDO::PARAM_STR);
        $statement->bindParam(":pes", $pes, PDO::PARAM_INT);
        $statement->bindParam(":alt", $alt, PDO::PARAM_STR);
        $statement->bindParam(":tal", $tal, PDO::PARAM_STR);
        $statement->bindParam(":col", $col, PDO::PARAM_STR);
        $statement->bindParam(":gra", $gra, PDO::PARAM_INT);
        $statement->bindParam(":jorEsc", $jorEsc, PDO::PARAM_STR);
        $statement->bindParam(":cat", $cat, PDO::PARAM_INT);
        $statement->bindParam(":pos", $pos, PDO::PARAM_INT);
        $statement->bindParam(":num", $num, PDO::PARAM_INT);
        $statement->bindParam(":per", $per, PDO::PARAM_STR);
        $statement->bindParam(":clu", $clu, PDO::PARAM_STR);
        $statement->bindParam(":eps", $eps, PDO::PARAM_INT); 
        $statement->bindParam(":est", $est, PDO::PARAM_STR);
        $statement->bindParam(":jor", $jor, PDO::PARAM_STR);
        $statement->bindParam(":ent", $ent, PDO::PARAM_INT);
        $statement->bindParam(":acu", $acu, PDO::PARAM_INT);
        $statement->bindParam(":cla", $cla, PDO::PARAM_INT);
        $statement->bindParam(":gru", $gru, PDO::PARAM_INT);
        $statement->bindParam(":ing", $ing, PDO::PARAM_STR);
        $statement->bindParam(":sed", $sed, PDO::PARAM_STR);
        ejecutar($statement);
        return $statement->rowCount();
    }

    public static function actualizarJugador($id, $tdo, $doc, $nom, $ape, $fot, $gen, $nac, $ema, $dir, $tel, $rh, $pes, $alt, $tal, $col, $gra, $jorEsc, $cat, $pos, $num, $per, $clu, $eps, $est, $jor, $ent, $cla, $gru, $ing, $sed){
        $sql = "UPDATE `jugadores` SET 
        `Jug_tipdoc` = :tdo,
        `Jug_documento` = :doc, 
        `Jug_nombres` = :nom,
        `Jug_apellidos` = :ape,
        `Jug_foto` = :fot,
        `Jug_genero` = :gen,
        `Jug_fecnac` = :nac,
        `Jug_email` = :ema,
        `Jug_direccion` = :dir,
        `Jug_telefono` = :tel,
        `Jug_rh` = :rh,
        `Jug_peso` = :pes,
        `Jug_altura` = :alt,
        `Jug_talla` = :tal,
        `Jug_colegio` = :col,
        `Jug_grado` = :gra,
        `Jug_joresc` = :jes,
        `Jug_categoria` = :cat,
        `Jug_posicion` = :pos,
        `Jug_numero` = :num,
        `Jug_perfil` = :per,
        `Jug_club` = :clu,
        `Jug_eps` = :eps,
        `Jug_estado` = :est,
        `Jug_jornada` = :jor,
        `Jug_entrenador` = :ent,
        `Jug_clasificacion` = :cla,
        `Jug_matriculado` = :gru,
        `Jug_registro` = :ing,
        Jug_sede = :sed
        WHERE `jugadores`.`Jug_id` = :id ";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(":id", $id, PDO::PARAM_STR);
        $statement->bindParam(":tdo", $tdo, PDO::PARAM_STR);
        $statement->bindParam(":doc", $doc, PDO::PARAM_STR);
        $statement->bindParam(":nom", $nom, PDO::PARAM_STR);
        $statement->bindParam(":ape", $ape, PDO::PARAM_STR);
        $statement->bindParam(":fot", $fot, PDO::PARAM_STR);
        $statement->bindParam(":gen", $gen, PDO::PARAM_STR);
        $statement->bindParam(":nac", $nac, PDO::PARAM_STR);
        $statement->bindParam(":ema", $ema, PDO::PARAM_STR);
        $statement->bindParam(":dir", $dir, PDO::PARAM_STR);
        $statement->bindParam(":tel", $tel, PDO::PARAM_STR);
        $statement->bindParam(":rh", $rh, PDO::PARAM_STR);
        $statement->bindParam(":pes", $pes, PDO::PARAM_STR);
        $statement->bindParam(":alt", $alt, PDO::PARAM_STR);
        $statement->bindParam(":tal", $tal, PDO::PARAM_STR);
        $statement->bindParam(":col", $col, PDO::PARAM_STR);
        $statement->bindParam(":gra", $gra, PDO::PARAM_STR);
        $statement->bindParam(":jes", $jorEsc, PDO::PARAM_STR);
        $statement->bindParam(":cat", $cat, PDO::PARAM_INT);
        $statement->bindParam(":pos", $pos, PDO::PARAM_INT);
        $statement->bindParam(":num", $num, PDO::PARAM_INT);
        $statement->bindParam(":per", $per, PDO::PARAM_STR);
        $statement->bindParam(":clu", $clu, PDO::PARAM_STR);
        $statement->bindParam(":eps", $eps, PDO::PARAM_INT); 
        $statement->bindParam(":est", $est, PDO::PARAM_STR);
        $statement->bindParam(":jor", $jor, PDO::PARAM_STR);
        $statement->bindParam(":ent", $ent, PDO::PARAM_INT);
        $statement->bindParam(":cla", $cla, PDO::PARAM_INT);
        $statement->bindParam(":gru", $gru, PDO::PARAM_INT);
        $statement->bindParam(":ing", $ing, PDO::PARAM_STR);
        $statement->bindParam(":sed", $sed, PDO::PARAM_STR);
        ejecutar($statement);
        return $statement->rowCount();

    }

    public static function guardarAcudiente($a1_nom, $a1_ape, $a1_tel, $a1_cor, $a1_par, $a1_nac, $a1_emp, $a1_pro, $a2_nom, $a2_ape, $a2_tel, $a2_cor, $a2_par, $a2_nac, $a2_emp, $a2_pro){
        $sql = "INSERT INTO `acudientes` (`Acu_id`, `Acu_nom1`, `Acu_ape1`, `Acu_tel1`, `Acu_ema1`, `Acu_par1`, `Acu_nac1`, `Acu_emp1`, `Acu_pro1`, `Acu_nom2`, `Acu_ape2`, `Acu_tel2`, `Acu_ema2`, `Acu_par2`, `Acu_nac2`, `Acu_emp2`, `Acu_pro2`) 
        VALUES (NULL, :a1_nom, :a1_ape, :a1_tel, :a1_cor, :a1_par, :a1_nac, :a1_emp, :a1_pro, :a2_nom, :a2_ape, :a2_tel, :a2_cor, :a2_par, :a2_nac, :a2_emp, :a2_pro)";
        $con = Conexion::conectar();
        $statement = $con->prepare($sql);
        $statement->bindParam(":a1_nom", $a1_nom, PDO::PARAM_STR);
        $statement->bindParam(":a1_ape", $a1_ape, PDO::PARAM_STR);
        $statement->bindParam(":a1_tel", $a1_tel, PDO::PARAM_STR);
        $statement->bindParam(":a1_cor", $a1_cor, PDO::PARAM_STR);
        $statement->bindParam(":a1_par", $a1_par, PDO::PARAM_INT);
        $statement->bindParam(":a1_nac", $a1_nac, PDO::PARAM_STR);
        $statement->bindParam(":a1_emp", $a1_emp, PDO::PARAM_STR);
        $statement->bindParam(":a1_pro", $a1_pro, PDO::PARAM_STR);
        $statement->bindParam(":a2_nom", $a2_nom, PDO::PARAM_STR);
        $statement->bindParam(":a2_ape", $a2_ape, PDO::PARAM_STR);
        $statement->bindParam(":a2_tel", $a2_tel, PDO::PARAM_STR);
        $statement->bindParam(":a2_cor", $a2_cor, PDO::PARAM_STR);
        $statement->bindParam(":a2_par", $a2_par, PDO::PARAM_INT);
        $statement->bindParam(":a2_nac", $a2_nac, PDO::PARAM_STR);
        $statement->bindParam(":a2_emp", $a2_emp, PDO::PARAM_STR);
        $statement->bindParam(":a2_pro", $a2_pro, PDO::PARAM_STR);
        ejecutar($statement);
        return $con->lastInsertId();   
    }

    public static function actualizarAcudiente($id, $a1_nom, $a1_ape, $a1_tel, $a1_cor, $a1_par, $a1_nac, $a1_emp, $a1_pro, $a2_nom, $a2_ape, $a2_tel, $a2_cor, $a2_par, $a2_nac, $a2_emp, $a2_pro){
        $sql = "UPDATE `acudientes` SET
        `Acu_nom1` = :a1_nom,
        `Acu_ape1` = :a1_ape,
        `Acu_tel1` = :a1_tel,
        `Acu_ema1` = :a1_cor,
        `Acu_par1` = :a1_par,
        `Acu_nac1` = :a1_nac,
        `Acu_emp1` = :a1_emp,
        `Acu_pro1` = :a1_pro,
        `Acu_nom2` = :a2_nom,
        `Acu_ape2` = :a2_ape,
        `Acu_tel2` = :a2_tel,
        `Acu_ema2` = :a2_cor,
        `Acu_par2` = :a2_par,
        `Acu_nac2` = :a2_nac,
        `Acu_emp2` = :a2_emp,
        `Acu_pro2` = :a2_pro
        WHERE `acudientes`.`Acu_id` = :id";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(":id", $id, PDO::PARAM_INT);
        $statement->bindParam(":a1_nom", $a1_nom, PDO::PARAM_STR);
        $statement->bindParam(":a1_ape", $a1_ape, PDO::PARAM_STR);
        $statement->bindParam(":a1_tel", $a1_tel, PDO::PARAM_STR);
        $statement->bindParam(":a1_cor", $a1_cor, PDO::PARAM_STR);
        $statement->bindParam(":a1_par", $a1_par);
        $statement->bindParam(":a1_nac", $a1_nac, PDO::PARAM_STR);
        $statement->bindParam(":a1_emp", $a1_emp, PDO::PARAM_STR);
        $statement->bindParam(":a1_pro", $a1_pro, PDO::PARAM_STR);
        $statement->bindParam(":a2_nom", $a2_nom, PDO::PARAM_STR);
        $statement->bindParam(":a2_ape", $a2_ape, PDO::PARAM_STR);
        $statement->bindParam(":a2_tel", $a2_tel, PDO::PARAM_STR);
        $statement->bindParam(":a2_cor", $a2_cor, PDO::PARAM_STR);
        $statement->bindParam(":a2_par", $a2_par);
        $statement->bindParam(":a2_nac", $a2_nac, PDO::PARAM_STR);
        $statement->bindParam(":a2_emp", $a2_emp, PDO::PARAM_STR);
        $statement->bindParam(":a2_pro", $a2_pro, PDO::PARAM_STR);
        ejecutar($statement);
        return $statement->rowCount();
    }

    public static function eliminarJugador($id){
        $sql = "DELETE FROM `jugadores` WHERE `jugadores`.`Jug_id` = :id";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(":id", $id, PDO::PARAM_INT);
        ejecutar($statement);
        return $statement->rowCount();
    }

    public static function eliminarAcudiente($id){
        $sql = "DELETE FROM `acudientes` WHERE `acudientes`.`Acu_id` = :id";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(":id", $id, PDO::PARAM_INT);
        ejecutar($statement);
        return $statement->rowCount();
    }

    public static function cambiarEstadoJugador($id, $est){
        $sql = "UPDATE `jugadores` SET `Jug_habilitado` = :est WHERE `jugadores`.`Jug_id` = :id";  
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(":id", $id, PDO::PARAM_INT);
        $statement->bindParam(":est", $est, PDO::PARAM_INT);
        ejecutar($statement);
        return $statement->rowCount();
    }

    public static function guardarEPS($nom){
        $sql = "INSERT INTO `eps` (`Eps_id`, `Eps_nombre`) VALUES (NULL, :nom)";
        $con = Conexion::conectar();
        $statement = $con->prepare($sql);
        $statement->bindParam(":nom", $nom, PDO::PARAM_STR);
        ejecutar($statement);
        return $con->lastInsertId();   
    }
}
