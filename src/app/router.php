<?php
class Router
{
    private $mod;
    function __construct()
    {
        $this->mod = new Modules();
    }

    public function linkModel($uri)
    {
        $logued = 'false';
        if (isset($this->mod->routes[$uri[0]]) || $uri[0] == "logout") {
            $tmp = $this->mod->routes[$uri[0]];

            //Logued
            if (isset($_SESSION['user_id'])) {
                $logued = 'true';
                if ($uri[0] == "login" || $uri[0] == "recover") {
                    header("location: " . HOST);
                }
            }
            // Logout
            if ($uri[0] == "logout") {
                session_destroy();
                header("location: " . HOST);
            }
            // Verifica logued
            if ($tmp['log'] == $logued) {
                //Verifica ROL * 
                if ($logued == 'true') {
                    if (isset($tmp['rol'][$_SESSION['user_rol']])) {
                        return $tmp['fil'];
                    } else {
                        return MOD . "system/403.php";
                    }
                } else {
                    return $tmp['fil'];
                }
            } else {
                if ($uri[0] != "login" && $uri[0] != "recover" && $uri[0] != "autentificacion") {
                    header("location: " . HOST . "login/");
                } else {
                    header("location: " . HOST . "inicio/");
                }
            }
        } else {
            return MOD . "system/404.php";
        }
    }
}
