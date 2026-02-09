<?php
class FamiliarModel extends Conexion
{
    public static function cargarDatos($id)
    {
        $sql = "SELECT Jug_nombres, Jug_apellidos, Jug_foto, Cat_nombre, Jug_registro, Jor_nombre, Fun_nombres, Fun_apellidos, Jug_fecnac, Jug_club, perfil.Per_nombre, posiciones.Pos_nombre, posiciones.Pos_tag, Jug_numero, Fun_id FROM `jugadores` INNER JOIN categorias ON categorias.Cat_id = Jug_categoria INNER JOIN jornadas ON jornadas.Jor_id = Jug_jornada INNER JOIN funcionarios ON funcionarios.Fun_id = Jug_entrenador INNER JOIN perfil ON perfil.Per_id = Jug_perfil INNER JOIN posiciones ON posiciones.Pos_id = jugadores.Jug_posicion WHERE Jug_id = :id";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(":id", $id, PDO::PARAM_INT);
        ejecutar($statement);
        return $statement->fetchAll(PDO::FETCH_NUM);
    }

    public static function cargarPagos($id)
    {
        $sql = "SELECT Fac_id, Cob_mes, Cob_año, Fac_total, Est_nombre FROM `cob_factura` INNER JOIN cobros ON cobros.Cob_id = Fac_cobro INNER JOIN cob_estado ON cob_estado.Est_id = Fac_estado WHERE `Fac_jugador` = :id AND Fac_total > 0 ORDER BY Cob_año DESC, Cob_mes DESC";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(":id", $id, PDO::PARAM_INT);
        ejecutar($statement);
        return $statement->fetchAll(PDO::FETCH_NUM);
    }

    public static function cargarDetalles($id)
    {
        $sql = "SELECT Det_nombre, Det_cantidad, Det_valor FROM `cob_detalle` WHERE Det_factura = :id";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(":id", $id, PDO::PARAM_INT);
        ejecutar($statement);
        return $statement->fetchAll(PDO::FETCH_NUM);
    }

    public static function cargarEstadisticas($id)
    {
        $sql = "SELECT COALESCE(COUNT(*),0), COALESCE(SUM(if(partidosjugadores.Par_titular=1,1,0)),0) AS tit, COALESCE(SUM(if(partidosjugadores.Par_titular=0,1,0)),0) AS sup, COALESCE(SUM(Par_minutos),0), COALESCE(SUM(Par_goles),0), COALESCE(SUM(Par_amarillas),0), COALESCE(SUM(Par_rojas),0) FROM `partidosjugadores` WHERE Par_jugador = :id";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(":id", $id, PDO::PARAM_INT);
        ejecutar($statement);
        return $statement->fetchAll(PDO::FETCH_NUM);
    }

    public static function cargarEvaluaciones($id)
    {
        $sql = "SELECT Eva_id, Per_nombre, Eva_fecha, Eva_modulo, Sed_nombre, Eva_puesto FROM `evaluacion` INNER JOIN periodos ON periodos.Per_id = Eva_periodo INNER JOIN sedes ON sedes.Sed_id = Eva_sede WHERE Eva_jugador = :id ORDER BY Eva_fecha DESC";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(":id", $id, PDO::PARAM_INT);
        ejecutar($statement);
        return $statement->fetchAll(PDO::FETCH_NUM);
    }

    public static function cargarEvaluacion($id)
    {
        $sql = "SELECT Jug_nombres, Jug_apellidos, Jug_fecnac, Fun_nombres, Fun_apellidos, Eva_modulo, Eva_fecha, Sed_nombre, Eva_objetivo, Eva_cognitivo1, Eva_cognitivo2, Eva_cognitivo3, Eva_condicional1, Eva_condicional2, Eva_condicional3, Eva_coordinativo1, Eva_coordinativo2, Eva_coordinativo3, Eva_emocional1, Eva_emocional2, Eva_emocional3, Eva_socioafectivo1, Eva_socioafectivo2, Eva_socioafectivo3, Eva_complementario1, Eva_complementario2, Eva_complementario3, Eva_talla1, Eva_talla2, Eva_peso1, Eva_peso2, Eva_imc1, Eva_imc2, Eva_test1, Eva_test2, Eva_recomendacion, Eva_observarciones, Eva_puesto, Eva_file1, Eva_file2, Eva_id FROM evaluacion INNER JOIN jugadores ON jugadores.Jug_id = Eva_jugador INNER JOIN funcionarios ON funcionarios.Fun_id = Eva_formador INNER JOIN sedes ON sedes.Sed_id = Eva_sede WHERE `Eva_id` = :id";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(":id", $id, PDO::PARAM_INT);
        ejecutar($statement);
        return $statement->fetchAll(PDO::FETCH_NUM);
    }

    public static function convertirIndicador($id)
    {
        $sql = "SELECT `Ind_nombre` FROM `indicadores` WHERE `Ind_id` = :id";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(":id", $id, PDO::PARAM_INT);
        ejecutar($statement);
        return $statement->fetchAll(PDO::FETCH_NUM);
    }

