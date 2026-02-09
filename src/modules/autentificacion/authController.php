<?php
class AuthController
{

    public static function cargarUsuario()
    {
        $usuario = AuthModel::cargarUsuario($_SESSION['user_id']);
        echo json_encode($usuario);
    }

    public static function actualizarUsuario()
    {
        if ($_POST['pw2'] != "") {
            $sv = AuthModel::actualizarUsuarioPassword($_POST['id'], $_POST['nom'], $_POST['ape'], $_POST['ema'], $_POST['pw1'], $_POST['pw2']);
            if ($sv > 0) {
                echo "ok";
            } else {
                echo "error";
            }
        } else {
            $sv = AuthModel::actualizarUsuario($_POST['id'], $_POST['nom'], $_POST['ape'], $_POST['ema'], $_POST['pw1']);
            if ($sv > 0) {
                echo "ok";
            } else {
                echo "error";
            }
        }
    }

    public static function loginJugador($doc, $pas)
    {
        $login = AuthModel::loginJugador($doc, $pas);
        if (isset($login) && !empty($login)) {
            $_SESSION['user_id'] = $login[0]['Jug_id'];
            $_SESSION['user_rol'] = 3;
            $_SESSION['user_name'] = array(
                0 => $login[0]['Jug_nombres'],
                1 => $login[0]['Jug_apellidos'],
                3 => explode(" ", $login[0]['Jug_nombres'])[0],
                4 => explode(" ", $login[0]['Jug_apellidos'])[0],
            );
            return 1;
        } else {
            return 0;
        }
    }

    public static function loginAdmin($email, $password)
    {
        $login = AuthModel::loginAdmin($email, $password);
        if (isset($login) && !empty($login)) {
            $_SESSION['user_id'] = $login[0]['Usu_id'];
            $_SESSION['user_rol'] = $login[0]['Usu_rol'];
            $_SESSION['user_name'] = array(
                0 => $login[0]['Usu_nombres'],
                1 => $login[0]['Usu_apellidos'],
                3 => explode(" ", $login[0]['Usu_nombres'])[0],
                4 => explode(" ", $login[0]['Usu_apellidos'])[0],
            );
            return 1;
        } else {
            return 0;
        }
    }

    public static function loginFuncionario($email, $password)
    {
        $login = AuthModel::loginFuncionario($email, $password);
        if (isset($login) && !empty($login)) {
            $_SESSION['user_id'] = $login[0]['Per_id'];
            $_SESSION['user_rol'] = $login[0]['Per_rol'];
            $_SESSION['user_name'] = array(
                0 => $login[0]['Per_nombres'],
                1 => $login[0]['Per_apelidos'],
                3 => explode(" ", $login[0]['Per_nombres'])[0],
                4 => explode(" ", $login[0]['Per_apelidos'])[0],
            );
            return 1;
        } else {
            return 0;
        }
    }

    public static function checkUser($user)
    {
        $check = AuthModel::checkUser($user);
        if (count($check) > 0) {
            return $check[0][0];
        } else {
            return 0;
        }
    }

    public static function generateCode($u, $i)
    {
        $date = new DateTime();
        $code_base = ($date->getTimestamp() * $i) . $u;
        return md5(md5($code_base));
    }

    public static function resetPassword($user, $id)
    {
        //get code
        $code = self::generateCode($user, $id);
        //save code
        $sv = AuthModel::saveCode($code, $id);
        if ($sv > 0) {
            return self::sendMail($user, $code);
        } else {
            return "error";
        }
    }

    public static function sendMail($email, $code)
    {
        $to = $email;
        $subject = APP_NAME . ' - Restablecer contraseña';
        $message = 'Hemos recibido una solicitud de restablecimiento de contraseña para tu cuenta de FutbolCloud.net. Si no has presentado esta solicitud, ignore este correo electrónico y tu contraseña no se cambiará. Haz clic en el siguiente enlace para introducir la contraseña de nuevo: ';
        $message .= HOST . 'recover/?token=' . $code;
        $headers = array(
            'From' => 'Fútbol Cloud - Soporte <support@futbolcloud.net>',
            'Content-Type' => 'text/html; charset=UTF-8'
        );


        mail($to, $subject, $message, $headers);

        return "ok";
    }

    public static function checkToken($token)
    {
        $check = AuthModel::checkToken($token);
        if (count($check) > 0) {
            return $check[0][0];
        } else {
            return "error";
        }
    }

    public static function setPassword($id, $pass)
    {
        $change = AuthModel::setPassword($id, $pass);
        AuthModel::saveCode("", $id);
        return $change;
    }

    public static function crearUsuario($nom, $ape, $ema, $pas, $rol, $acc)
    {
        $user = AuthModel::crearUsuario($nom, $ape, $ema, $pas, $rol, $acc);
        return $user;
    }

    public static function actualizaUsuario($usu, $nom, $ape, $ema, $rol, $acc)
    {
        $user = AuthModel::actualizaUsuario($usu, $nom, $ape, $ema, $rol, $acc);
        return $user;
    }
}
