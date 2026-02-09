<?php
$this->routes['evaluaciones'] = array(
    'fil' => MOD . 'evaluaciones/evaluaciones.php',
    'log' => 'true',
    'rol' => [1 => '', 2 => '', 4 => '']
);

$this->routes['evaluacion'] = array(
    'fil' => MOD . 'evaluaciones/evaluacion.php',
    'log' => 'true',
    'rol' => [1 => '', 2 => '', 4 => '', 3 => '']
);

$this->routes['test'] = array(
    'fil' => MOD . 'evaluaciones/test.php',
    'log' => 'true',
    'rol' => [3 => '']
);