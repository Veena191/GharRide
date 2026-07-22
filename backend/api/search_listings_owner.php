<?php
require_once __DIR__ . '/../lib/db.php';
require_once __DIR__ . '/../lib/response.php';
require_once __DIR__ . '/../lib/session.php';

require_auth('owner');
$db = db_connect();

$q = trim($_GET['q'] ?? '');

$sql = 'SELECT listing_id, title, listing_type, city, price_amount, price_unit, status FROM listings WHERE owner_id = :owner';
$params = ['owner' => $_SESSION['user_id']];
if ($q !== '') {
    $sql .= ' AND title LIKE :q';
    $params['q'] = '%' . $q . '%';
}
$sql .= ' ORDER BY created_at DESC LIMIT 50';

$stmt = $db->prepare($sql);
$stmt->execute($params);
$results = $stmt->fetchAll();

json_response(['success' => true, 'results' => $results]);