    public static function obtenerAnios($id)
    {
        $sql = "SELECT cobros.Cob_año FROM `cob_factura` INNER JOIN cobros ON cobros.Cob_id = Fac_cobro INNER JOIN cob_estado ON cob_estado.Est_id = Fac_estado WHERE `Fac_jugador` = :id AND Fac_total > 0 GROUP BY cobros.Cob_año ORDER BY cobros.Cob_año DESC";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(":id", $id, PDO::PARAM_INT);
        ejecutar($statement);
        return $statement->fetchAll(PDO::FETCH_NUM);
    }

    public static function obtenerAsuntos()
    {
        $sql = "SELECT Tip_id, Tip_nombre FROM `cob_tipo`";
        $statement = Conexion::conectar()->prepare($sql);
        ejecutar($statement);
        return $statement->fetchAll(PDO::FETCH_NUM);
    }

    public static function obtenerPago($id, $asu, $mes, $anio)
    {
        $sql = "SELECT SUM(cob_detalle.Det_valor) as 'total' FROM `cob_factura` INNER JOIN cobros ON cobros.Cob_id = Fac_cobro INNER JOIN cob_detalle ON cob_detalle.Det_factura = Fac_id WHERE cobros.Cob_año = :anio AND cobros.Cob_mes = :mes AND Fac_jugador = :id AND cob_detalle.Det_tipo = :asu";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(":id", $id, PDO::PARAM_INT);
        $statement->bindParam(":asu", $asu, PDO::PARAM_INT);
        $statement->bindParam(":mes", $mes, PDO::PARAM_INT);
        $statement->bindParam(":anio", $anio, PDO::PARAM_INT);
        ejecutar($statement);
        return $statement->fetchAll(PDO::FETCH_NUM);
    }

    public static function obtenerAsistencia($id, $tip, $mes, $anio)
    {
        $sql = "SELECT COUNT(*) FROM `asistencias` INNER JOIN asistencia ON asistencia.Asi_id = Asi_asistencia WHERE Asi_jugador = :id AND Asi_valor = :tip AND asistencia.Asi_anio = :anio AND asistencia.Asi_mes = :mes";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(":id", $id, PDO::PARAM_INT);
        $statement->bindParam(":tip", $tip, PDO::PARAM_INT);
        $statement->bindParam(":mes", $mes, PDO::PARAM_INT);
        $statement->bindParam(":anio", $anio, PDO::PARAM_INT);
        ejecutar($statement);
        return $statement->fetchAll(PDO::FETCH_NUM);
    }

    public static function obtenerTipos()
    {
        $sql = "SELECT Tip_id, Tip_nombre FROM `tipoasistencia` WHERE Tip_id < 7";
        $statement = Conexion::conectar()->prepare($sql);
        ejecutar($statement);
        return $statement->fetchAll(PDO::FETCH_NUM);
    }

    public static function obtenerPartidos($id)
    {
        $sql = "SELECT partidos.Par_fecha, partidos.Par_vs, partidos.Par_local, partidos.Par_visitante, Par_goles, Par_amarillas, Par_rojas, Par_minutos, partidosjugadores.Par_observaciones FROM `partidosjugadores` INNER JOIN partidos ON partidos.Par_id = partidosjugadores.Par_partido WHERE Par_jugador = :id";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(":id", $id, PDO::PARAM_INT);
        ejecutar($statement);
        return $statement->fetchAll(PDO::FETCH_NUM);
    }

    public static function cargarTestByEvaluacion($id)
    {
        $sql = "SELECT Tes_id, Tes_fecha FROM `test` WHERE `Tes_evaluacion` = :id";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(":id", $id, PDO::PARAM_INT);
        ejecutar($statement);
        return $statement->fetchAll(PDO::FETCH_NUM);
    }

    public static function cargarTest($id){
        $sql = "SELECT
            `Tes_fecha`,
            `Tes_parq`,
            jugadores.Jug_nombres,
            jugadores.Jug_apellidos,
            jugadores.Jug_fecnac,
            genero.Gen_nombre,
            categorias.Cat_nombre,
            funcionarios.Fun_nombres,
            funcionarios.Fun_apellidos,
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
        FROM
            `test`
        INNER JOIN jugadores ON jugadores.Jug_id = Tes_jugador
        INNER JOIN genero ON genero.Gen_id = jugadores.Jug_genero
        INNER JOIN categorias ON categorias.Cat_id = Tes_categoria
        INNER JOIN funcionarios ON funcionarios.Fun_id = Tes_formador
        WHERE `Tes_id` = :id";
        $statement = Conexion::conectar()->prepare($sql);
        $statement->bindParam(":id", $id, PDO::PARAM_INT);
        ejecutar($statement);
        return $statement->fetchAll(PDO::FETCH_NUM);
    }
}
