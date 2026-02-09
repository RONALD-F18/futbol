<?php
class AuthModel extends Conexion
{
	public static function loginAdmin($user, $password)
	{
		$sql = "SELECT * FROM `usuarios` WHERE (`Usu_nickname` LIKE BINARY :user OR `Usu_email` LIKE BINARY :user)  AND `Usu_password` = :pass AND `Usu_habilitado` = 1 AND `Usu_acceso` = 1";
		$statement = Conexion::conectar()->prepare($sql);
		$statement->bindParam(":user", $user, PDO::PARAM_STR);
		$statement->bindParam(":pass", $password, PDO::PARAM_STR);
		ejecutar($statement);
		return $statement->fetchAll();
	}

	public function loginJugador($doc, $pas)
	{
		$sql = "SELECT * FROM `jugadores` WHERE `Jug_documento` = :doc AND `Jug_contraseña` = :pas";
		$statement = Conexion::conectar()->prepare($sql);
		$statement->bindParam(":doc", $doc, PDO::PARAM_STR);
		$statement->bindParam(":pas", $pas, PDO::PARAM_STR);
		ejecutar($statement);
		return $statement->fetchAll();
	}

	public function loginFuncionario($doc, $pas)
	{
		$sql = "SELECT * FROM `personal` WHERE `Per_correo` = :doc AND `Per_contraseña` = :pas AND `Per_acceso` = 1";
		$statement = Conexion::conectar()->prepare($sql);
		$statement->bindParam(":doc", $doc, PDO::PARAM_STR);
		$statement->bindParam(":pas", $pas, PDO::PARAM_STR);
		ejecutar($statement);
		return $statement->fetchAll();
	}

	public static function cargarUsuario($id)
	{
		$sql = "SELECT Usu_id, Rol_nombre, Usu_nombres, Usu_apellidos, Usu_email FROM usuarios INNER JOIN roles ON roles.Rol_id = Usu_rol WHERE Usu_id = :id";
		$statement = Conexion::conectar()->prepare($sql);
		$statement->bindParam(":id", $id, PDO::PARAM_INT);
		ejecutar($statement);
		return $statement->fetchAll(PDO::FETCH_NUM);
	}

	public function actualizarUsuario($id, $nom, $ape, $ema, $pw1)
	{
		$sql = "UPDATE `usuarios` SET `Usu_nombres` = :nom, `Usu_apellidos` = :ape, `Usu_email` = :ema WHERE `usuarios`.`Usu_id` = :id AND `Usu_password` = :pw1";
		$statement = Conexion::conectar()->prepare($sql);
		$statement->bindParam(":id", $id, PDO::PARAM_INT);
		$statement->bindParam(":nom", $nom, PDO::PARAM_STR);
		$statement->bindParam(":ape", $ape, PDO::PARAM_STR);
		$statement->bindParam(":ema", $ema, PDO::PARAM_STR);
		$statement->bindParam(":pw1", $pw1, PDO::PARAM_STR);
		ejecutar($statement);
		return $statement->rowCount();
	}
	public function actualizarUsuarioPassword($id, $nom, $ape, $ema, $pw1, $pw2)
	{
		$sql = "UPDATE `usuarios` SET `Usu_nombres` = :nom, `Usu_apellidos` = :ape, `Usu_email` = :ema, `Usu_password` = :pw2  WHERE `usuarios`.`Usu_id` = :id AND `Usu_password` = :pw1";
		$statement = Conexion::conectar()->prepare($sql);
		$statement->bindParam(":id", $id, PDO::PARAM_INT);
		$statement->bindParam(":nom", $nom, PDO::PARAM_STR);
		$statement->bindParam(":ape", $ape, PDO::PARAM_STR);
		$statement->bindParam(":ema", $ema, PDO::PARAM_STR);
		$statement->bindParam(":pw1", $pw1, PDO::PARAM_STR);
		$statement->bindParam(":pw2", $pw2, PDO::PARAM_STR);
		ejecutar($statement);
		return $statement->rowCount();
	}

