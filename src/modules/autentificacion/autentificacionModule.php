<?php

// Ruta
$this->routes['autentificacion'] = array(
    'fil' => MOD . 'autentificacion/auth.php',
    'log' => 'false',
    'rol' => [0]
);

$this->routes['login'] = array(
    'fil' => MOD . 'autentificacion/login.php',
    'log' => 'false',
    'rol' => [0]
);

$this->routes['recover'] = array(
    'fil' => MOD . 'autentificacion/recover.php',
    'log' => 'false',
    'rol' => [0]
);

// Modulo

