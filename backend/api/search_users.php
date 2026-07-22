<?php
require_once __DIR__ . '/../lib/db.php';
require_once __DIR__ . '/../lib/response.php';
require_once __DIR__ . '/../lib/session.php';

require_auth('admin');
$db = db_connect();

$q = trim($_GET['q'] ?? '');

$sql = 'SELECT user_id, first_name, last_name, email, phone, city FROM users WHERE role_id != (SELECT role_id FROM roles WHERE role_name = "admin" LIMIT 1)';
$params = [];
if ($q !== '') {
    $sql .= ' AND (first_name LIKE :q OR last_name LIKE :q OR email LIKE :q)';
    $params['q'] = '%' . $q . '%';
}
$sql .= ' ORDER BY created_at DESC LIMIT 50';

$stmt = $db->prepare($sql);
$stmt->execute($params);
$results = $stmt->fetchAll();

json_response(['success' => true, 'results' => $results]);
