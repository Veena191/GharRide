<?php
require_once __DIR__ . '/../lib/db.php';
require_once __DIR__ . '/../lib/response.php';
require_once __DIR__ . '/../lib/session.php';

require_auth('customer');
$db = db_connect();

$stmt = $db->prepare('SELECT b.booking_id, l.title, b.check_in, b.check_out, b.status, b.total_amount FROM bookings b JOIN listings l ON b.listing_id = l.listing_id WHERE b.customer_id = :cid ORDER BY b.created_at DESC');
$stmt->execute(['cid' => $_SESSION['user_id']]);
$results = $stmt->fetchAll();

json_response(['success' => true, 'results' => $results]);
