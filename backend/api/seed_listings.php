<?php
// Simple helper to seed demo listings (optional for testing).
require_once __DIR__ . '/../lib/db.php';
require_once __DIR__ . '/../lib/response.php';

$db = db_connect();

$ownerId = 1;
$items = [
    ['Calm 1BHK in Vijay Nagar', 'home', 'Indore', 1800, 'night'],
    ['Swift Dzire with driver', 'car', 'Indore', 1150, 'day'],
    ['City view 2BHK', 'home', 'Pune', 2300, 'night'],
    ['Royal Enfield Classic', 'bike', 'Indore', 650, 'day'],
];

foreach ($items as $item) {
    $stmt = $db->prepare('INSERT INTO listings (owner_id, listing_type, title, description, city, price_amount, price_unit) VALUES (:owner, :type, :title, :desc, :city, :price, :unit)');
    $stmt->execute([
        'owner' => $ownerId,
        'type' => $item[1],
        'title' => $item[0],
        'desc' => 'Sample listing',
        'city' => $item[2],
        'price' => $item[3],
        'unit' => $item[4],
    ]);
}

json_response(['success' => true, 'message' => 'Seeded listings.']);
