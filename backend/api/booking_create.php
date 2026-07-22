<?php
require_once __DIR__ . '/../lib/db.php';
require_once __DIR__ . '/../lib/response.php';
require_once __DIR__ . '/../lib/session.php';
require_once __DIR__ . '/../lib/mail.php';
require_once __DIR__ . '/../lib/queue.php';

require_auth('customer');
$db = db_connect();

$data = $_POST;
if (empty($data)) {
    $raw = file_get_contents('php://input');
    $data = json_decode($raw, true) ?: [];
}

$listingId = (int) ($data['listing_id'] ?? 0);
$checkIn = $data['check_in'] ?? '';
$checkOut = $data['check_out'] ?? '';
$guests = (int) ($data['guests'] ?? 1);
$total = (float) ($data['total_amount'] ?? 0);
$paymentMethod = $data['payment_method'] ?? 'upi';
$paymentRef = $data['payment_ref'] ?? null;

if (!$listingId || !$checkIn || !$checkOut || !$total) {
    json_response(['success' => false, 'message' => 'Missing booking data.'], 422);
}

$db->beginTransaction();
$insert = $db->prepare('INSERT INTO bookings (customer_id, listing_id, check_in, check_out, guests, total_amount, status) VALUES (:cid, :lid, :cin, :cout, :guests, :total, "pending")');
$insert->execute([
    'cid' => $_SESSION['user_id'],
    'lid' => $listingId,
    'cin' => $checkIn,
    'cout' => $checkOut,
    'guests' => $guests,
    'total' => $total,
]);
$bookingId = (int) $db->lastInsertId();

$pay = $db->prepare('INSERT INTO payments (booking_id, amount, method, status, reference_id) VALUES (:bid, :amt, :method, "paid", :ref)');
$pay->execute([
    'bid' => $bookingId,
    'amt' => $total,
    'method' => $paymentMethod,
    'ref' => $paymentRef,
]);

queue_enqueue($db, 'booking', (string) $listingId, [
    'booking_id' => $bookingId,
    'customer_id' => $_SESSION['user_id'],
    'listing_id' => $listingId,
]);

$db->commit();

$email = $_SESSION['email'] ?? '';
if ($email) {
    $body = '<h3>Booking confirmed</h3><p>Your booking #' . $bookingId . ' has been placed successfully.</p>';
    send_email($email, 'GharRide booking confirmation', $body);
}

json_response([
    'success' => true,
    'message' => 'Booking created successfully.',
    'booking_id' => $bookingId,
]);
