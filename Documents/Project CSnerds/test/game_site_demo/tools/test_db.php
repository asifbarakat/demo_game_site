<?php
// Simple DB connection test
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';

header('Content-Type: text/plain');
try {
    $pdo = db_get_connection();
    $v = $pdo->query('SELECT 1')->fetchColumn();
    echo "DB connection OK on " . DB_HOST . ":" . DB_PORT . " (DB: " . DB_NAME . ")\n";
    echo "Test query result: $v\n";
} catch (Throwable $e) {
    http_response_code(500);
    echo "DB connection FAILED\n";
    echo $e->getMessage();
}
