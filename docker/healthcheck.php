<?php
/**
 * Healthcheck para verificar que el contenedor web esté funcionando
 * Este archivo puede ser usado por Docker o sistemas de monitoreo
 */
header('Content-Type: application/json');

$health = [
    'status' => 'ok',
    'timestamp' => date('Y-m-d H:i:s'),
    'services' => []
];

// Verificar PHP
$health['services']['php'] = [
    'status' => 'ok',
    'version' => phpversion()
];

// Verificar extensión PDO MySQL
if (extension_loaded('pdo_mysql')) {
    $health['services']['pdo_mysql'] = [
        'status' => 'ok',
        'loaded' => true
    ];
} else {
    $health['services']['pdo_mysql'] = [
        'status' => 'error',
        'loaded' => false
    ];
    $health['status'] = 'error';
}

// Verificar conexión a base de datos (opcional)
if (defined('DB_HOST') && defined('DB_USER') && defined('DB_NAME')) {
    try {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME;
        $pdo = new PDO($dsn, DB_USER, DB_PASS);
        $health['services']['database'] = [
            'status' => 'ok',
            'connected' => true
        ];
    } catch (PDOException $e) {
        $health['services']['database'] = [
            'status' => 'error',
            'connected' => false,
            'message' => $e->getMessage()
        ];
        $health['status'] = 'error';
    }
}

http_response_code($health['status'] === 'ok' ? 200 : 503);
echo json_encode($health, JSON_PRETTY_PRINT);


