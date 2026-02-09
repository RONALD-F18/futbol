<?php
$this->routes['egresos'] = array(
    'fil' => MOD . 'egresos/egresos.php',
    'log' => 'true',
    'rol' => [1 => '']
);

$this->routes['inf-egresos'] = array(
    'fil' => MOD . 'egresos/inf-egresos.php',
    'log' => 'true',
    'rol' => [1 => '']
);
