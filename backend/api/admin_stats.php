<?php
require_once __DIR__ . '/../lib/db.php';
require_once __DIR__ . '/../lib/response.php';
require_once __DIR__ . '/../lib/session.php';

require_auth('admin');
$db = db_connect();

$users = $db->query('SELECT COUNT(*) AS c FROM users')->fetch();
$bookings = $db->query('SELECT COUNT(*) AS c FROM bookings')->fetch();
$listings = $db->query('SELECT COUNT(*) AS c FROM listings')->fetch();

json_response([
    'success' => true,
    'stats' => [
        'users' => (int) $users['c'],
        'bookings' => (int) $bookings['c'],
        'listings' => (int) $listings['c'],
    ],
]);
