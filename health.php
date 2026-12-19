<?php
header('Content-Type: application/json; charset=utf-8');

$checkDb = isset($_GET['db']) && $_GET['db'] === '1';

if (!$checkDb) {
    http_response_code(200);
    echo json_encode(['status' => 'ok']);
    exit();
}

define('DB_CONNECT_NO_AUTO_PDO', true);
require_once __DIR__ . '/config/db_connect.php';

try {
    $pdo = get_pdo_connection();
    $pdo->query('SELECT 1');
    http_response_code(200);
    echo json_encode(['status' => 'ok', 'db' => 'connected']);
} catch (Throwable $e) {
    error_log('Health check DB error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['status' => 'error', 'db' => 'disconnected']);
}
