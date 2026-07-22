<?php
require_once __DIR__ . '/../lib/db.php';
require_once __DIR__ . '/../lib/response.php';

try {
    $db = db_connect();
    $stmt = $db->query('SELECT NOW() AS now_time');
    $row = $stmt->fetch();
    json_response([
        'success' => true,
        'db_time' => $row ? $row['now_time'] : null,
    ]);
} catch (Exception $ex) {
    json_response([
        'success' => false,
        'error' => $ex->getMessage(),
    ], 500);
}
