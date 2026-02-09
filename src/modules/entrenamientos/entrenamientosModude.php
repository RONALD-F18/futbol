<?php
$this->routes['entrenamientos'] = array(
    'fil' => MOD . 'entrenamientos/entrenamientos.php',
    'log' => 'true',
    'rol' => [2 => '', 4 => '']
);
$this->routes['informes-entrenamientos'] = array(
    'fil' => MOD . 'entrenamientos/informes-entrenamientos.php',
    'log' => 'true',
    'rol' => [1 => '', 4 => '', 3 => '']
);