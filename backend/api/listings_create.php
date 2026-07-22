<?php
require_once __DIR__ . '/../lib/db.php';
require_once __DIR__ . '/../lib/response.php';
require_once __DIR__ . '/../lib/session.php';

require_auth('owner');
$db = db_connect();

$data = $_POST;
if (empty($data)) {
    $raw = file_get_contents('php://input');
    $data = json_decode($raw, true) ?: [];
}

$title = trim($data['title'] ?? '');
$listingType = trim($data['listing_type'] ?? '');
$city = trim($data['city'] ?? '');
$price = (float) ($data['price_amount'] ?? 0);
$unit = trim($data['price_unit'] ?? 'day');

if (!$title || !$listingType || !$city || !$price) {
    json_response(['success' => false, 'message' => 'Missing listing data.'], 422);
}

$stmt = $db->prepare('INSERT INTO listings (owner_id, listing_type, title, description, city, price_amount, price_unit) VALUES (:owner, :type, :title, :desc, :city, :price, :unit)');
$stmt->execute([
    'owner' => $_SESSION['user_id'],
    'type' => $listingType,
    'title' => $title,
    'desc' => $data['description'] ?? null,
    'city' => $city,
    'price' => $price,
    'unit' => $unit,
]);

json_response(['success' => true, 'message' => 'Listing created.']);
