<?php
#Validar acceso
defined("ACCESS") or header("location: ../../");

class Main
{
    public static $route;
    public function linkController()
    {
        self::$route = $this->verificarUri("$_SERVER[REQUEST_URI]");
        $uri = self::$route;
        $router = new Router();
        $route = $router->linkModel($uri);
        include $route;
    }

    public function verificarUri($uri)
    {
        // $link = $url = str_replace("/" . ROOT, "", $uri); //dev
        $link = $url = $this->str_replace_first("/", "", $uri); //pro
        $link = preg_replace('/(\/+)/', '/', $link); //remove duplicate slash

        if (strlen($link) > 0) { //if it has content
            if ($link[0] == "/") { //remove slash after domain
                $link = substr($link, 1);
            }
            if ((strpos($link, '?') === false) && (strpos($link, '.') === false)) {
                if (substr($link, -1) != "/") {
                    //$link.="/";
                }
            }
        }
        if ($link != $url) { //if it has changes redirect
            $dir = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]/" . ROOT;
            header("location: " . $dir . $link);
        }

        $temporal = preg_split('@/@', $link, null, PREG_SPLIT_NO_EMPTY);
        foreach ($temporal as $key => $value) {
            if (strpos($value, '?') !== false) {
                unset($temporal[$key]);
            }
        }

        if (empty($temporal)) {
            $temporal = array(DEFAULT_VIEW);
        }
        return $temporal;
    }

    public function str_replace_first($from, $to, $content)
    {
        $from = '/' . preg_quote($from, '/') . '/';
        return preg_replace($from, $to, $content, 1);
    }

    public static function isActive($pageLink)
    {
        if ($pageLink == Main::$route[0]) {
            return "active";
        } else {
            return "";
        }
    }
}
