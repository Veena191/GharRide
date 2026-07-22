<?php
require_once __DIR__ . '/../lib/db.php';
require_once __DIR__ . '/../lib/response.php';
require_once __DIR__ . '/../lib/session.php';

require_auth('admin');
$db = db_connect();

$stmt = $db->query('SELECT email_id, email_type, to_email, subject, status, created_at FROM email_logs ORDER BY created_at DESC LIMIT 100');
$rows = $stmt->fetchAll();
json_response(['success' => true, 'results' => $rows]);
