<?php
#Validate access
if (!defined("ACCESS")) header("location: ../../");

#App
// define("ROOT", "futbolcloud/"); //dev
define("ROOT", ""); //pro
define("APP_NAME", "Fútbol Cloud");
define("APP_DESCRIPTION", "Software de gestión deportiva en la nube");
define("APP_VERSION", "1.0.0");
define("APP_INSTALLED", "01/05/2019");
define("APP_UPDATED", "09/10/2019");
define("APP_YEAR", date('Y'));
define("APP_DEBUG", true);
define("DEFAULT_VIEW", "inicio");

#URL HOST
define("HOST", (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]/" . ROOT);

#Client
define("CLIENT_ID", "1");
define("CLIENT_NAME", "ZIZU FC");
define("CLIENT_ESLOGAN", "Escuela de formación futbolística y personal");
define("CLIENT_LOGO", HOST . "www/img/logo.jpg");
define("CLIENT_THEMECOLOR", "#f8f9fa");

#PHP
setlocale(LC_ALL, "es_ES");
setlocale(LC_TIME, 'es_ES');
date_default_timezone_set('America/Bogota');

$date = new DateTime();
#Scripts
define("SCRIPT_VERSION", "?v=" . $date->getTimestamp());

#Styles
define("STYLE_VERSION", "?v=" . $date->getTimestamp());

#Experimental
define("APP_ENABLE", true);
define("APP_FORCE_LOGOUT", false);

#Database
// Detectar si estamos en Docker o local
$db_host = getenv('DB_HOST') ?: (getenv('DOCKER_CONTAINER') ? 'db' : 'localhost');
define('DB_HOST', $db_host);
define("DB_USER", getenv('DB_USER') ?: "root");
define("DB_PASS", getenv('DB_PASS') ?: "");
define("DB_NAME", getenv('DB_NAME') ?: "zizufc_fcloud");

#Directories
define("APP", "src/app/");
define("MOD", "src/modules/");
define("PLU", "src/app/plugin/");
define("PHP", "src/app/php/");
define("WWW", HOST . "www/");
define("LIB", HOST . "www/lib/");
define("UIC", HOST . "www/js/");
define("IMG", HOST . "www/img/");
