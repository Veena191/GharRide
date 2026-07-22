<?php
require_once __DIR__ . '/../lib/db.php';
require_once __DIR__ . '/../lib/response.php';

$db = db_connect();

$q = trim($_GET['q'] ?? '');
$type = trim($_GET['type'] ?? '');
$city = trim($_GET['city'] ?? '');

$sql = 'SELECT listing_id, title, city, listing_type, price_amount, price_unit FROM listings WHERE status = "active"';
$params = [];
if ($q !== '') {
    $sql .= ' AND title LIKE :q';
    $params['q'] = '%' . $q . '%';
}
if ($type !== '' && $type !== 'all') {
    $sql .= ' AND listing_type = :type';
    $params['type'] = $type;
}
if ($city !== '') {
    $sql .= ' AND city = :city';
    $params['city'] = $city;
}
$sql .= ' ORDER BY created_at DESC LIMIT 30';

$stmt = $db->prepare($sql);
$stmt->execute($params);
$results = $stmt->fetchAll();

json_response(['success' => true, 'results' => $results]);
