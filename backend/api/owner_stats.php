<?php
require_once __DIR__ . '/../lib/db.php';
require_once __DIR__ . '/../lib/response.php';
require_once __DIR__ . '/../lib/session.php';

require_auth('owner');
$db = db_connect();

$stmt = $db->prepare('SELECT COUNT(*) AS listings FROM listings WHERE owner_id = :owner');
$stmt->execute(['owner' => $_SESSION['user_id']]);
$listings = $stmt->fetch();

$stmt = $db->prepare('SELECT COUNT(*) AS bookings FROM bookings b JOIN listings l ON b.listing_id = l.listing_id WHERE l.owner_id = :owner');
$stmt->execute(['owner' => $_SESSION['user_id']]);
$bookings = $stmt->fetch();

json_response([
    'success' => true,
    'stats' => [
        'listings' => (int) $listings['listings'],
        'bookings' => (int) $bookings['bookings'],
    ],
]);
