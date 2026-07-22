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

$bookingId = (int) ($data['booking_id'] ?? 0);
$status = trim($data['status'] ?? '');
if (!$bookingId || !$status) {
    json_response(['success' => false, 'message' => 'Missing data'], 422);
}

$stmt = $db->prepare('UPDATE bookings b JOIN listings l ON b.listing_id = l.listing_id SET b.status = :status WHERE b.booking_id = :bid AND l.owner_id = :owner');
$stmt->execute([
    'status' => $status,
    'bid' => $bookingId,
    'owner' => $_SESSION['user_id'],
]);

json_response(['success' => true, 'message' => 'Booking updated.']);
