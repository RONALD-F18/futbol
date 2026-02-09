<?php
#Acceso si se entra por la ruta correcta
if (!defined('ACCESS')) define('ACCESS', true);
if (!isset($_SESSION)) session_start();

require_once "src/app/conf.php";
require_once "src/app/conexion.php";
require_once MOD . "autentificacion/authController.php";
require_once MOD . "autentificacion/authModel.php";

$user = (isset($_POST['inputUser']) && !empty($_POST['inputUser'])) ? $_POST['inputUser'] : null;
$password = (isset($_POST['inputPassword']) && !empty($_POST['inputPassword'])) ? $_POST['inputPassword'] : null;

#Validacion
if ($user == null || $password == null) {
    $_SESSION['login-error'] = 1;
    header("location: " . HOST . "login/");
}

#login
if (ctype_digit($user)) { // Familiar
    $logued = AuthController::loginJugador($user, $password);
    if ($logued) {
        header("location: " . HOST . "familiar/");
    } else {
        $_SESSION['login-error'] = 2;
        $_SESSION['login-email'] = $user;
        header("location: " . HOST . "login/");
    }
} else { // Funcionario
    $logued = AuthController::loginAdmin($user, $password);
    if ($logued) {
        header("location: " . HOST . "inicio/");
    } else {
        $_SESSION['login-error'] = 2;
        $_SESSION['login-email'] = $user;
        header("location: " . HOST . "login/");
    }
}
