<?php
// Maklum balas JSON bergaya REST | REST-style JSON response
date_default_timezone_set('Asia/Kuala_Lumpur');
header('Content-Type: application/json; charset=utf-8');

$system_status = [
    'status' => 'success',
    'course' => 'DFP40443 Full Stack Web Development',
    'server' => [
        'software' => $_SERVER['SERVER_SOFTWARE'] ?? 'Tidak diketahui',
        'php'      => PHP_VERSION,
        'protocol' => $_SERVER['SERVER_PROTOCOL'] ?? 'HTTP/1.1',
        'method'   => $_SERVER['REQUEST_METHOD'] ?? 'GET',
    ],
    'message' => 'Persekitaran pembangunan sedia digunakan.',
    'time'    => date('d/m/Y H:i:s'),
];

http_response_code(200);
echo json_encode($system_status, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);