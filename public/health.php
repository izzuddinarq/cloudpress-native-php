<?php
declare(strict_types=1);
require_once __DIR__ . '/../app/db.php';

header('Content-Type: application/json');
try {
    db()->query('SELECT 1');
    http_response_code(200);
    echo json_encode([
        'status' => 'ok',
        'service' => 'cloudpress',
        'database' => 'connected',
        'time' => date(DATE_ATOM),
    ], JSON_PRETTY_PRINT);
} catch (Throwable $e) {
    http_response_code(503);
    echo json_encode([
        'status' => 'error',
        'service' => 'cloudpress',
        'database' => 'disconnected',
        'message' => $e->getMessage(),
    ], JSON_PRETTY_PRINT);
}
