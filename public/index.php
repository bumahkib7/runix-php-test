<?php
header('Content-Type: application/json');
echo json_encode([
    'service' => 'runix-php-test',
    'runtime' => 'php',
    'status' => 'ok',
    'php_version' => PHP_VERSION,
    'timestamp' => date('c')
]);
