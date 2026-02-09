<?php
define('ACCESS', true);
session_start();

include "src/app/conf.php";
require_once APP . "main.php";
require_once APP . "router.php";
require_once APP . "modules.php";

$main = new Main();
$main->linkController();
