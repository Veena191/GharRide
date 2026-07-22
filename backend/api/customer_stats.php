<?php
require_once __DIR__ . '/../lib/db.php';
require_once __DIR__ . '/../lib/response.php';
require_once __DIR__ . '/../lib/session.php';

require_auth('customer');
$db = db_connect();

$stmt = $db->prepare('SELECT COUNT(*) AS bookings FROM bookings WHERE customer_id = :cid');
$stmt->execute(['cid' => $_SESSION['user_id']]);
$bookings = $stmt->fetch();

json_response([
    'success' => true,
    'stats' => [
        'bookings' => (int) $bookings['bookings'],
    ],
]);
