<?php
class EvaluacionesModel extends Conexion
{
    public static function cargarEvaluaciones($sed)
    {
        $sql = "SELECT `Eva_id`, Jug_documento, Jug_nombres, Jug_apellidos, Eva_fecha, Per_nombre, Sed_nombre FROM evaluacion INNER JOIN jugadores ON jugadores.Jug_id = Eva_jugador INNER JOIN periodos ON periodos.Per_id = Eva_periodo INNER JOIN sedes ON sedes.Sed_id = Eva_sede";
        if($sed!=""){
            $sql .= " WHERE Eva_sede_global = $sed";
        }
        $sql .= "  ORDER BY Eva_id";
        $statement = Conexion::conectar()->prepare($sql);
        ejecutar($statement);
        return $statement->fetchAll(PDO::FETCH_NUM);
    }

    public static function cargarJugadores()
    {
        $sql = "SELECT Jug_id, Jug_documento, Jug_nombres, Jug_apellidos, Jug_genero FROM `jugadores` ORDER BY Jug_nombres";
        $statement = Conexion::conectar()->prepare($sql);
        ejecutar($statement);
        return $statement->fetchAll(PDO::FETCH_NUM);
    }

    public static function buscarEvaluacion($id)
    {
        $sql = "SELECT * FROM evaluacion WHERE Eva_id = :id";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(':id', $id, PDO::PARAM_INT);
        ejecutar($statement);
        return $statement->fetchAll(PDO::FETCH_NUM);
    }

