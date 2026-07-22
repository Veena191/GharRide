<?php
require_once __DIR__ . '/../lib/db.php';
require_once __DIR__ . '/../lib/response.php';

$db = db_connect();
$id = (int) ($_GET['id'] ?? 0);
if (!$id) {
    json_response(['success' => false, 'message' => 'Missing id'], 422);
}

$stmt = $db->prepare('SELECT listing_id, title, description, city, listing_type, price_amount, price_unit FROM listings WHERE listing_id = :id');
$stmt->execute(['id' => $id]);
$row = $stmt->fetch();
if (!$row) {
    json_response(['success' => false, 'message' => 'Not found'], 404);
}

json_response(['success' => true, 'listing' => $row]);
