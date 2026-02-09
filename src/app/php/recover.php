<?php
#Acceso si se entra por la ruta correcta
if (!defined('ACCESS')) {
    define('ACCESS', true);
}

if (!isset($_SESSION)) {
    session_start();
}

require_once "src/app/conf.php";
require_once "src/app/conexion.php";
require_once MOD . "autentificacion/authController.php";
require_once MOD . "autentificacion/authModel.php";

$user = (isset($_POST['inputUser']) && !empty($_POST['inputUser'])) ? $_POST['inputUser'] : null;
$pass = (isset($_POST['inputPass']) && !empty($_POST['inputPass'])) ? $_POST['inputPass'] : null;

#Validacion
if ($user == null && $pass == null) {
    $_SESSION['recover-msg'] = 1;
    header("location: " . HOST . "recover/");
}

if ($user != null) {
#Tmp
    $_SESSION['recover-user'] = $user;

#login
    if (ctype_digit($user)) { //Jugador
        $_SESSION['recover-msg'] = 2;
        header("location: " . HOST . "recover/");
    } else { //Funcionario
        $check = AuthController::checkUser($user);
        if ($check != 0) {
            $reset = AuthController::resetPassword($user, $check);
            if ($reset == "ok") {
                $_SESSION['recover-msg'] = 3;
                header("location: " . HOST . "recover/");
            } else {
                $_SESSION['recover-msg'] = 4;
                header("location: " . HOST . "recover/");
            }
        } else {
            $_SESSION['recover-msg'] = 2;
            header("location: " . HOST . "recover/");
        }
    }
} else if ($pass != null) {
    $id = $_SESSION['recover-id'];
    $change = AuthController::setPassword($id, $pass);
    echo $change;
    if ($change > 0) {
        $_SESSION['recover-msg'] = 5;
    } else {
        $_SESSION['recover-msg'] = 4;
    }
    $_SESSION['recover-id'] = null;
    header("location: " . HOST . "recover/");
}