	public function checkUser($user)
	{
		$sql = "SELECT Usu_id FROM `usuarios` WHERE `Usu_email` = :user AND `Usu_acceso` = 1";
		$statement = Conexion::conectar()->prepare($sql);
		$statement->bindParam(":user", $user, PDO::PARAM_STR);
		ejecutar($statement);
		return $statement->fetchAll(PDO::FETCH_NUM);
	}

	public function saveCode($code, $id)
	{
		$sql = "UPDATE `usuarios` SET `Usu_restore` = :code WHERE `usuarios`.`Usu_id` = :id";
		$statement = Conexion::conectar()->prepare($sql);
		$statement->bindParam(":code", $code, PDO::PARAM_STR);
		$statement->bindParam(":id", $id, PDO::PARAM_INT);
		ejecutar($statement);
		return $statement->rowCount();
	}

	public function checkToken($token)
	{
		$sql = "SELECT Usu_id FROM `usuarios` WHERE `Usu_restore` = :token";
		$statement = Conexion::conectar()->prepare($sql);
		$statement->bindParam(":token", $token, PDO::PARAM_STR);
		ejecutar($statement);
		return $statement->fetchAll(PDO::FETCH_NUM);
	}

	public function setPassword($id, $pass)
	{
		$sql = "UPDATE `usuarios` SET `Usu_password` = :pass WHERE `usuarios`.`Usu_id` = :id";
		$statement = Conexion::conectar()->prepare($sql);
		$statement->bindParam(":id", $id, PDO::PARAM_INT);
		$statement->bindParam(":pass", $pass, PDO::PARAM_STR);
		ejecutar($statement);
		return $statement->rowCount();
	}

	public static function crearUsuario($nom, $ape, $ema, $pas, $rol, $acc)
	{
		$sql = "INSERT INTO `usuarios`(
			`Usu_id`,
			`Usu_nickname`,
			`Usu_nombres`,
			`Usu_apellidos`,
			`Usu_email`,
			`Usu_password`,
			`Usu_restore`,
			`Usu_rol`,
			`Usu_habilitado`,
			`Usu_acceso`
		)
		VALUES(NULL, '', :nom, :ape, :ema, :pas, '', :rol, 1, :acc)";
		$con = Conexion::conectar();
		$statement = $con->prepare($sql);
		$statement->bindParam(":nom", $nom, PDO::PARAM_STR);
		$statement->bindParam(":ape", $ape, PDO::PARAM_STR);
		$statement->bindParam(":ema", $ema, PDO::PARAM_STR);
		$statement->bindParam(":pas", $pas, PDO::PARAM_STR);
		$statement->bindParam(":rol", $rol, PDO::PARAM_INT);
		$statement->bindParam(":acc", $acc, PDO::PARAM_INT);
		ejecutar($statement);
		return $con->lastInsertId();
	}

	public static function actualizaUsuario($id, $nom, $ape, $ema, $rol, $acc)
	{
		$sql = "UPDATE `usuarios`
		SET
			`Usu_nombres` = :nom,
			`Usu_apellidos` = :ape,
			`Usu_email` = :ema,
			`Usu_rol` = :rol,
			`Usu_habilitado` = 1,
			`Usu_acceso` = :acc
		WHERE
		`usuarios`.`Usu_id` = :id";
		$statement = Conexion::conectar()->prepare($sql);
		$statement->bindParam(":id", $id, PDO::PARAM_INT);
		$statement->bindParam(":nom", $nom, PDO::PARAM_STR);
		$statement->bindParam(":ape", $ape, PDO::PARAM_STR);
		$statement->bindParam(":ema", $ema, PDO::PARAM_STR);
		$statement->bindParam(":rol", $rol, PDO::PARAM_INT);
		$statement->bindParam(":acc", $acc, PDO::PARAM_INT);
		ejecutar($statement);
		return $statement->rowCount();
	}
}