    public static function guardarEvaluacion($jug, $ent, $per, $fec, $mod, $sed, $obj, $e11, $e12, $e13, $e21, $e22, $e23, $e31, $e32, $e33, $e41, $e42, $e43, $e51, $e52, $e53, $e61, $e62, $e63, $tal1, $tal2, $pes1, $pes2, $imc1, $imc2, $tes1, $tes2, $rec, $obs, $pue, $url, $url2, $sedGlo)
    {
        $sql = "INSERT INTO `evaluacion`(
            `Eva_id`,
            `Eva_jugador`,
            `Eva_formador`,
            `Eva_periodo`,
            `Eva_modulo`,
            `Eva_fecha`,
            `Eva_objetivo`,
            `Eva_sede`,
            `Eva_cognitivo1`,
            `Eva_cognitivo2`,
            `Eva_cognitivo3`,
            `Eva_condicional1`,
            `Eva_condicional2`,
            `Eva_condicional3`,
            `Eva_coordinativo1`,
            `Eva_coordinativo2`,
            `Eva_coordinativo3`,
            `Eva_emocional1`,
            `Eva_emocional2`,
            `Eva_emocional3`,
            `Eva_socioafectivo1`,
            `Eva_socioafectivo2`,
            `Eva_socioafectivo3`,
            `Eva_complementario1`,
            `Eva_complementario2`,
            `Eva_complementario3`,
            `Eva_talla1`,
            `Eva_talla2`,
            `Eva_peso1`,
            `Eva_peso2`,
            `Eva_imc1`,
            `Eva_imc2`,
            `Eva_test1`,
            `Eva_test2`,
            `Eva_recomendacion`,
            `Eva_observarciones`,
            `Eva_puesto`,
            `Eva_file1`,
            `Eva_file2`,
            `Eva_sede_global`
        )
        VALUES(
            NULL,
            :jug,
            :ent,
            :per,
            :mod,
            :fec,
            :obj,
            :sed,
            :e11,
            :e12,
            :e13,
            :e21,
            :e22,
            :e23,
            :e31,
            :e32,
            :e33,
            :e41,
            :e42,
            :e43,
            :e51,
            :e52,
            :e53,
            :e61,
            :e62,
            :e63,
            :tal1,
            :tal2,
            :pes1,
            :pes2,
            :imc1,
            :imc2,
            :tes1,
            :tes2,
            :rec,
            :obs,
            :pue,
            :fil1,
            :fil2,
            :sedGlo
        )";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(':jug', $jug, PDO::PARAM_INT);
        $statement->bindParam(':ent', $ent, PDO::PARAM_INT);
        $statement->bindParam(':per', $per, PDO::PARAM_INT);
        $statement->bindParam(':fec', $fec, PDO::PARAM_STR);
        $statement->bindParam(':mod', $mod, PDO::PARAM_INT);
        $statement->bindParam(':sed', $sed, PDO::PARAM_INT);
        $statement->bindParam(':obj', $obj, PDO::PARAM_STR);
        $statement->bindParam(':e11', $e11, PDO::PARAM_STR);
        $statement->bindParam(':e12', $e12, PDO::PARAM_INT);
        $statement->bindParam(':e13', $e13, PDO::PARAM_STR);
        $statement->bindParam(':e21', $e21, PDO::PARAM_STR);
        $statement->bindParam(':e22', $e22, PDO::PARAM_INT);
        $statement->bindParam(':e23', $e23, PDO::PARAM_STR);
        $statement->bindParam(':e31', $e31, PDO::PARAM_STR);
        $statement->bindParam(':e32', $e32, PDO::PARAM_INT);
        $statement->bindParam(':e33', $e33, PDO::PARAM_STR);
        $statement->bindParam(':e41', $e41, PDO::PARAM_STR);
        $statement->bindParam(':e42', $e42, PDO::PARAM_INT);
        $statement->bindParam(':e43', $e43, PDO::PARAM_STR);
        $statement->bindParam(':e51', $e51, PDO::PARAM_STR);
        $statement->bindParam(':e52', $e52, PDO::PARAM_INT);
        $statement->bindParam(':e53', $e53, PDO::PARAM_STR);
        $statement->bindParam(':e61', $e61, PDO::PARAM_STR);
        $statement->bindParam(':e62', $e62, PDO::PARAM_INT);
        $statement->bindParam(':e63', $e63, PDO::PARAM_STR);
        $statement->bindParam(':tal1', $tal1, PDO::PARAM_STR);
        $statement->bindParam(':tal2', $tal2, PDO::PARAM_STR);
        $statement->bindParam(':pes1', $pes1, PDO::PARAM_STR);
        $statement->bindParam(':pes2', $pes2, PDO::PARAM_STR);
        $statement->bindParam(':imc1', $imc1, PDO::PARAM_STR);
        $statement->bindParam(':imc2', $imc2, PDO::PARAM_STR);
        $statement->bindParam(':tes1', $tes1, PDO::PARAM_STR);
        $statement->bindParam(':tes2', $tes2, PDO::PARAM_STR);
        $statement->bindParam(':rec', $rec, PDO::PARAM_STR);
        $statement->bindParam(':obs', $obs, PDO::PARAM_STR);
        $statement->bindParam(':pue', $pue, PDO::PARAM_INT);
        $statement->bindParam(':fil1', $url, PDO::PARAM_STR);
        $statement->bindParam(':fil2', $url2, PDO::PARAM_STR);
        $statement->bindParam(':sedGlo', $sedGlo, PDO::PARAM_STR);
        ejecutar($statement);
        return $statement->rowCount();
    }

    public static function actualizarEvaluacion($id, $jug, $ent, $per, $fec, $mod, $sed, $obj, $e11, $e12, $e13, $e21, $e22, $e23, $e31, $e32, $e33, $e41, $e42, $e43, $e51, $e52, $e53, $e61, $e62, $e63, $tal1, $tal2, $pes1, $pes2, $imc1, $imc2, $tes1, $tes2, $rec, $obs, $pue, $url, $url2, $sedGlo)
    {
        $sql1 = "UPDATE
        `evaluacion`
        SET
            `Eva_jugador` = :jug,
            `Eva_formador` = :ent,
            `Eva_periodo` = :per,
            `Eva_modulo` = :mod,
            `Eva_fecha` = :fec,
            `Eva_objetivo` = :obj,
            `Eva_sede` = :sed,
            `Eva_cognitivo1` = :e11,
            `Eva_cognitivo2` = :e12,
            `Eva_cognitivo3` = :e13,
            `Eva_condicional1` = :e21,
            `Eva_condicional2` = :e22,
            `Eva_condicional3` = :e23,
            `Eva_coordinativo1` = :e31,
            `Eva_coordinativo2` = :e32,
            `Eva_coordinativo3` = :e33,
            `Eva_emocional1` = :e41,
            `Eva_emocional2` = :e42,
            `Eva_emocional3` = :e43,
            `Eva_socioafectivo1` = :e51,
            `Eva_socioafectivo2` = :e52,
            `Eva_socioafectivo3` = :e53,
            `Eva_complementario1` = :e61,
            `Eva_complementario2` = :e62,
            `Eva_complementario3` = :e63,
            `Eva_talla1` = :tal1,
            `Eva_talla2` = :tal2,
            `Eva_peso1` = :pes1,
            `Eva_peso2` = :pes2,
            `Eva_imc1` = :imc1,
            `Eva_imc2` = :imc2,
            `Eva_test1` = :tes1,
            `Eva_test2` = :tes2,
            `Eva_recomendacion` = :rec,
            `Eva_observarciones` = :obs,
            `Eva_puesto` = :pue,
            `Eva_file1` = :url,
            `Eva_sede_global` = :sedGlo        
        WHERE
            `evaluacion`.`Eva_id` = :id";

        $sql3 = "UPDATE
        `evaluacion`
        SET
            `Eva_jugador` = :jug,
            `Eva_formador` = :ent,
            `Eva_periodo` = :per,
            `Eva_modulo` = :mod,
            `Eva_fecha` = :fec,
            `Eva_objetivo` = :obj,
            `Eva_sede` = :sed,
            `Eva_cognitivo1` = :e11,
            `Eva_cognitivo2` = :e12,
            `Eva_cognitivo3` = :e13,
            `Eva_condicional1` = :e21,
            `Eva_condicional2` = :e22,
            `Eva_condicional3` = :e23,
            `Eva_coordinativo1` = :e31,
            `Eva_coordinativo2` = :e32,
            `Eva_coordinativo3` = :e33,
            `Eva_emocional1` = :e41,
            `Eva_emocional2` = :e42,
            `Eva_emocional3` = :e43,
            `Eva_socioafectivo1` = :e51,
            `Eva_socioafectivo2` = :e52,
            `Eva_socioafectivo3` = :e53,
            `Eva_complementario1` = :e61,
            `Eva_complementario2` = :e62,
            `Eva_complementario3` = :e63,
            `Eva_talla1` = :tal1,
            `Eva_talla2` = :tal2,
            `Eva_peso1` = :pes1,
            `Eva_peso2` = :pes2,
            `Eva_imc1` = :imc1,
            `Eva_imc2` = :imc2,
            `Eva_test1` = :tes1,
            `Eva_test2` = :tes2,
            `Eva_recomendacion` = :rec,
            `Eva_observarciones` = :obs,
            `Eva_puesto` = :pue,
            `Eva_file2` = :url2,
            `Eva_sede_global` = :sedGlo    
        WHERE
            `evaluacion`.`Eva_id` = :id";

        $sql4 = "UPDATE
        `evaluacion`
        SET
            `Eva_jugador` = :jug,
            `Eva_formador` = :ent,
            `Eva_periodo` = :per,
            `Eva_modulo` = :mod,
            `Eva_fecha` = :fec,
            `Eva_objetivo` = :obj,
            `Eva_sede` = :sed,
            `Eva_cognitivo1` = :e11,
            `Eva_cognitivo2` = :e12,
            `Eva_cognitivo3` = :e13,
            `Eva_condicional1` = :e21,
            `Eva_condicional2` = :e22,
            `Eva_condicional3` = :e23,
            `Eva_coordinativo1` = :e31,
            `Eva_coordinativo2` = :e32,
            `Eva_coordinativo3` = :e33,
            `Eva_emocional1` = :e41,
            `Eva_emocional2` = :e42,
            `Eva_emocional3` = :e43,
            `Eva_socioafectivo1` = :e51,
            `Eva_socioafectivo2` = :e52,
            `Eva_socioafectivo3` = :e53,
            `Eva_complementario1` = :e61,
            `Eva_complementario2` = :e62,
            `Eva_complementario3` = :e63,
            `Eva_talla1` = :tal1,
            `Eva_talla2` = :tal2,
            `Eva_peso1` = :pes1,
            `Eva_peso2` = :pes2,
            `Eva_imc1` = :imc1,
            `Eva_imc2` = :imc2,
            `Eva_test1` = :tes1,
            `Eva_test2` = :tes2,
            `Eva_recomendacion` = :rec,
            `Eva_observarciones` = :obs,
            `Eva_puesto` = :pue,
            `Eva_file1` = :url,            
            `Eva_file2` = :url2 ,
            `Eva_sede_global` = :sedGlo            
        WHERE
            `evaluacion`.`Eva_id` = :id";

        $sql2 = "UPDATE
        `evaluacion`
        SET
            `Eva_jugador` = :jug,
            `Eva_formador` = :ent,
            `Eva_periodo` = :per,
            `Eva_modulo` = :mod,
            `Eva_fecha` = :fec,
            `Eva_objetivo` = :obj,
            `Eva_sede` = :sed,
            `Eva_cognitivo1` = :e11,
            `Eva_cognitivo2` = :e12,
            `Eva_cognitivo3` = :e13,
            `Eva_condicional1` = :e21,
            `Eva_condicional2` = :e22,
            `Eva_condicional3` = :e23,
            `Eva_coordinativo1` = :e31,
            `Eva_coordinativo2` = :e32,
            `Eva_coordinativo3` = :e33,
            `Eva_emocional1` = :e41,
            `Eva_emocional2` = :e42,
            `Eva_emocional3` = :e43,
            `Eva_socioafectivo1` = :e51,
            `Eva_socioafectivo2` = :e52,
            `Eva_socioafectivo3` = :e53,
            `Eva_complementario1` = :e61,
            `Eva_complementario2` = :e62,
            `Eva_complementario3` = :e63,
            `Eva_talla1` = :tal1,
            `Eva_talla2` = :tal2,
            `Eva_peso1` = :pes1,
            `Eva_peso2` = :pes2,
            `Eva_imc1` = :imc1,
            `Eva_imc2` = :imc2,
            `Eva_test1` = :tes1,
            `Eva_test2` = :tes2,
            `Eva_recomendacion` = :rec,
            `Eva_observarciones` = :obs,
            `Eva_puesto` = :pue,
            `Eva_sede_global` = :sedGlo           
        WHERE
            `evaluacion`.`Eva_id` = :id";

        if ($url == '' && $url2 == '') {
            $statement = Conexion::conectar()->prepare($sql2);
        } else if ($url != '' && $url2 == '') {
            $statement = Conexion::conectar()->prepare($sql1);
        } else if ($url == '' && $url2 != '') {
            $statement = Conexion::conectar()->prepare($sql3);
        } else if ($url != '' && $url2 != '') {
            $statement = Conexion::conectar()->prepare($sql4);
        }

        $statement->bindParam(':id', $id, PDO::PARAM_INT);
        $statement->bindParam(':jug', $jug, PDO::PARAM_INT);
        $statement->bindParam(':ent', $ent, PDO::PARAM_INT);
        $statement->bindParam(':per', $per, PDO::PARAM_INT);
        $statement->bindParam(':fec', $fec, PDO::PARAM_STR);
        $statement->bindParam(':mod', $mod, PDO::PARAM_INT);
        $statement->bindParam(':sed', $sed, PDO::PARAM_INT);
        $statement->bindParam(':obj', $obj, PDO::PARAM_STR);
        $statement->bindParam(':e11', $e11, PDO::PARAM_STR);
        $statement->bindParam(':e12', $e12, PDO::PARAM_INT);
        $statement->bindParam(':e13', $e13, PDO::PARAM_STR);
        $statement->bindParam(':e21', $e21, PDO::PARAM_STR);
        $statement->bindParam(':e22', $e22, PDO::PARAM_INT);
        $statement->bindParam(':e23', $e23, PDO::PARAM_STR);
        $statement->bindParam(':e31', $e31, PDO::PARAM_STR);
        $statement->bindParam(':e32', $e32, PDO::PARAM_INT);
        $statement->bindParam(':e33', $e33, PDO::PARAM_STR);
        $statement->bindParam(':e41', $e41, PDO::PARAM_STR);
        $statement->bindParam(':e42', $e42, PDO::PARAM_INT);
        $statement->bindParam(':e43', $e43, PDO::PARAM_STR);
        $statement->bindParam(':e51', $e51, PDO::PARAM_STR);
        $statement->bindParam(':e52', $e52, PDO::PARAM_INT);
        $statement->bindParam(':e53', $e53, PDO::PARAM_STR);
        $statement->bindParam(':e61', $e61, PDO::PARAM_STR);
        $statement->bindParam(':e62', $e62, PDO::PARAM_INT);
        $statement->bindParam(':e63', $e63, PDO::PARAM_STR);
        $statement->bindParam(':tal1', $tal1, PDO::PARAM_STR);
        $statement->bindParam(':tal2', $tal2, PDO::PARAM_STR);
        $statement->bindParam(':pes1', $pes1, PDO::PARAM_STR);
        $statement->bindParam(':pes2', $pes2, PDO::PARAM_STR);
        $statement->bindParam(':imc1', $imc1, PDO::PARAM_STR);
        $statement->bindParam(':imc2', $imc2, PDO::PARAM_STR);
        $statement->bindParam(':tes1', $tes1, PDO::PARAM_STR);
        $statement->bindParam(':tes2', $tes2, PDO::PARAM_STR);
        $statement->bindParam(':rec', $rec, PDO::PARAM_STR);
        $statement->bindParam(':obs', $obs, PDO::PARAM_STR);
        $statement->bindParam(':pue', $pue, PDO::PARAM_INT);
        $statement->bindParam(':sedGlo', $sedGlo, PDO::PARAM_INT);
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

    public static function eliminarEvaluacion($id)
    {
        $sql = "DELETE FROM `evaluacion` WHERE `evaluacion`.`Eva_id` = :id";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(':id', $id, PDO::PARAM_INT);
        ejecutar($statement);
        return $statement->rowCount();
    }

    public static function eliminarArchivo1($id)
    {
        $sql = "UPDATE `evaluacion` SET `Eva_file1` = '' WHERE `evaluacion`.`Eva_id` = :id";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(':id', $id, PDO::PARAM_INT);
        ejecutar($statement);
        return $statement->rowCount();
    }

    public static function eliminarArchivo2($id)
    {
        $sql = "UPDATE `evaluacion` SET `Eva_file2` = '' WHERE `evaluacion`.`Eva_id` = :id";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(':id', $id, PDO::PARAM_INT);
        ejecutar($statement);
        return $statement->rowCount();
    }

    public static function guardarTest($eva, $for, $jug, $cat, $fec, $parq, $pes, $eda, $tal, $imc, $pesi, $cla, $tom1, $tom2, $med, $fcr, $fcm, $equ_t1, $equ_t2, $vel1_t1, $vel1_t2, $vel2_t1, $vel2_t2,  $agi_t1, $agi_t2, $fue_t1, $res1_niv, $res1_seg, $res2_ppm1, $res2_ppm2,  $res2_calc, $d2_equ, $d2_vel_t1, $d2_vel_t2, $d2_fle_t1,  $d2_fle_t2,  $d2_fue1_t1, $d2_fue1_t2, $d2_fue2_t1, $d2_fue2_t2, $d2_res1_t1, $d2_res1_t2, $d2_res2_t1, $d2_res2_t2, $d2_res3_t1, $d2_res3_t2,  $d2_res4_t1, $d2_res4_t2, $d2_ana_t1, $d2_ana_t2, $d2_aer)
    {
        $sql = "
        INSERT INTO `test`(
            `Tes_id`,
            `Tes_evaluacion`,
            `Tes_jugador`,
            `Tes_categoria`,
            `Tes_formador`,
            `Tes_fecha`,
            `Tes_parq`,
            `Tes_peso`,
            `Tes_edad`,
            `Tes_talla`,
            `Tes_imc`,
            `Tes_pesoideal`,
            `Tes_clasificacion`,
            `Tes_toma1`,
            `Tes_toma2`,
            `Tes_media`,
            `Tes_fcr`,
            `Tes_fcm`,
            `Tes_equilibrio_t1`,
            `Tes_equilibrio_t2`,
            `Tes_velocidad1_t1`,
            `Tes_velocidad1_t2`,
            `Tes_velocidad2_t1`,
            `Tes_velocidad2_t2`,
            `Tes_agilidad_t1`,
            `Tes_agilidad_t2`,
            `Tes_fuerza_t1`,
            `Tes_resistencia1_nivel`,
            `Tes_resistencia1_seg`,
            `Tes_resistencia2_ppm1`,
            `Tes_resistencia2_ppm2`,
            `Tes_resistencia2_calc`,
            `Tes2_equilibrio`,
            `Tes2_velocidad_t1`,
            `Tes2_velocidad_t2`,
            `Tes2_flexibilidad_t1`,
            `Tes2_flexibilidad_t2`,
            `Tes2_fuerza1_t1`,
            `Tes2_fuerza1_t2`,
            `Tes2_fuerza2_t1`,
            `Tes2_fuerza2_t2`,
            `Tes2_resistencia1_t1`,
            `Tes2_resistencia1_t2`,
            `Tes2_resistencia2_t1`,
            `Tes2_resistencia2_t2`,
            `Tes2_resistencia3_t1`,
            `Tes2_resistencia3_t2`,
            `Tes2_resistencia4_t1`,
            `Tes2_resistencia4_t2`,
            `Tes2_anaerobica_t1`,
            `Tes2_anaerobica_t2`,
            `Tes2_aerobica`
        )
        VALUES(
            NULL,
            :eva,
            :jug,
            :cat,
            :for,
            :fec,
            :parq,
            :pes,
            :eda,
            :tal,
            :imc,
            :pesi,
            :cla,
            :tom1,
            :tom2,
            :med,
            :fcr,
            :fcm,
            :equ_t1,
            :equ_t2,
            :vel1_t1,
            :vel1_t2,
            :vel2_t1,
            :vel2_t2,
            :agi_t1,         
            :agi_t2,         
            :fue_t1,         
            :res1_niv,           
            :res1_seg,           
            :res2_ppm1,            
            :res2_ppm2,            
            :res2_calc,            
            :d2_equ,         
            :d2_vel_t1,            
            :d2_vel_t2,            
            :d2_fle_t1,            
            :d2_fle_t2,            
            :d2_fue1_t1,
            :d2_fue1_t2,
            :d2_fue2_t1,
            :d2_fue2_t2,
            :d2_res1_t1,
            :d2_res1_t2,
            :d2_res2_t1,
            :d2_res2_t2,
            :d2_res3_t1,
            :d2_res3_t2,
            :d2_res4_t1,
            :d2_res4_t2,
            :d2_ana_t1,            
            :d2_ana_t2,            
            :d2_aer
        )";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(':eva', $eva, PDO::PARAM_INT);
        $statement->bindParam(':jug', $jug, PDO::PARAM_INT);
        $statement->bindParam(':for', $for, PDO::PARAM_INT);
        $statement->bindParam(':cat', $cat, PDO::PARAM_INT);
        $statement->bindParam(':fec', $fec, PDO::PARAM_STR);
        $statement->bindParam(':parq', $parq, PDO::PARAM_INT);
        $statement->bindParam(':pes', $pes, PDO::PARAM_STR);
        $statement->bindParam(':eda', $eda, PDO::PARAM_INT);
        $statement->bindParam(':tal', $tal, PDO::PARAM_STR);
        $statement->bindParam(':imc', $imc, PDO::PARAM_STR);
        $statement->bindParam(':pesi', $pesi, PDO::PARAM_STR);
        $statement->bindParam(':cla', $cla, PDO::PARAM_STR);
        $statement->bindParam(':tom1', $tom1, PDO::PARAM_STR);
        $statement->bindParam(':tom2', $tom2, PDO::PARAM_STR);
        $statement->bindParam(':med', $med, PDO::PARAM_STR);
        $statement->bindParam(':fcr', $fcr, PDO::PARAM_STR);
        $statement->bindParam(':fcm', $fcm, PDO::PARAM_STR);
        $statement->bindParam(':equ_t1', $equ_t1, PDO::PARAM_STR);
        $statement->bindParam(':equ_t2', $equ_t2, PDO::PARAM_STR);
        $statement->bindParam(':vel1_t1', $vel1_t1, PDO::PARAM_STR);
        $statement->bindParam(':vel1_t2', $vel1_t2, PDO::PARAM_STR);
        $statement->bindParam(':vel2_t1', $vel2_t1, PDO::PARAM_STR);
        $statement->bindParam(':vel2_t2', $vel2_t2, PDO::PARAM_STR);
        $statement->bindParam(':agi_t1', $agi_t1, PDO::PARAM_STR);
        $statement->bindParam(':agi_t2', $agi_t2, PDO::PARAM_STR);
        $statement->bindParam(':fue_t1', $fue_t1, PDO::PARAM_STR);
        $statement->bindParam(':res1_niv', $res1_niv, PDO::PARAM_STR);
        $statement->bindParam(':res1_seg', $res1_seg, PDO::PARAM_STR);
        $statement->bindParam(':res2_ppm1', $res2_ppm1, PDO::PARAM_STR);
        $statement->bindParam(':res2_ppm2', $res2_ppm2, PDO::PARAM_STR);
        $statement->bindParam(':res2_calc', $res2_calc, PDO::PARAM_STR);
        $statement->bindParam(':d2_equ', $d2_equ, PDO::PARAM_STR);
        $statement->bindParam(':d2_vel_t1', $d2_vel_t1, PDO::PARAM_STR);
        $statement->bindParam(':d2_vel_t2', $d2_vel_t2, PDO::PARAM_STR);
        $statement->bindParam(':d2_fle_t1', $d2_fle_t1, PDO::PARAM_STR);
        $statement->bindParam(':d2_fle_t2', $d2_fle_t2, PDO::PARAM_STR);
        $statement->bindParam(':d2_fue1_t1', $d2_fue1_t1, PDO::PARAM_STR);
        $statement->bindParam(':d2_fue1_t2', $d2_fue1_t2, PDO::PARAM_STR);
        $statement->bindParam(':d2_fue2_t1', $d2_fue2_t1, PDO::PARAM_STR);
        $statement->bindParam(':d2_fue2_t2', $d2_fue2_t2, PDO::PARAM_STR);
        $statement->bindParam(':d2_res1_t1', $d2_res1_t1, PDO::PARAM_STR);
        $statement->bindParam(':d2_res1_t2', $d2_res1_t2, PDO::PARAM_STR);
        $statement->bindParam(':d2_res2_t1', $d2_res2_t1, PDO::PARAM_STR);
        $statement->bindParam(':d2_res2_t2', $d2_res2_t2, PDO::PARAM_STR);
        $statement->bindParam(':d2_res3_t1', $d2_res3_t1, PDO::PARAM_STR);
        $statement->bindParam(':d2_res3_t2', $d2_res3_t2, PDO::PARAM_STR);
        $statement->bindParam(':d2_res4_t1', $d2_res4_t1, PDO::PARAM_STR);
        $statement->bindParam(':d2_res4_t2', $d2_res4_t2, PDO::PARAM_STR);
        $statement->bindParam(':d2_ana_t1', $d2_ana_t1, PDO::PARAM_STR);
        $statement->bindParam(':d2_ana_t2', $d2_ana_t2, PDO::PARAM_STR);
        $statement->bindParam(':d2_aer', $d2_aer, PDO::PARAM_STR);
        ejecutar($statement);
        return $statement->rowCount();
    }

    public static function cargarTest($id){
        $sql = "SELECT Tes_id, Tes_fecha FROM `test` WHERE Tes_evaluacion = :id";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(':id', $id, PDO::PARAM_INT);
        ejecutar($statement);
        return $statement->fetchAll(PDO::FETCH_NUM);
    }

    public static function buscarTest($id){
        $sql = "SELECT * FROM `test` WHERE Tes_id = :id";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(':id', $id, PDO::PARAM_INT);
        ejecutar($statement);
        return $statement->fetchAll(PDO::FETCH_NUM);
    }

    public static function actualizarTest($id, $eva, $for, $jug, $cat, $fec, $parq, $pes, $eda, $tal, $imc, $pesi, $cla, $tom1, $tom2, $med, $fcr, $fcm, $equ_t1, $equ_t2, $vel1_t1, $vel1_t2, $vel2_t1, $vel2_t2,  $agi_t1, $agi_t2, $fue_t1, $res1_niv, $res1_seg, $res2_ppm1, $res2_ppm2,  $res2_calc, $d2_equ, $d2_vel_t1, $d2_vel_t2, $d2_fle_t1,  $d2_fle_t2,  $d2_fue1_t1, $d2_fue1_t2, $d2_fue2_t1, $d2_fue2_t2, $d2_res1_t1, $d2_res1_t2, $d2_res2_t1, $d2_res2_t2, $d2_res3_t1, $d2_res3_t2,  $d2_res4_t1, $d2_res4_t2, $d2_ana_t1, $d2_ana_t2, $d2_aer){
        $sql = "
        UPDATE
            `test`
        SET
            `Tes_evaluacion` = :eva,
            `Tes_jugador` = :jug,
            `Tes_categoria` = :cat,
            `Tes_formador` = :for,
            `Tes_fecha` = :fec,
            `Tes_parq` = :parq,
            `Tes_peso` = :pes,
            `Tes_edad` = :eda,
            `Tes_talla` = :tal,
            `Tes_imc` = :imc,
            `Tes_pesoideal` = :pesi,
            `Tes_clasificacion` = :cla,
            `Tes_toma1` = :tom1,
            `Tes_toma2` = :tom2,
            `Tes_media` = :med,
            `Tes_fcr` = :fcr,
            `Tes_fcm` = :fcm,
            `Tes_equilibrio_t1` = :equ_t1,
            `Tes_equilibrio_t2` = :equ_t2,
            `Tes_velocidad1_t1` = :vel1_t1,
            `Tes_velocidad1_t2` = :vel1_t2,
            `Tes_velocidad2_t1` = :vel2_t1,
            `Tes_velocidad2_t2` = :vel2_t2,
            `Tes_agilidad_t1` = :agi_t1,
            `Tes_agilidad_t2` = :agi_t2,
            `Tes_fuerza_t1` = :fue_t1,
            `Tes_resistencia1_nivel` = :res1_niv,
            `Tes_resistencia1_seg` = :res1_seg,
            `Tes_resistencia2_ppm1` = :res2_ppm1,
            `Tes_resistencia2_ppm2` = :res2_ppm2,
            `Tes_resistencia2_calc` = :res2_calc,
            `Tes2_equilibrio` = :d2_equ,
            `Tes2_velocidad_t1` = :d2_vel_t1,
            `Tes2_velocidad_t2` = :d2_vel_t2,
            `Tes2_flexibilidad_t1` = :d2_fle_t1,
            `Tes2_flexibilidad_t2` = :d2_fle_t2,
            `Tes2_fuerza1_t1` = :d2_fue1_t1,
            `Tes2_fuerza1_t2` = :d2_fue1_t2,
            `Tes2_fuerza2_t1` = :d2_fue2_t1,
            `Tes2_fuerza2_t2` = :d2_fue2_t2,
            `Tes2_resistencia1_t1` = :d2_res1_t1,
            `Tes2_resistencia1_t2` = :d2_res1_t2,
            `Tes2_resistencia2_t1` = :d2_res2_t1,
            `Tes2_resistencia2_t2` = :d2_res2_t2,
            `Tes2_resistencia3_t1` = :d2_res3_t1,
            `Tes2_resistencia3_t2` = :d2_res3_t2,
            `Tes2_resistencia4_t1` = :d2_res4_t1,
            `Tes2_resistencia4_t2` = :d2_res4_t2,
            `Tes2_anaerobica_t1` = :d2_ana_t1,
            `Tes2_anaerobica_t2` = :d2_ana_t2,
            `Tes2_aerobica` = :d2_aer
        WHERE
            `test`.`Tes_id` = :id";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(':id', $id, PDO::PARAM_INT);
        $statement->bindParam(':eva', $eva, PDO::PARAM_INT);
        $statement->bindParam(':jug', $jug, PDO::PARAM_INT);
        $statement->bindParam(':for', $for, PDO::PARAM_INT);
        $statement->bindParam(':cat', $cat, PDO::PARAM_INT);
        $statement->bindParam(':fec', $fec, PDO::PARAM_STR);
        $statement->bindParam(':parq', $parq, PDO::PARAM_INT);
        $statement->bindParam(':pes', $pes, PDO::PARAM_STR);
        $statement->bindParam(':eda', $eda, PDO::PARAM_INT);
        $statement->bindParam(':tal', $tal, PDO::PARAM_STR);
        $statement->bindParam(':imc', $imc, PDO::PARAM_STR);
        $statement->bindParam(':pesi', $pesi, PDO::PARAM_STR);
        $statement->bindParam(':cla', $cla, PDO::PARAM_STR);
        $statement->bindParam(':tom1', $tom1, PDO::PARAM_STR);
        $statement->bindParam(':tom2', $tom2, PDO::PARAM_STR);
        $statement->bindParam(':med', $med, PDO::PARAM_STR);
        $statement->bindParam(':fcr', $fcr, PDO::PARAM_STR);
        $statement->bindParam(':fcm', $fcm, PDO::PARAM_STR);
        $statement->bindParam(':equ_t1', $equ_t1, PDO::PARAM_STR);
        $statement->bindParam(':equ_t2', $equ_t2, PDO::PARAM_STR);
        $statement->bindParam(':vel1_t1', $vel1_t1, PDO::PARAM_STR);
        $statement->bindParam(':vel1_t2', $vel1_t2, PDO::PARAM_STR);
        $statement->bindParam(':vel2_t1', $vel2_t1, PDO::PARAM_STR);
        $statement->bindParam(':vel2_t2', $vel2_t2, PDO::PARAM_STR);
        $statement->bindParam(':agi_t1', $agi_t1, PDO::PARAM_STR);
        $statement->bindParam(':agi_t2', $agi_t2, PDO::PARAM_STR);
        $statement->bindParam(':fue_t1', $fue_t1, PDO::PARAM_STR);
        $statement->bindParam(':res1_niv', $res1_niv, PDO::PARAM_STR);
        $statement->bindParam(':res1_seg', $res1_seg, PDO::PARAM_STR);
        $statement->bindParam(':res2_ppm1', $res2_ppm1, PDO::PARAM_STR);
        $statement->bindParam(':res2_ppm2', $res2_ppm2, PDO::PARAM_STR);
        $statement->bindParam(':res2_calc', $res2_calc, PDO::PARAM_STR);
        $statement->bindParam(':d2_equ', $d2_equ, PDO::PARAM_STR);
        $statement->bindParam(':d2_vel_t1', $d2_vel_t1, PDO::PARAM_STR);
        $statement->bindParam(':d2_vel_t2', $d2_vel_t2, PDO::PARAM_STR);
        $statement->bindParam(':d2_fle_t1', $d2_fle_t1, PDO::PARAM_STR);
        $statement->bindParam(':d2_fle_t2', $d2_fle_t2, PDO::PARAM_STR);
        $statement->bindParam(':d2_fue1_t1', $d2_fue1_t1, PDO::PARAM_STR);
        $statement->bindParam(':d2_fue1_t2', $d2_fue1_t2, PDO::PARAM_STR);
        $statement->bindParam(':d2_fue2_t1', $d2_fue2_t1, PDO::PARAM_STR);
        $statement->bindParam(':d2_fue2_t2', $d2_fue2_t2, PDO::PARAM_STR);
        $statement->bindParam(':d2_res1_t1', $d2_res1_t1, PDO::PARAM_STR);
        $statement->bindParam(':d2_res1_t2', $d2_res1_t2, PDO::PARAM_STR);
        $statement->bindParam(':d2_res2_t1', $d2_res2_t1, PDO::PARAM_STR);
        $statement->bindParam(':d2_res2_t2', $d2_res2_t2, PDO::PARAM_STR);
        $statement->bindParam(':d2_res3_t1', $d2_res3_t1, PDO::PARAM_STR);
        $statement->bindParam(':d2_res3_t2', $d2_res3_t2, PDO::PARAM_STR);
        $statement->bindParam(':d2_res4_t1', $d2_res4_t1, PDO::PARAM_STR);
        $statement->bindParam(':d2_res4_t2', $d2_res4_t2, PDO::PARAM_STR);
        $statement->bindParam(':d2_ana_t1', $d2_ana_t1, PDO::PARAM_STR);
        $statement->bindParam(':d2_ana_t2', $d2_ana_t2, PDO::PARAM_STR);
        $statement->bindParam(':d2_aer', $d2_aer, PDO::PARAM_STR);
        ejecutar($statement);
        return $statement->rowCount();
    }

    public static function eliminarTest($id){
        $sql = "DELETE FROM `test` WHERE `test`.`Tes_id` = :id";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(':id', $id, PDO::PARAM_INT);
        ejecutar($statement);
        return $statement->rowCount();
    }
}
